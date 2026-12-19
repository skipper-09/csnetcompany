<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class ChatwootClient
{
    public function createContact(string $name, string $phone): string
    {
        return $this->http()
            ->post('contacts', ['name' => $name, 'phone_number' => $phone])
            ->throw()
            ->json('source_id');
    }

    public function createConversation(string $contact): int
    {
        return $this->http()->post("contacts/{$contact}/conversations")->throw()->json('id');
    }

    public function messages(string $contact, int $conversation): array
    {
        return $this->http()
            ->get("contacts/{$contact}/conversations/{$conversation}/messages")
            ->throw()
            ->json() ?? [];
    }

    public function sendMessage(string $contact, int $conversation, string $content): array
    {
        return $this->http()
            ->post("contacts/{$contact}/conversations/{$conversation}/messages", ['content' => $content])
            ->throw()
            ->json();
    }

    private function http(): PendingRequest
    {
        return Http::baseUrl(
            rtrim(config('services.chatwoot.url'), '/')
                . '/public/api/v1/inboxes/' . config('services.chatwoot.inbox')
        )->acceptJson()->timeout(10);
    }
}
