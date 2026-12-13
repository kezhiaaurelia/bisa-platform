<?php

namespace App\Http\Controllers\User;

use App\Exceptions\KakAiException;
use App\Http\Controllers\Controller;
use App\Models\KakaiMessage;
use App\Services\KakAiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AiTutorController extends Controller
{
    public function __construct(protected KakAiService $kakai) {}

    /**
     * Halaman chat KakAI beserta riwayat dan sisa jatah.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $history = KakaiMessage::where('user_id', $user->id)
            ->latest('id')
            ->limit((int) config('kakai.history_display'))
            ->get()
            ->reverse()
            ->values()
            ->map(fn (KakaiMessage $m) => [
                'role' => $m->role,
                'content' => $m->content,
                'cards' => $m->role === 'assistant' ? $m->reply : null,
            ]);

        // Dibuka dari tombol "Tanya KakAI" pada soal tertentu.
        $focusQuestion = null;
        $questionId = (int) $request->query('question');
        if ($questionId > 0) {
            $question = $this->kakai->findAccessibleQuestion($user, $questionId);
            if ($question) {
                $focusQuestion = [
                    'id' => $question->id,
                    'preview' => Str::limit(strip_tags((string) $question->question_text), 140),
                ];
            }
        }

        $quota = [
            'limit' => $this->kakai->dailyLimit($user),
            'remaining' => $this->kakai->remainingToday($user),
        ];

        return view('user.kakai.index', [
            'user' => $user,
            'history' => $history,
            'quota' => $quota,
            'focusQuestion' => $focusQuestion,
            'enabled' => $this->kakai->isConfigured(),
        ]);
    }

    /**
     * Jawab pertanyaan siswa (umum atau tentang satu soal).
     */
    public function ask(Request $request): JsonResponse
    {
        // Selalu balas JSON, termasuk saat validasi gagal.
        $request->headers->set('Accept', 'application/json');

        $data = $request->validate([
            'prompt' => ['required_without:question_id', 'nullable', 'string', 'max:'.config('kakai.max_prompt_chars')],
            'question_id' => ['nullable', 'integer'],
        ]);

        $user = $request->user();
        $prompt = trim((string) ($data['prompt'] ?? ''));

        $question = null;
        if (! empty($data['question_id'])) {
            $question = $this->kakai->findAccessibleQuestion($user, (int) $data['question_id']);

            if (! $question) {
                return response()->json([
                    'success' => false,
                    'message' => 'Soal ini belum bisa dibahas. Kerjakan dulu dan selesaikan, lalu tanyakan lagi ya.',
                ], 403);
            }

            if ($prompt === '') {
                $prompt = 'Tolong jelaskan soal ini langkah demi langkah.';
            }
        }

        try {
            $reply = $this->kakai->ask($user, $prompt, $question);
        } catch (KakAiException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'remaining' => $this->kakai->remainingToday($user),
            ], $e->status);
        }

        return response()->json([
            'success' => true,
            'reply' => $reply,
            'question_id' => $question?->id,
            'remaining' => $this->kakai->remainingToday($user),
        ]);
    }

    /**
     * Hapus seluruh riwayat percakapan milik pengguna.
     * Jatah harian tidak ikut direset.
     */
    public function clear(Request $request): JsonResponse
    {
        KakaiMessage::where('user_id', $request->user()->id)->delete();

        return response()->json(['success' => true]);
    }
}
