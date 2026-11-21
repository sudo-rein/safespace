<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\KeywordSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    private function student(): User
    {
        return User::create([
            'name' => 'Student', 'lrn' => '444444444444',
            'password' => 'Password#123', 'role' => 'student',
        ]);
    }

    public function test_self_harm_message_returns_crisis_response(): void
    {
        $this->seed(KeywordSeeder::class);

        $this->actingAs($this->student())
            ->postJson('/student/chatbot', ['message' => 'ayoko na mabuhay'])
            ->assertOk()
            ->assertJson(['crisis' => true]);
    }

    public function test_how_to_report_question_gets_an_answer(): void
    {
        $this->seed(KeywordSeeder::class);

        $this->actingAs($this->student())
            ->postJson('/student/chatbot', ['message' => 'how to report'])
            ->assertOk()
            ->assertJson(['crisis' => false]);
    }

    public function test_counselor_cannot_use_student_chatbot(): void
    {
        $counselor = User::create([
            'name' => 'Counselor', 'email' => 'c2@test.ph',
            'password' => 'Password#123', 'role' => 'counselor',
        ]);

        $this->actingAs($counselor)
            ->postJson('/student/chatbot', ['message' => 'hello'])
            ->assertForbidden();
    }

    public function test_ai_answer_is_used_when_a_key_is_configured(): void
    {
        $this->seed(KeywordSeeder::class);
        config(['services.ai.key' => 'test-key']);
        \Illuminate\Support\Facades\Http::fake([
            '*' => \Illuminate\Support\Facades\Http::response(['choices' => [['message' => ['content' => 'AI says hello']]]]),
        ]);

        $this->actingAs($this->student())
            ->postJson('/student/chatbot', ['message' => 'pwede ba ako mag report kahit anonymous?'])
            ->assertOk()
            ->assertJson(['answer' => 'AI says hello', 'ai' => true, 'crisis' => false]);
    }

    public function test_crisis_message_never_goes_to_the_ai(): void
    {
        $this->seed(KeywordSeeder::class);
        config(['services.ai.key' => 'test-key']);
        \Illuminate\Support\Facades\Http::fake();

        $this->actingAs($this->student())
            ->postJson('/student/chatbot', ['message' => 'ayoko na mabuhay'])
            ->assertOk()
            ->assertJson(['crisis' => true]);

        \Illuminate\Support\Facades\Http::assertNothingSent();
    }

    public function test_falls_back_to_rules_when_the_ai_fails(): void
    {
        $this->seed(KeywordSeeder::class);
        config(['services.ai.key' => 'test-key']);
        \Illuminate\Support\Facades\Http::fake(['*' => \Illuminate\Support\Facades\Http::response([], 500)]);

        $this->actingAs($this->student())
            ->postJson('/student/chatbot', ['message' => 'how to report'])
            ->assertOk()
            ->assertJson(['ai' => false, 'crisis' => false]);
    }
}
