<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AmbassadorApplication;
use App\Models\Category;
use App\Models\LiveClass;
use App\Models\LiveClassRegistration;
use App\Models\Module;
use App\Models\ModuleProgress;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Subject;
use App\Models\SupportTicket;
use App\Models\Transaction;
use App\Models\TryoutEvent;
use App\Models\TryoutRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Pengujian black box menyeluruh untuk sisi user BISA.
 *
 * Aturan penulisan: tes hanya memeriksa perilaku yang benar menurut
 * kebutuhan (halaman terbuka, data tersimpan, orang lain tidak bisa
 * mengakses data kita). Tes sengaja tidak mengunci perilaku yang diketahui
 * keliru, sehingga tetap hijau setelah backend diperbaiki.
 */
class UserFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Category $category;

    protected Subject $subject;

    protected function setUp(): void
    {
        parent::setUp();

        // Layout memakai @vite; tanpa ini tes butuh `npm run build` atau `npm run dev`.
        $this->withoutVite();

        $this->user = User::factory()->create(['role' => UserRole::User]);
        $this->category = Category::create(['name' => 'SNBT', 'slug' => 'snbt', 'order' => 1, 'is_active' => true]);
        $this->subject = Subject::create([
            'category_id' => $this->category->id,
            'name' => 'Penalaran Umum',
            'slug' => 'penalaran-umum',
            'order' => 1,
            'is_active' => true,
        ]);
    }

    // ------------------------------------------------------------------
    // Pembantu data
    // ------------------------------------------------------------------

    /**
     * Soal dengan dua opsi: A salah, B benar.
     *
     * @return array{0: Question, 1: QuestionOption, 2: QuestionOption} [soal, opsi salah, opsi benar]
     */
    protected function makeQuestion(): array
    {
        $question = Question::create([
            'subject_id' => $this->subject->id,
            'question_text' => 'Soal nomor '.(Question::count() + 1),
            'explanation' => 'Pembahasan soal.',
            'is_active' => true,
        ]);

        $wrong = QuestionOption::create(['question_id' => $question->id, 'option_key' => 'A', 'option_text' => 'Salah', 'is_correct' => false]);
        $right = QuestionOption::create(['question_id' => $question->id, 'option_key' => 'B', 'option_text' => 'Benar', 'is_correct' => true]);

        return [$question, $wrong, $right];
    }

    protected function makeQuiz(string $type = 'quiz', int $questionCount = 2): Quiz
    {
        $quiz = Quiz::unguarded(fn () => Quiz::create([
            'category_id' => $this->category->id,
            'subject_id' => $this->subject->id,
            'title' => 'Kuis Uji',
            'slug' => 'kuis-uji-'.(Quiz::count() + 1),
            'type' => $type,
            'duration_minutes' => 30,
            'is_active' => true,
        ]));

        for ($i = 1; $i <= $questionCount; $i++) {
            [$question] = $this->makeQuestion();
            $quiz->questions()->attach($question->id, ['order' => $i]);
        }

        return $quiz->fresh();
    }

    protected function makeLiveClass(array $attrs = []): LiveClass
    {
        return LiveClass::unguarded(fn () => LiveClass::create(array_merge([
            'title' => 'Kelas Uji',
            'instructor_name' => 'Pengajar',
            'category_slug' => 'snbt',
            'scheduled_at' => now()->addDays(2),
            'duration_minutes' => 90,
            'is_premium' => false,
        ], $attrs)));
    }

    protected function makeTryoutEvent(array $attrs = []): TryoutEvent
    {
        return TryoutEvent::unguarded(fn () => TryoutEvent::create(array_merge([
            'title' => 'Tryout Akbar Uji',
            'category_id' => $this->category->id,
            'event_type' => 'snbt',
            'start_date' => now()->subDay(),
            'end_date' => now()->addDays(3),
            'is_premium' => false,
            'is_published' => true,
        ], $attrs)));
    }

    protected function premiumUser(): User
    {
        return User::factory()->create([
            'role' => UserRole::User,
            'is_premium' => true,
            'premium_until' => now()->addMonth(),
        ]);
    }

    // ------------------------------------------------------------------
    // Akses halaman
    // ------------------------------------------------------------------

    /**
     * @return array<string, array{0: string}>
     */
    public static function userPages(): array
    {
        return [
            'dashboard' => ['/dashboard'],
            'onboarding' => ['/onboarding'],
            'peta belajar' => ['/peta-belajar'],
            'latihan' => ['/latihan'],
            'kuis' => ['/kuis'],
            'tryout' => ['/tryout'],
            'kakai' => ['/kak-ai'],
            'kelas live' => ['/kelas-live'],
            'snbp' => ['/snbp'],
            'pricing' => ['/pricing'],
            'profil' => ['/profil'],
            'ambassador' => ['/ambassador'],
            'bantuan' => ['/bantuan'],
            'modul' => ['/modul'],
            'progress' => ['/progress'],
        ];
    }

    #[DataProvider('userPages')]
    public function test_guest_is_redirected_to_login_from_user_pages(string $url): void
    {
        $this->get($url)->assertRedirect('/login');
    }

    #[DataProvider('userPages')]
    public function test_logged_in_user_can_open_every_user_page(string $url): void
    {
        $this->actingAs($this->user)->get($url)->assertOk();
    }

    public function test_user_pages_still_open_for_a_premium_user(): void
    {
        $premium = $this->premiumUser();

        foreach (['/dashboard', '/pricing', '/kelas-live', '/kak-ai', '/profil'] as $url) {
            $this->actingAs($premium)->get($url)->assertOk();
        }
    }

    // ------------------------------------------------------------------
    // Daftar, masuk, keluar
    // ------------------------------------------------------------------

    public function test_register_rejects_duplicate_email_and_password_mismatch(): void
    {
        $this->post('/register', [
            'name' => 'Siswa Baru',
            'email' => $this->user->email,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertSessionHasErrors('email');

        $this->post('/register', [
            'name' => 'Siswa Baru',
            'email' => 'baru@contoh.test',
            'password' => 'secret123',
            'password_confirmation' => 'beda-sekali',
        ])->assertSessionHasErrors('password');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'baru@contoh.test']);
    }

    public function test_login_with_wrong_password_is_rejected(): void
    {
        $this->post('/login', ['email' => $this->user->email, 'password' => 'salah-total'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_user_can_log_out(): void
    {
        $this->actingAs($this->user)->post('/logout')->assertRedirect('/');

        $this->assertGuest();
    }

    // ------------------------------------------------------------------
    // Onboarding dan peta belajar
    // ------------------------------------------------------------------

    public function test_onboarding_rejects_an_unknown_exam_path(): void
    {
        $this->actingAs($this->user)->post('/onboarding', [
            'target_ptn' => 'Universitas Indonesia',
            'target_major' => 'Hukum',
            'target_path' => 'jalur-karangan',
        ])->assertSessionHasErrors('target_path');
    }

    public function test_onboarding_requires_target_ptn_and_major(): void
    {
        $this->actingAs($this->user)->post('/onboarding', ['target_path' => 'snbt'])
            ->assertSessionHasErrors(['target_ptn', 'target_major']);
    }

    // ------------------------------------------------------------------
    // Latihan
    // ------------------------------------------------------------------

    public function test_practice_flow_from_start_to_result(): void
    {
        [$q1, , $right1] = $this->makeQuestion();
        [$q2, , $right2] = $this->makeQuestion();

        $this->actingAs($this->user)->get('/latihan/mulai/'.$this->subject->id)->assertRedirect();

        $attempt = QuizAttempt::where('user_id', $this->user->id)->firstOrFail();
        $this->assertSame('in_progress', $attempt->status);

        $this->actingAs($this->user)->get("/latihan/{$attempt->id}/soal/1")->assertOk();

        $this->actingAs($this->user)
            ->postJson("/latihan/{$attempt->id}/jawab/{$q1->id}", ['option_id' => $right1->id])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('is_correct', true);

        $this->actingAs($this->user)
            ->postJson("/latihan/{$attempt->id}/jawab/{$q2->id}", ['option_id' => $right2->id])
            ->assertOk()
            ->assertJsonPath('is_correct', true);

        $this->actingAs($this->user)
            ->post("/latihan/{$attempt->id}/selesai")
            ->assertRedirect(route('results.show', $attempt->id));

        $attempt->refresh();
        $this->assertSame('completed', $attempt->status);
        $this->assertEquals(100.0, (float) $attempt->score);

        $this->actingAs($this->user)->get("/hasil/{$attempt->id}")->assertOk();
    }

    public function test_practice_wrong_answer_shows_the_correct_key(): void
    {
        [$question, $wrong] = $this->makeQuestion();

        $this->actingAs($this->user)->get('/latihan/mulai/'.$this->subject->id);
        $attempt = QuizAttempt::firstOrFail();

        $this->actingAs($this->user)
            ->postJson("/latihan/{$attempt->id}/jawab/{$question->id}", ['option_id' => $wrong->id])
            ->assertOk()
            ->assertJsonPath('is_correct', false)
            ->assertJsonPath('correct_option_key', 'B');
    }

    public function test_practice_without_questions_does_not_create_a_session(): void
    {
        $this->actingAs($this->user)->get('/latihan/mulai/'.$this->subject->id);

        $this->assertSame(0, QuizAttempt::count());
    }

    public function test_another_user_cannot_touch_my_practice_session(): void
    {
        [$question, , $right] = $this->makeQuestion();
        $this->actingAs($this->user)->get('/latihan/mulai/'.$this->subject->id);
        $attempt = QuizAttempt::firstOrFail();

        $other = User::factory()->create(['role' => UserRole::User]);

        $this->actingAs($other)->get("/latihan/{$attempt->id}/soal/1")->assertNotFound();
        $this->actingAs($other)->postJson("/latihan/{$attempt->id}/jawab/{$question->id}", ['option_id' => $right->id])->assertNotFound();
        $this->actingAs($other)->post("/latihan/{$attempt->id}/selesai")->assertNotFound();
        $this->actingAs($other)->get("/hasil/{$attempt->id}")->assertNotFound();
    }

    // ------------------------------------------------------------------
    // Kuis
    // ------------------------------------------------------------------

    public function test_quiz_flow_from_briefing_to_result(): void
    {
        $quiz = $this->makeQuiz();

        $this->actingAs($this->user)->get("/kuis/detail/{$quiz->id}")->assertOk();

        $this->actingAs($this->user)->post("/kuis/{$quiz->id}/mulai")->assertRedirect();

        $attempt = QuizAttempt::where('user_id', $this->user->id)->firstOrFail();
        $this->assertSame('in_progress', $attempt->status);

        $this->actingAs($this->user)->get("/kuis/{$attempt->id}/pengerjaan/1")->assertOk();

        foreach ($quiz->questions as $question) {
            $this->actingAs($this->user)
                ->postJson("/kuis/{$attempt->id}/jawab/{$question->id}", [
                    'option_id' => $question->options->firstWhere('is_correct', true)->id,
                ])
                ->assertOk()
                ->assertJsonPath('success', true)
                // Selama kuis berjalan, benar atau salah tidak boleh bocor.
                ->assertJsonMissingPath('is_correct');
        }

        $this->actingAs($this->user)
            ->post("/kuis/{$attempt->id}/selesai")
            ->assertRedirect(route('results.show', $attempt->id));

        $attempt->refresh();
        $this->assertSame('completed', $attempt->status);
        $this->assertEquals(100.0, (float) $attempt->score);

        $this->actingAs($this->user)->get("/hasil/{$attempt->id}")->assertOk();
    }

    public function test_unanswered_quiz_scores_zero(): void
    {
        $quiz = $this->makeQuiz();
        $this->actingAs($this->user)->post("/kuis/{$quiz->id}/mulai");
        $attempt = QuizAttempt::firstOrFail();

        $this->actingAs($this->user)->post("/kuis/{$attempt->id}/selesai");

        $attempt->refresh();
        $this->assertEquals(0.0, (float) $attempt->score);
        $this->assertSame(2, (int) $attempt->unanswered);
    }

    public function test_quiz_without_questions_cannot_be_started(): void
    {
        $quiz = $this->makeQuiz('quiz', 0);

        $this->actingAs($this->user)->post("/kuis/{$quiz->id}/mulai")->assertSessionHas('error');

        $this->assertSame(0, QuizAttempt::count());
    }

    public function test_another_user_cannot_touch_my_quiz_attempt(): void
    {
        $quiz = $this->makeQuiz();
        $this->actingAs($this->user)->post("/kuis/{$quiz->id}/mulai");
        $attempt = QuizAttempt::firstOrFail();
        $question = $quiz->questions->first();

        $other = User::factory()->create(['role' => UserRole::User]);

        $this->actingAs($other)->get("/kuis/{$attempt->id}/pengerjaan/1")->assertNotFound();
        $this->actingAs($other)->postJson("/kuis/{$attempt->id}/jawab/{$question->id}", ['option_id' => $question->options->first()->id])->assertNotFound();
        $this->actingAs($other)->post("/kuis/{$attempt->id}/selesai")->assertNotFound();
        $this->actingAs($other)->get("/hasil/{$attempt->id}")->assertNotFound();
    }

    // ------------------------------------------------------------------
    // Tryout
    // ------------------------------------------------------------------

    public function test_user_can_register_for_a_tryout_event_once(): void
    {
        $event = $this->makeTryoutEvent();

        $this->actingAs($this->user)->post("/tryout/event/{$event->id}/daftar")->assertSessionHas('success');
        $this->actingAs($this->user)->post("/tryout/event/{$event->id}/daftar");

        $this->assertSame(1, TryoutRegistration::where('user_id', $this->user->id)->count());
    }

    public function test_free_user_is_sent_to_pricing_for_a_premium_tryout(): void
    {
        $event = $this->makeTryoutEvent(['is_premium' => true]);
        $this->makeQuiz('tryout');

        $this->actingAs($this->user)
            ->post("/tryout/event/{$event->id}/mulai")
            ->assertRedirect(route('pricing.index'));

        $this->assertSame(0, QuizAttempt::count());
    }

    public function test_tryout_leaderboard_page_opens(): void
    {
        $event = $this->makeTryoutEvent();

        $this->actingAs($this->user)->get("/tryout/event/{$event->id}/leaderboard")->assertOk();
    }

    // ------------------------------------------------------------------
    // Modul
    // ------------------------------------------------------------------

    public function test_module_can_be_read_and_marked_complete(): void
    {
        $module = Module::unguarded(fn () => Module::create([
            'subject_id' => $this->subject->id,
            'title' => 'Modul Uji',
            'slug' => 'modul-uji',
            'content' => 'Isi modul untuk dibaca.',
            'is_active' => true,
        ]));

        $this->actingAs($this->user)->get("/modul/{$module->id}")->assertOk();

        $this->actingAs($this->user)->post("/modul/{$module->id}/selesai")->assertSessionHas('success');

        $this->assertTrue(
            ModuleProgress::where('user_id', $this->user->id)
                ->where('module_id', $module->id)
                ->where('is_completed', true)
                ->exists()
        );
    }

    // ------------------------------------------------------------------
    // Kelas live
    // ------------------------------------------------------------------

    public function test_user_can_register_for_a_free_upcoming_live_class(): void
    {
        $class = $this->makeLiveClass();

        $this->actingAs($this->user)->post("/kelas-live/{$class->id}/daftar")->assertSessionHas('success');

        $this->assertDatabaseHas('live_class_registrations', ['user_id' => $this->user->id, 'live_class_id' => $class->id]);
    }

    public function test_free_user_cannot_register_for_a_premium_live_class(): void
    {
        $class = $this->makeLiveClass(['is_premium' => true]);

        $this->actingAs($this->user)
            ->post("/kelas-live/{$class->id}/daftar")
            ->assertRedirect(route('pricing.index'));

        $this->assertSame(0, LiveClassRegistration::count());
    }

    public function test_premium_user_can_register_for_a_premium_live_class(): void
    {
        $class = $this->makeLiveClass(['is_premium' => true]);
        $premium = $this->premiumUser();

        $this->actingAs($premium)->post("/kelas-live/{$class->id}/daftar")->assertSessionHas('success');

        $this->assertDatabaseHas('live_class_registrations', ['user_id' => $premium->id, 'live_class_id' => $class->id]);
    }

    // ------------------------------------------------------------------
    // SNBP
    // ------------------------------------------------------------------

    public function test_snbp_rejects_scores_outside_the_allowed_range(): void
    {
        $base = ['target_ptn' => 'Universitas Gadjah Mada', 'target_major' => 'Kedokteran', 'school_accreditation' => 'A'];

        $this->actingAs($this->user)->post('/snbp/hitung', $base + ['avg_report_score' => 60])
            ->assertSessionHasErrors('avg_report_score');

        $this->actingAs($this->user)->post('/snbp/hitung', $base + ['avg_report_score' => 101])
            ->assertSessionHasErrors('avg_report_score');
    }

    public function test_snbp_rejects_unknown_accreditation(): void
    {
        $this->actingAs($this->user)->post('/snbp/hitung', [
            'target_ptn' => 'Universitas Gadjah Mada',
            'target_major' => 'Kedokteran',
            'avg_report_score' => 90,
            'school_accreditation' => 'Z',
        ])->assertSessionHasErrors('school_accreditation');
    }

    // ------------------------------------------------------------------
    // Premium
    // ------------------------------------------------------------------

    public function test_checkout_activates_premium_and_records_the_transaction(): void
    {
        // Berisi kedua gaya isian (lama dan baru) supaya tes tetap berlaku
        // setelah checkout dipindah ke penentuan harga di server.
        $this->actingAs($this->user)->post('/pricing/checkout', [
            'plan' => 'premium-3-bulan',
            'plan_name' => 'Pejuang PTN Premium (3 Bulan)',
            'amount' => 49000,
            'payment_method' => 'QRIS / Instant',
        ])->assertRedirect();

        $this->assertTrue($this->user->fresh()->isPremium());
        $this->assertSame(1, Transaction::where('user_id', $this->user->id)->count());
    }

    // ------------------------------------------------------------------
    // Profil
    // ------------------------------------------------------------------

    public function test_profile_details_can_be_updated(): void
    {
        $this->actingAs($this->user)->put('/profil', [
            'name' => 'Nama Baru',
            'phone' => '081234567890',
            'target_ptn' => 'Institut Teknologi Bandung',
            'target_major' => 'Informatika',
            'target_path' => 'snbt',
        ])->assertSessionHasNoErrors();

        $fresh = $this->user->fresh();
        $this->assertSame('Nama Baru', $fresh->name);
        $this->assertSame('Informatika', $fresh->target_major);
    }

    public function test_profile_requires_a_name_and_a_valid_path(): void
    {
        $this->actingAs($this->user)->put('/profil', ['name' => '', 'target_path' => 'jalur-karangan'])
            ->assertSessionHasErrors(['name', 'target_path']);
    }

    public function test_password_can_be_changed_from_the_profile(): void
    {
        // current_password disertakan agar tes tetap berlaku setelah backend mewajibkannya.
        $this->actingAs($this->user)->put('/profil', [
            'name' => $this->user->name,
            'current_password' => 'password',
            'password' => 'passwordbaru1',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('passwordbaru1', $this->user->fresh()->password));
    }

    // ------------------------------------------------------------------
    // Ambassador dan bantuan
    // ------------------------------------------------------------------

    public function test_ambassador_application_gets_a_referral_code(): void
    {
        $this->actingAs($this->user)->post('/ambassador/daftar', [
            'school_name' => 'SMKN 1 Cirebon',
            'motivation' => 'Ingin membantu teman belajar SNBT.',
        ])->assertSessionHas('success');

        $application = AmbassadorApplication::where('user_id', $this->user->id)->firstOrFail();
        $this->assertStringStartsWith('BISA-', $application->referral_code);
    }

    public function test_ambassador_application_requires_school_and_motivation(): void
    {
        $this->actingAs($this->user)->post('/ambassador/daftar', [])
            ->assertSessionHasErrors(['school_name', 'motivation']);
    }

    public function test_support_ticket_is_saved_as_open(): void
    {
        $this->actingAs($this->user)->post('/bantuan/kirim', [
            'subject' => 'Soal nomor 3 kuncinya keliru',
            'message' => 'Menurut saya kunci jawabannya B, bukan A.',
        ])->assertSessionHas('success');

        $ticket = SupportTicket::where('user_id', $this->user->id)->firstOrFail();
        $this->assertSame('open', $ticket->status);
    }

    public function test_support_ticket_requires_subject_and_message(): void
    {
        $this->actingAs($this->user)->post('/bantuan/kirim', [])
            ->assertSessionHasErrors(['subject', 'message']);

        $this->assertSame(0, SupportTicket::count());
    }

    public function test_support_page_lists_only_my_tickets(): void
    {
        $other = User::factory()->create(['role' => UserRole::User]);

        SupportTicket::unguarded(function () use ($other) {
            SupportTicket::create(['user_id' => $this->user->id, 'subject' => 'Tiket milik saya', 'message' => 'Isi', 'status' => 'open']);
            SupportTicket::create(['user_id' => $other->id, 'subject' => 'Tiket milik orang lain', 'message' => 'Isi', 'status' => 'open']);
        });

        $this->actingAs($this->user)->get('/bantuan')
            ->assertOk()
            ->assertSee('Tiket milik saya')
            ->assertDontSee('Tiket milik orang lain');
    }
}