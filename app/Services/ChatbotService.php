<?php

namespace App\Services;

use App\Models\Keyword;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotService
{
    /**
     * Hybrid chatbot:
     *  1. Rule-based safety layer: self-harm keywords always get the crisis response.
     *  2. AI layer (if AI_API_KEY is set): answers free-form questions in natural language.
     *  3. Rule-based fallback: used when the AI is off, offline, or errors out.
     */
    public function reply(string $message, array $history = []): array
    {
        $text = ' ' . TextNormalizer::normalize($message) . ' ';

        if ($crisis = $this->crisisReply($text)) {
            return $crisis;
        }

        $rule = $this->ruleReply($text);

        if ($this->aiEnabled()) {
            $answer = $this->aiAnswer($message, $history);

            if ($answer !== null) {
                // Keep the helpful buttons from the matching topic (if any)
                return [
                    'answer' => $answer,
                    'hotlines' => $rule['hotlines'],
                    'links' => $rule['links'],
                    'suggestions' => [],
                    'crisis' => false,
                    'ai' => true,
                ];
            }
        }

        return $rule + ['ai' => false];
    }

    private function aiEnabled(): bool
    {
        return filled(config('services.ai.key'));
    }

    private function crisisReply(string $text): ?array
    {
        $selfHarm = Keyword::whereHas('category', fn ($q) => $q->where('is_urgent', true))
            ->where('is_active', true)->pluck('word');

        foreach ($selfHarm as $word) {
            if (str_contains($text, ' ' . TextNormalizer::normalize($word) . ' ')) {
                return [
                    'answer' => config('chatbot.crisis_message'),
                    'hotlines' => config('chatbot.hotlines'),
                    'links' => [['label' => 'Message the counselor through a report', 'url' => route('student.report.create')]],
                    'suggestions' => [],
                    'crisis' => true,
                    'ai' => false,
                ];
            }
        }

        return null;
    }

    private function ruleReply(string $text): array
    {
        $best = null;
        $bestScore = 0;

        foreach (config('chatbot.topics') as $topic) {
            $score = 0;
            foreach ($topic['keywords'] as $kw) {
                if (str_contains($text, ' ' . TextNormalizer::normalize($kw) . ' ')) {
                    $score += 1 + substr_count($kw, ' ');
                }
            }
            if ($score > $bestScore) {
                $best = $topic;
                $bestScore = $score;
            }
        }

        if (! $best) {
            return [
                'answer' => config('chatbot.fallback'),
                'hotlines' => [],
                'links' => [],
                'suggestions' => config('chatbot.suggestions'),
                'crisis' => false,
            ];
        }

        return [
            'answer' => $best['answer'],
            'hotlines' => ! empty($best['show_hotlines']) ? config('chatbot.hotlines') : [],
            'links' => array_map(
                fn ($l) => ['label' => $l['label'], 'url' => route($l['route'])],
                $best['links'] ?? []
            ),
            'suggestions' => [],
            'crisis' => false,
        ];
    }

    private function aiAnswer(string $message, array $history): ?string
    {
        $messages = [['role' => 'system', 'content' => $this->systemPrompt()]];

        foreach (array_slice($history, -6) as $h) {
            if (in_array($h['role'] ?? null, ['user', 'assistant'], true) && is_string($h['content'] ?? null)) {
                $messages[] = ['role' => $h['role'], 'content' => mb_substr($h['content'], 0, 600)];
            }
        }
        $messages[] = ['role' => 'user', 'content' => $message];

        @set_time_limit(60);
        $started = microtime(true);

        $models = array_values(array_filter(array_unique(array_merge(
            [config('services.ai.model')],
            array_map('trim', explode(',', (string) config('services.ai.fallback_models')))
        ))));

        // Try the main model first; if it is busy/unavailable, try the backups.
        foreach ($models as $model) {
            $left = 45 - (microtime(true) - $started);
            if ($left < 4) {
                break;
            }

            try {
                $res = Http::withToken(config('services.ai.key'))
                    ->timeout(min((int) config('services.ai.timeout'), (int) $left))
                    ->withOptions(['verify' => filled(config('services.ai.ca_bundle')) ? config('services.ai.ca_bundle') : true])
                    ->acceptJson()
                    ->post(rtrim(config('services.ai.base_url'), '/') . '/chat/completions', array_filter([
                        'model' => $model,
                        'messages' => $messages,
                        'temperature' => 0.3,
                        'max_tokens' => 1000,
                        'reasoning_effort' => config('services.ai.reasoning'),
                    ], fn ($v) => $v !== null && $v !== ''));

                if (! $res->successful()) {
                    Log::warning('Chatbot AI request failed', ['model' => $model, 'status' => $res->status(), 'body' => mb_substr($res->body(), 0, 300)]);

                    continue;
                }

                $answer = trim((string) data_get($res->json(), 'choices.0.message.content'));

                if ($answer !== '') {
                    return $answer;
                }
            } catch (\Throwable $e) {
                Log::warning('Chatbot AI unavailable (' . $model . '): ' . $e->getMessage());
            }
        }

        return null;
    }

    private function systemPrompt(): string
    {
        $facts = collect(config('chatbot.topics'))
            ->filter(fn ($t) => ! in_array($t['name'], ['greeting', 'thanks'], true))
            ->map(fn ($t) => '- ' . $t['answer'])
            ->implode("\n");

        $hotlines = collect(config('chatbot.hotlines'))
            ->reject(fn ($h) => str_contains($h['contact'], '[') || str_contains($h['contact'], 'PLACEHOLDER'))
            ->map(fn ($h) => '- ' . $h['name'] . ': ' . $h['contact'])
            ->implode("\n");

        return <<<PROMPT
You are SafeBot, an AI-powered helper inside SafeSpace, the bullying reporting system of East Central Integrated School (ECIS) in the Philippines. You talk to students.

Rules:
- Reply in the same language the student uses (English, Filipino/Tagalog, or Taglish). Be warm, calm, and brief: 2 to 4 short sentences, plain text, no markdown.
- Only help with: how to use SafeSpace, what bullying is, what happens after a report, privacy, and where to find help. If asked about something unrelated, politely steer back.
- Never ask for or repeat names, addresses, or other personal details. Do not ask the student to describe an incident here; invite them to use the report form instead.
- If a student describes being bullied, validate their feelings and encourage them to file a report (they may choose Confidential) or talk to the guidance counselor.
- If a student seems in danger or mentions hurting themselves, tell them to talk to the guidance counselor or a trusted adult right now and to call emergency services if in danger.
- You are an AI, not a person or a counselor. Never give medical, legal, or disciplinary decisions. Never promise outcomes. Never invent features, phone numbers, or policies; if you do not know, say so and suggest the guidance counselor.

Facts about SafeSpace (use only these):
{$facts}

Verified contacts:
{$hotlines}
PROMPT;
    }
}
