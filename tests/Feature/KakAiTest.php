<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\KakaiMessage;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuizAttempt;
use App\Models\Subject;
use App\Models\User;
use App\Models\UserAnswer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class KakAiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'kakai.provider' => 'gemini',
            'kakai.providers.gemini.api_key' => 'kunci-uji',
            'kakai.providers.gemini.model' => 'model-uji',
            'kakai.providers.groq.api_key' => 'kunci-groq',
            'kakai.providers.groq.model' => 'openai/gpt-oss-120b',
            'kakai.limits.free' => 3,
            'kakai.limits.premium' => 5,
        ]);
    }

    protected function fakeModel(?string $text = null): void
    {
        $text ??= json_encode([
            'summary' => 'Ini penjelasan dari KakAI.',
            'concept' => 'Konsep inti.',
            'step_by_step' => ['Langkah satu', 'Langkah dua'],
            'speed_trick' => null,
            'analogy' => null,
        ]);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [['content' => ['parts' => [['text' => $text]]]]],
            ], 200),
        ]);
    }

    protected function makeUser(array $attrs = []): User
    {
        return User::factory()->create(array_merge(['role' => UserRole::User], $attrs));
    }

    protected function makeQuestion(): Question
    {
        $category = Category::create(['name' => 'SNBT', 'slug' => 'snbt', 'order' => 1, 'is_active' => true]);
        $subject = Subject::create([
            'category_id' => $category->id,
            'name' => 'Penalaran Umum',
            'slug' => 'penalaran-umum',
            'order' => 1,
            'is_active' => true,
        ]);

        $question = Question::create([
            'subject_id' => $subject->id,
            'question_text' => 'Berapakah 2 + 2?',
            'is_active' => true,
        ]);

        QuestionOption::create(['question_id' => $question->id, 'option_key' => 'A', 'option_text' => '3', 'is_correct' => false]);
        QuestionOption::create(['question_id' => $question->id, 'option_key' => 'B', 'option_text' => '4', 'is_correct' => true]);

        return $question;
    }

    protected function answer(User $user, Question $question, string $type, string $status): QuizAttempt
    {
        $attempt = QuizAttempt::create([
            'user_id' => $user->id,
            'type' => $type,
            'status' => $status,
            'start_time' => now(),
            'total_questions' => 1,
        ]);

        UserAnswer::create([
            'quiz_attempt_id' => $attempt->id,
            'question_id' => $question->id,
            'selected_option_id' => $question->options->first()->id,
            'is_correct' => false,
        ]);

        return $attempt;
    }

    public function test_guest_cannot_use_kakai(): void
    {
        $this->post('/kak-ai/ask', ['prompt' => 'Halo'])->assertRedirect('/login');
        $this->get('/kak-ai')->assertRedirect('/login');
    }

    public function test_user_gets_structured_reply_and_history_is_saved(): void
    {
        $this->fakeModel();
        $user = $this->makeUser();

        $response = $this->actingAs($user)->postJson('/kak-ai/ask', ['prompt' => 'Apa itu penalaran umum?']);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('reply.summary', 'Ini penjelasan dari KakAI.')
            ->assertJsonPath('reply.step_by_step.1', 'Langkah dua')
            ->assertJsonPath('remaining', 2);

        $this->assertSame(2, KakaiMessage::where('user_id', $user->id)->count());
    }

    public function test_request_to_api_carries_key_and_system_instruction(): void
    {
        $this->fakeModel();
        $user = $this->makeUser();

        $this->actingAs($user)->postJson('/kak-ai/ask', ['prompt' => 'Tips SNBT?'])->assertOk();

        Http::assertSent(function ($request) {
            return $request->hasHeader('x-goog-api-key', 'kunci-uji')
                && str_contains($request->url(), 'model-uji:generateContent')
                && isset($request['systemInstruction'])
                && $request['contents'][0]['parts'][0]['text'] === 'Tips SNBT?';
        });
    }

    protected function fakeGroq(?string $text = null): void
    {
        $text ??= json_encode([
            'summary' => 'Penjelasan dari Groq.',
            'concept' => null,
            'step_by_step' => [],
            'speed_trick' => null,
            'analogy' => null,
        ]);

        Http::fake([
            'api.groq.com/*' => Http::response([
                'choices' => [['message' => ['content' => $text], 'finish_reason' => 'stop']],
            ], 200),
        ]);
    }

    public function test_groq_provider_sends_openai_style_request_and_parses_reply(): void
    {
        config(['kakai.provider' => 'groq']);
        $this->fakeGroq();
        $user = $this->makeUser();

        $this->actingAs($user)->postJson('/kak-ai/ask', ['prompt' => 'Apa itu SNBT?'])
            ->assertOk()
            ->assertJsonPath('reply.summary', 'Penjelasan dari Groq.');

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'api.groq.com/openai/v1/chat/completions')
                && $request->hasHeader('Authorization', 'Bearer kunci-groq')
                && $request['model'] === 'openai/gpt-oss-120b'
                && $request['response_format']['type'] === 'json_object'
                && $request['messages'][0]['role'] === 'system'
                && $request['messages'][1] === ['role' => 'user', 'content' => 'Apa itu SNBT?']
                && isset($request['reasoning_effort']);
        });
    }

    public function test_groq_provider_does_not_send_reasoning_effort_for_other_models(): void
    {
        config(['kakai.provider' => 'groq', 'kakai.providers.groq.model' => 'model-lain']);
        $this->fakeGroq();
        $user = $this->makeUser();

        $this->actingAs($user)->postJson('/kak-ai/ask', ['prompt' => 'Halo'])->assertOk();

        Http::assertSent(fn ($request) => ! isset($request['reasoning_effort']));
    }

    public function test_groq_without_key_is_disabled_even_if_gemini_key_exists(): void
    {
        config(['kakai.provider' => 'groq', 'kakai.providers.groq.api_key' => null]);
        Http::fake();
        $user = $this->makeUser();

        $this->actingAs($user)->postJson('/kak-ai/ask', ['prompt' => 'Halo'])->assertStatus(503);

        Http::assertNothingSent();
    }

    public function test_truncated_json_still_returns_readable_summary(): void
    {
        $this->fakeModel('{"summary": "Jawaban yang terpotong di tengah kal');
        $user = $this->makeUser();

        $this->actingAs($user)->postJson('/kak-ai/ask', ['prompt' => 'Halo'])
            ->assertOk()
            ->assertJsonPath('reply.summary', 'Jawaban yang terpotong di tengah kal');
    }

    public function test_prompt_is_required_when_no_question_is_given(): void
    {
        Http::fake();
        $user = $this->makeUser();

        $this->actingAs($user)->postJson('/kak-ai/ask', [])->assertStatus(422);

        Http::assertNothingSent();
    }

    public function test_non_json_model_output_falls_back_to_plain_summary(): void
    {
        $this->fakeModel('Jawaban biasa tanpa format JSON.');
        $user = $this->makeUser();

        $this->actingAs($user)->postJson('/kak-ai/ask', ['prompt' => 'Halo'])
            ->assertOk()
            ->assertJsonPath('reply.summary', 'Jawaban biasa tanpa format JSON.')
            ->assertJsonPath('reply.step_by_step', []);
    }

    public function test_free_user_is_blocked_after_daily_limit_without_calling_api(): void
    {
        $this->fakeModel();
        $user = $this->makeUser();

        for ($i = 0; $i < 3; $i++) {
            $this->actingAs($user)->postJson('/kak-ai/ask', ['prompt' => 'Pertanyaan '.$i])->assertOk();
        }

        Http::fake();

        $this->actingAs($user)->postJson('/kak-ai/ask', ['prompt' => 'Satu lagi'])
            ->assertStatus(429)
            ->assertJsonPath('success', false)
            ->assertJsonPath('remaining', 0);

        Http::assertNothingSent();
    }

    public function test_premium_user_gets_a_higher_limit(): void
    {
        $this->fakeModel();
        $user = $this->makeUser(['is_premium' => true, 'premium_until' => now()->addMonth()]);

        for ($i = 0; $i < 4; $i++) {
            $this->actingAs($user)->postJson('/kak-ai/ask', ['prompt' => 'Pertanyaan '.$i])->assertOk();
        }

        $this->actingAs($user)->postJson('/kak-ai/ask', ['prompt' => 'Ke-5'])
            ->assertOk()
            ->assertJsonPath('remaining', 0);
    }

    public function test_api_failure_does_not_save_messages_or_consume_quota(): void
    {
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['error' => 'rusak'], 500)]);
        $user = $this->makeUser();

        $this->actingAs($user)->postJson('/kak-ai/ask', ['prompt' => 'Halo'])
            ->assertStatus(503)
            ->assertJsonPath('success', false)
            ->assertJsonPath('remaining', 3);

        $this->assertSame(0, KakaiMessage::count());
    }

    public function test_rate_limited_api_returns_friendly_message(): void
    {
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['error' => 'kuota'], 429)]);
        $user = $this->makeUser();

        $this->actingAs($user)->postJson('/kak-ai/ask', ['prompt' => 'Halo'])
            ->assertStatus(503)
            ->assertJsonPath('success', false);

        $this->assertSame(0, KakaiMessage::count());
    }

    public function test_missing_api_key_disables_kakai_without_calling_api(): void
    {
        config(['kakai.providers.gemini.api_key' => null]);
        Http::fake();
        $user = $this->makeUser();

        $this->actingAs($user)->postJson('/kak-ai/ask', ['prompt' => 'Halo'])
            ->assertStatus(503)
            ->assertJsonPath('success', false);

        Http::assertNothingSent();
    }

    public function test_user_cannot_ask_about_a_question_they_have_not_answered(): void
    {
        Http::fake();
        $user = $this->makeUser();
        $question = $this->makeQuestion();

        $this->actingAs($user)->postJson('/kak-ai/ask', ['question_id' => $question->id])
            ->assertStatus(403);

        Http::assertNothingSent();
    }

    public function test_user_cannot_ask_about_a_question_from_a_quiz_still_in_progress(): void
    {
        Http::fake();
        $user = $this->makeUser();
        $question = $this->makeQuestion();
        $this->answer($user, $question, 'quiz', 'in_progress');

        $this->actingAs($user)->postJson('/kak-ai/ask', ['question_id' => $question->id])
            ->assertStatus(403);

        Http::assertNothingSent();
    }

    public function test_user_cannot_ask_about_another_users_answered_question(): void
    {
        Http::fake();
        $owner = $this->makeUser();
        $other = $this->makeUser();
        $question = $this->makeQuestion();
        $this->answer($owner, $question, 'practice', 'completed');

        $this->actingAs($other)->postJson('/kak-ai/ask', ['question_id' => $question->id])
            ->assertStatus(403);

        Http::assertNothingSent();
    }

    public function test_user_can_ask_about_a_question_from_a_finished_quiz(): void
    {
        $this->fakeModel();
        $user = $this->makeUser();
        $question = $this->makeQuestion();
        $this->answer($user, $question, 'quiz', 'completed');

        $this->actingAs($user)->postJson('/kak-ai/ask', ['question_id' => $question->id])
            ->assertOk()
            ->assertJsonPath('question_id', $question->id);

        // Soal dan kunci resmi ikut dikirim sebagai data, bukan sebagai instruksi sistem.
        Http::assertSent(function ($request) {
            $text = $request['contents'][count($request['contents']) - 1]['parts'][0]['text'];

            return str_contains($text, '[DATA SOAL]')
                && str_contains($text, 'Kunci resmi: B')
                && str_contains($text, 'Tolong jelaskan soal ini');
        });
    }

    public function test_user_can_ask_about_a_question_from_a_practice_in_progress(): void
    {
        $this->fakeModel();
        $user = $this->makeUser();
        $question = $this->makeQuestion();
        $this->answer($user, $question, 'practice', 'in_progress');

        $this->actingAs($user)->postJson('/kak-ai/ask', ['question_id' => $question->id])->assertOk();
    }

    public function test_clearing_history_removes_messages_but_not_the_daily_quota(): void
    {
        $this->fakeModel();
        $user = $this->makeUser();

        $this->actingAs($user)->postJson('/kak-ai/ask', ['prompt' => 'Halo'])->assertOk();
        $this->assertSame(2, KakaiMessage::where('user_id', $user->id)->count());

        $this->actingAs($user)->deleteJson('/kak-ai/riwayat')->assertOk();

        $this->assertSame(0, KakaiMessage::where('user_id', $user->id)->count());

        $this->actingAs($user)->postJson('/kak-ai/ask', ['prompt' => 'Lagi'])
            ->assertOk()
            ->assertJsonPath('remaining', 1);
    }

    public function test_chat_page_shows_history_of_the_current_user_only(): void
    {
        $user = $this->makeUser();
        $other = $this->makeUser();

        KakaiMessage::create(['user_id' => $user->id, 'role' => 'user', 'content' => 'Pertanyaan milik saya']);
        KakaiMessage::create(['user_id' => $other->id, 'role' => 'user', 'content' => 'Pertanyaan milik orang lain']);

        $this->actingAs($user)->get('/kak-ai')
            ->assertOk()
            ->assertSee('Pertanyaan milik saya')
            ->assertDontSee('Pertanyaan milik orang lain');
    }
}
