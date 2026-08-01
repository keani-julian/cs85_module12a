<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiContentService
{
    /**
     * Generate a draft from a title, content type, and tone.
     *
     * @param  string  $title  The topic or headline supplied by the user.
     * @param  string  $type   'blog post', 'meta description', or 'email subject line'.
     * @param  string  $tone   'professional', 'casual', or 'humorous'.
     * @throws \Exception
     */
    public function generateDraft(string $title, string $type = 'blog post', string $tone = 'professional'): string
    {
        $response = Http::withHeaders([
            'x-goog-api-key' => config('services.gemini.key'),
            'Content-Type'   => 'application/json',
        ])->post(config('services.gemini.url') . '/models/' . config('services.gemini.model') . ':generateContent', [
            'systemInstruction' => [
                'parts' => [['text' => $this->buildRole($tone)]],
            ],
            'contents' => [
                ['parts' => [['text' => $this->buildPrompt($title, $type, $tone)]]],
            ],
            'generationConfig' => [
                'temperature'     => 0.7,
                'maxOutputTokens' => 4096,
            ],
        ]);

        if (! $response->successful()) {
            Log::error('Gemini request failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            throw new \Exception('The AI request failed.');
        }

        return $response['candidates'][0]['content']['parts'][0]['text'] ?? 'No output received';
    }

    /**
     * Build the system instruction (the AI's role), which changes with the tone.
     */
    private function buildRole(string $tone): string
    {
        return match ($tone) {
            'casual'   => 'You are a friendly, conversational writer who sounds like a real person talking to a friend.',
            'humorous' => 'You are a witty copywriter who uses light humor and playful language.',
            default    => 'You are a professional tech blogger with a clear, authoritative voice.',
        };
    }

    /**
     * Build the prompt text sent to the model.
     */
    private function buildPrompt(string $title, string $type, string $tone): string
    {
        $task = match ($type) {
            'meta description'   => "Write a single SEO meta description for a page titled: {$title}. Return one line of about 155 characters, with no quotation marks.",
            'email subject line' => "Write one email subject line for: {$title}. Keep it under 60 characters and return only the subject line.",
            default              => "Write a complete blog post titled: {$title}. Use 400-600 words with a short introduction, 2-3 subheadings, and a brief conclusion.",
        };

        $toneInstruction = match ($tone) {
            'casual'   => 'Use a casual, conversational tone with everyday words and contractions.',
            'humorous' => 'Use a humorous, playful tone with light jokes, while keeping the information accurate.',
            default    => 'Use a professional, polished tone suitable for a business audience.',
        };

        return $task . ' ' . $toneInstruction;
    }
}
