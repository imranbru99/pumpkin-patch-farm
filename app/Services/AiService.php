<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'pumpkin patch circleville hours september october',
            'a' => 'Fieldember is typically open daily 10am–6pm September–October. Call (740) 555-0136 for weather closures.',
        ],
        [
            'q' => 'hayride tickets weekends',
            'a' => 'Hayrides run on timed weekend slots attached to visit bookings.',
        ],
        [
            'q' => 'school field trip weekday booking',
            'a' => 'Weekday school groups book with arrival windows and per-student bundles.',
        ],
        [
            'q' => 'pie pumpkin crate wholesale',
            'a' => 'Pie crates are available for bakers and markets with count notes on the invoice.',
        ],
        [
            'q' => 'corn maze capacity weekends',
            'a' => 'Maze entry is capped per hour so paths stay walkable.',
        ],
        [
            'q' => 'price jack o lantern size bands',
            'a' => 'Jack-o\'-lanterns price by size band; pie and minis have separate SKUs.',
        ],
        [
            'q' => 'columbus grove city lancaster area',
            'a' => 'We serve Circleville, Grove City, Lancaster, Ashville, and central Ohio field trips.',
        ],
        [
            'q' => 'photo props wagons hay bales',
            'a' => 'Prop zones are open on peak Saturdays with staff keeping lines moving.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Fieldember Patch. We run pick-your-own pumpkins and fall weekends near Circleville. Ask about sizes, hayrides, or school groups — or call (740) 555-0136.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Fieldember Patch assistant for a Circleville, OH pumpkin patch farm. Be concise about PYO pumpkins, hayrides, school groups, and fall hours. Never invent pesticide claims.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Fieldember Patch assistant for a Circleville, OH pumpkin patch farm. Be concise about PYO pumpkins, hayrides, school groups, and fall hours. Never invent pesticide claims.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
