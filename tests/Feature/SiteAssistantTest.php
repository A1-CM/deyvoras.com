<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class SiteAssistantTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_assistant_appears_on_marketing_pages_when_enabled(): void
    {
        config(['services.groq.site_enabled' => true]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Ask Deyvoras')
            ->assertSee('href="https://www.f6s.com/deyvoras"', false)
            ->assertSee('href="https://www.crunchbase.com/organization/deyvoras"', false)
            ->assertSee('href="https://www.linkedin.com/company/deyvoras/"', false)
            ->assertSee('href="https://medium.com/@deyvoras_digital_labs"', false)
            ->assertSee('href="https://www.facebook.com/Deyvoras/"', false)
            ->assertSee('href="https://www.youtube.com/@DeyvorasDigitalLabs"', false);
        $this->get(route('contact'))->assertOk()->assertSee('Ask Deyvoras');
    }

    public function test_public_assistant_uses_curated_facts_and_accepts_visitor_questions_without_login(): void
    {
        config([
            'services.groq.site_enabled' => true,
            'services.groq.api_key' => 'test-api-key',
            'services.groq.model' => 'openai/gpt-oss-20b',
        ]);
        Http::fake([
            'https://api.groq.com/openai/v1/chat/completions' => Http::response([
                'choices' => [['message' => ['content' => 'Essentials is currently available at no cost.']],
                ],
            ]),
        ]);

        $this->postJson(route('site.assistant.chat'), ['message' => 'Is there a free plan?'])
            ->assertOk()
            ->assertJsonPath('answer', 'Essentials is currently available at no cost.');

        Http::assertSent(function (Request $request): bool {
            $messages = $request['messages'];
            $systemPrompt = $messages[0]['content'];

            return $request->url() === 'https://api.groq.com/openai/v1/chat/completions'
                && count($messages) === 2
                && str_contains($systemPrompt, 'Team and Business are proposed plans')
                && str_contains($systemPrompt, 'Do not claim access to private workspaces')
                && $messages[1]['content'] === 'Is there a free plan?';
        });
    }

    public function test_public_assistant_is_disabled_by_default_and_handles_missing_credentials_safely(): void
    {
        config(['services.groq.site_enabled' => false]);
        $this->postJson(route('site.assistant.chat'), ['message' => 'What is Deyvoras?'])
            ->assertNotFound();

        config([
            'services.groq.site_enabled' => true,
            'services.groq.api_key' => null,
            'services.groq.model' => null,
        ]);
        $this->postJson(route('site.assistant.chat'), ['message' => 'What is Deyvoras?'])
            ->assertStatus(503)
            ->assertJsonPath('message', 'The site assistant is temporarily unavailable. Please use the Contact page.');
    }

    public function test_public_assistant_rate_limits_requests_by_visitor_ip(): void
    {
        config([
            'services.groq.site_enabled' => true,
            'services.groq.api_key' => 'test-api-key',
            'services.groq.model' => 'openai/gpt-oss-20b',
        ]);
        RateLimiter::clear('site-assistant:127.0.0.1');
        Http::fake([
            'https://api.groq.com/openai/v1/chat/completions' => Http::response([
                'choices' => [['message' => ['content' => 'Deyvoras organizes agreement work.']]],
            ]),
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson(route('site.assistant.chat'), ['message' => 'What can Deyvoras do?'])
                ->assertOk();
        }

        $this->postJson(route('site.assistant.chat'), ['message' => 'What can Deyvoras do?'])
            ->assertStatus(429);
    }
}
