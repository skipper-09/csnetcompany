<?php

namespace App\Http\Controllers\Front_End;

use App\Http\Controllers\AiChatController;
use App\Http\Controllers\Controller;
use App\Services\ChatwootClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class ChatwootChatController extends Controller
{
    private const COOKIE = 'csnet_chat_session';
    private const COOKIE_MENIT = 60 * 24 * 30;
    private const JAM_MODE_CS = 12;
    private const TANDA_BOT = '[BOT] ';
    private const FRASA_CS = ['di luar pemahaman kami', 'hubungi tim cs', 'hubungi css'];

    public function __construct(
        private ChatwootClient $chatwoot,
        private AiChatController $ai
    ) {}

    public function start(Request $request): JsonResponse
    {
        $request->merge(['phone' => preg_replace('/[^\d+]/', '', (string) $request->input('phone'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'regex:/^(\+62|62|0)8\d{7,11}$/'],
        ], [
            'name.*' => 'Nama wajib diisi, minimal 2 huruf.',
            'phone.*' => 'Nomor WhatsApp tidak valid. Contoh: 081234567890.',
        ]);

        if ($this->chat($request)) {
            return response()->json(['messages' => []]);
        }

        $phone = '+62' . preg_replace('/^(\+62|62|0)/', '', $data['phone']);
        $chat = $this->mulaiChat($data['name'], $phone);

        return response()->json(['messages' => [
            $this->balas($chat, "Terima kasih, {$data['name']}. Silakan tulis pertanyaan Anda."),
        ]]);
    }

    public function index(Request $request): JsonResponse
    {
        if (! $chat = $this->chat($request)) {
            return response()->json(['started' => false, 'messages' => []]);
        }

        $messages = collect($this->chatwoot->messages($chat['contact'], $chat['conversation']))
            ->filter(fn($m) => in_array($m['message_type'], [0, 1, 3], true) && empty($m['private']))
            ->sortBy('id')
            ->map(fn($m) => $this->format($m))
            ->values();

        return response()->json(['started' => true, 'messages' => $messages]);
    }

    public function send(Request $request): JsonResponse
    {
        set_time_limit(60);

        $text = $request->validate(['message' => ['required', 'string', 'max:1000']])['message'];
        $text = str_ireplace('[BOT]', '(BOT)', $text);

        $chat = $this->chat($request) ?? abort(409, 'Isi nama dan nomor WhatsApp terlebih dahulu.');

        $messages = [$this->format(
            $this->chatwoot->sendMessage($chat['contact'], $chat['conversation'], $text)
        )];

        if ($chat['cs_until'] > now()->timestamp) {
            return response()->json(['messages' => $messages, 'handoff' => false]);
        }

        try {
            $coords = $this->koordinat($text);
            $reply = $coords
                ? $this->cekArea($coords)
                : $this->ai->ask($request)->getData(true)['reply'];
            $handoff = Str::contains(Str::lower($reply), self::FRASA_CS);
        } catch (Throwable $e) {
            report($e);
            $reply = 'Maaf, terjadi kendala saat memproses pertanyaan. Silakan lanjut ke chat CS.';
            $handoff = true;
        }

        $messages[] = $this->balas($chat, $reply);

        return response()->json(['messages' => $messages, 'handoff' => $handoff]);
    }

    public function cs(Request $request): JsonResponse
    {
        $chat = $this->chat($request) ?? $this->mulaiChat();
        $chat['cs_until'] = now()->addHours(self::JAM_MODE_CS)->timestamp;
        $this->simpanChat($chat);

        return response()->json(['messages' => [
            $this->balas($chat, 'Permintaan Anda diteruskan ke tim CS. Silakan tulis kebutuhan Anda.'),
        ]]);
    }

    private function koordinat(string $text): ?array
    {
        if (! preg_match('/(-?\d{1,2}\.\d+)\s*[,;\s]\s*(-?\d{1,3}\.\d+)/', $text, $m)) {
            return null;
        }

        [$lat, $lng] = [(float) $m[1], (float) $m[2]];

        return abs($lat) <= 90 && abs($lng) <= 180
            ? ['latitude' => number_format($lat, 7, '.', ''), 'longitude' => number_format($lng, 7, '.', '')]
            : null;
    }

    private function cekArea(array $coords): string
    {
        $data = Http::acceptJson()
            ->timeout(15)
            ->post(rtrim(config('app.base_url_api'), '/') . '/check', $coords)
            ->throw()
            ->json();

        $titik = "**{$coords['latitude']}, {$coords['longitude']}**";

        if ($data['ready'] ?? false) {
            $jarak = isset($data['distance'])
                ? "\n- Estimasi jarak ODP terdekat: **{$data['distance']} m**"
                : '';

            return "### AREA TERCOVER\nKoordinat {$titik} sudah tercover jaringan MyCSNET.{$jarak}";
        }

        $detail = $data['message'] ?? 'Lokasi berada di luar jangkauan layanan saat ini.';

        return "### AREA BELUM TERCOVER\nKoordinat {$titik} belum tercover.\n{$detail}\n\n"
            . 'Silakan hubungi tim CS kami untuk informasi perluasan jaringan.';
    }

    private function balas(array $chat, string $content): array
    {
        try {
            return $this->format($this->chatwoot->sendMessage(
                $chat['contact'],
                $chat['conversation'],
                self::TANDA_BOT . $content
            ));
        } catch (Throwable $e) {
            report($e);

            return ['id' => 'local-' . Str::uuid(), 'content' => $content, 'mine' => false];
        }
    }

    private function mulaiChat(string $name, string $phone): array
    {
        $contact = $this->chatwoot->createContact($name, $phone);

        $chat = [
            'contact' => $contact,
            'conversation' => $this->chatwoot->createConversation($contact),
            'cs_until' => 0,
        ];
        $this->simpanChat($chat);

        return $chat;
    }

    private function chat(Request $request): ?array
    {
        $chat = json_decode((string) $request->cookie(self::COOKIE), true);

        return isset($chat['contact'], $chat['conversation'], $chat['cs_until']) ? $chat : null;
    }

    private function simpanChat(array $chat): void
    {
        Cookie::queue(self::COOKIE, json_encode($chat), self::COOKIE_MENIT);
    }

    private function format(array $m): array
    {
        $content = ($m['content'] ?? null) ?: '[Lampiran]';
        $isBot = $m['message_type'] === 0 && str_starts_with($content, self::TANDA_BOT);

        return [
            'id' => $m['id'],
            'content' => $isBot ? Str::after($content, self::TANDA_BOT) : $content,
            'mine' => $m['message_type'] === 0 && ! $isBot,
        ];
    }
}
