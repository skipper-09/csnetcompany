<?php

namespace App\Http\Controllers;

use App\Models\KnowledgeBase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiChatController extends Controller
{
    public function ask(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $question = trim($validated['message']);
        $matches = KnowledgeBase::searchRelevant($question, 3)->get();
        $topScore = (int) ($matches->first()->relevance_score ?? 0);

        if ($matches->isEmpty() || $topScore < 4) {
            return response()->json([
                'reply' => 'Mohon maaf, pertanyaan ini di luar pemahaman kami. Silakan tanyakan seputar layanan internet MyCSNET atau hubungi tim CS kami untuk bantuan lebih lanjut.',
                'sources' => [],
            ]);
        }

        $context = $matches->map(function (KnowledgeBase $row) {
            return "## {$row->title}\n{$row->content}";
        })->implode("\n\n---\n\n");

        $reply = $this->generateReply($question, $context, $matches);

        return response()->json([
            'reply' => $reply,
            'sources' => $matches->pluck('title'),
        ]);
    }

    private function generateReply(string $question, string $context, $matches): string
    {
        $apiKey = config('services.gemini.key');
        $model = config('services.gemini.model', 'gemini-2.5-flash');

        if (empty($apiKey)) {
            Log::warning('GEMINI_API_KEY is empty; using database fallback.');
            return $this->fallbackSummary($matches);
        }
        $prompt = "Jawab pertanyaan pelanggan MyCSNET berdasarkan DATA KNOWLEDGE BASE berikut secara natural, ramah, ringkas, dan jelas dalam Bahasa Indonesia.\n"
            . "Aturan:\n"
            . "1. Jawab HANYA berdasarkan DATA KNOWLEDGE BASE di bawah.\n"
            . "2. Jangan mengarang harga, jadwal, atau promo di luar data.\n"
            . "3. Jika pertanyaan tidak berkaitan dengan layanan internet MyCSNET atau jawabannya tidak ada di data, balas PERSIS dengan kalimat berikut:\n"
            . "\"Mohon maaf, pertanyaan ini di luar pemahaman kami. Silakan tanyakan seputar layanan internet MyCSNET atau hubungi tim CS kami untuk bantuan lebih lanjut.\"\n\n"
            . "DATA KNOWLEDGE BASE:\n{$context}\n\n"
            . "PERTANYAAN PELANGGAN:\n{$question}";

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        try {
            $response = Http::withHeaders([
                'x-goog-api-key' => $apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(20)->post($url, [
                'systemInstruction' => [
                    'parts' => [
                        ['text' => 'Anda adalah asisten layanan pelanggan MyCSNET yang ramah, akurat, dan ringkas.'],
                    ],
                ],
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.2,
                ],
            ]);

            if ($response->failed()) {
                Log::error('Gemini chat widget error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return $this->fallbackSummary($matches);
            }

            $text = data_get($response->json(), 'candidates.0.content.parts.0.text');

            return is_string($text) && trim($text) !== ''
                ? trim($text)
                : $this->fallbackSummary($matches);
        } catch (\Throwable $e) {
            Log::error('Gemini chat widget exception', ['message' => $e->getMessage()]);
            return $this->fallbackSummary($matches);
        }
    }

    private function fallbackSummary($matches): string
    {
        if ($matches->isEmpty()) {
            return 'Maaf, informasi tersebut belum tersedia di panduan kami. Silakan hubungi tim CS MyCSNET untuk bantuan lebih lanjut.';
        }

        $first = $matches->first();

        return "### {$first->title}\n" . $first->content;
    }
}
