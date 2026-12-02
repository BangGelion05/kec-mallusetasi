<?php

namespace Tests\Feature;

use App\Services\NvidiaAiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NvidiaChatbotTest extends TestCase
{
    use RefreshDatabase;
    public function test_chatbot_models_endpoint_returns_supported_models(): void
    {
        $response = $this->get(route('chatbot.models'));

        $response->assertStatus(200);
        $response->assertJson([
            'status' => true,
            'default' => 'nvidia/nemotron-3.5-bolt-e4b',
        ]);
        $response->assertJsonStructure([
            'status',
            'models' => [
                'nvidia/nemotron-3.5-bolt-e4b',
                'deepseek-ai/deepseek-v4.1-flash',
                'google/gemma-4-31b-it',
                'nvidia/nemotron-3.5-super-vl-120b-a12b',
                'nvidia/nemotron-3.5-lightning-30b-a3b',
                'meta/muse-glimmer-30b',
                'openai/gpt-oss-20b',
            ],
            'default',
        ]);
    }

    public function test_chatbot_validates_input_messages(): void
    {
        $response = $this->postJson(route('chatbot.chat'), [
            'messages' => [],
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['messages']);
    }

    public function test_chatbot_replies_using_nvidia_service(): void
    {
        $response = $this->postJson(route('chatbot.chat'), [
            'model' => 'nvidia/nemotron-3.5-bolt-e4b',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => 'Halo, bagaimana cara mengajukan rekomendasi nikah?',
                ],
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => true,
            'model' => 'nvidia/nemotron-3.5-bolt-e4b',
        ]);
        $this->assertNotEmpty($response->json('reply'));
        $this->assertNotEmpty($response->json('model_info.name'));
    }

    public function test_chatbot_can_switch_models(): void
    {
        $response = $this->postJson(route('chatbot.chat'), [
            'model' => 'nvidia/nemotron-3.5-lightning-30b-a3b',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => 'Sebutkan 5 kelurahan di Kecamatan Mallusetasi',
                ],
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => true,
            'model' => 'nvidia/nemotron-3.5-lightning-30b-a3b',
        ]);
    }

    public function test_chatbot_replies_in_english_when_asked_in_english(): void
    {
        $response = $this->postJson(route('chatbot.chat'), [
            'messages' => [
                [
                    'role' => 'user',
                    'content' => 'What are the office hours of Mallusetasi district office?',
                ],
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => true]);
        $reply = $response->json('reply');
        $this->assertStringContainsString('Welcome', $reply);
        $this->assertStringContainsString('Mallusetasi District', $reply);
    }

    public function test_chatbot_replies_in_bugis_dialect_when_asked_in_indonesian(): void
    {
        $response = $this->postJson(route('chatbot.chat'), [
            'messages' => [
                [
                    'role' => 'user',
                    'content' => 'Buka jam berapa kantor camat?',
                ],
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => true]);
        $reply = $response->json('reply');
        $this->assertStringContainsString("Tabe' Puang", $reply);
        $this->assertStringContainsString("bantu ki'", $reply);
    }

    public function test_chatbot_detects_navigation_action_and_auto_redirect(): void
    {
        $response = $this->postJson(route('chatbot.chat'), [
            'messages' => [
                [
                    'role' => 'user',
                    'content' => 'Buka halaman pengaduan warga',
                ],
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => true,
            'action' => [
                'type' => 'navigate',
                'url' => route('complaints.index'),
                'auto_redirect' => true,
            ],
        ]);
        $this->assertNotEmpty($response->json('action.label'));
    }

    public function test_chatbot_detects_service_action_without_auto_redirect(): void
    {
        $response = $this->postJson(route('chatbot.chat'), [
            'messages' => [
                [
                    'role' => 'user',
                    'content' => 'Apa saja syarat pengajuan rekomendasi nikah?',
                ],
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => true,
            'action' => [
                'type' => 'navigate',
                'url' => route('services.index'),
                'auto_redirect' => false,
            ],
        ]);
    }

    public function test_public_homepage_renders_chatbot_widget(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('SiMallu Bot');
        $response->assertSee('simalluChatbot()');
    }
}
