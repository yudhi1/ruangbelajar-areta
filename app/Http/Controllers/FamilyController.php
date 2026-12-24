<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\LearningAttempt;
use App\Models\ParentQuestion;
use App\Models\QuranSourceSubmission;
use App\Models\User;
use App\Services\ChallengeGenerator;
use App\Services\QuranSourceCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class FamilyController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('IslandMap', $this->pageProps($request));
    }

    public function startChallenge(
        Request $request,
        string $subject,
        string $topic,
        int $level,
        ChallengeGenerator $generator,
    ): Response {
        $topicData = config("learning.subjects.{$subject}.topics.{$topic}");

        abort_unless($topicData && $level >= 1 && $level <= $topicData['island_count'], 404);

        $child = $this->activeChild($request);
        $this->ensureChallengeUnlocked($child, $subject, $topic, $level);

        $manualQuestions = $request->user()->parentQuestions()
            ->where('subject', $subject)
            ->where('topic', $topic)
            ->where('level', $level)
            ->inRandomOrder()
            ->limit(20)
            ->get(['prompt', 'options', 'answer'])
            ->map(fn (ParentQuestion $question) => $question->only(['prompt', 'options', 'answer']))
            ->all();
        $questions = $generator->generate($subject, $topic, $level, $manualQuestions);
        $token = (string) Str::uuid();
        $startedAt = now()->timestamp;
        $request->session()->put("challenge_runs.{$token}", [
            'child_id' => $child->id,
            'subject' => $subject,
            'topic' => $topic,
            'level' => $level,
            'questions' => $questions,
            'started_at' => $startedAt,
        ]);

        return Inertia::render('IslandMap', array_merge($this->pageProps($request), [
            'activeChallenge' => [
                'subject' => $subject,
                'topic' => $topic,
                'level' => $level,
                'title' => $topicData['name'],
                'questions' => $questions,
                'token' => $token,
                'startedAt' => $startedAt,
            ],
        ]));
    }

    private function pageProps(Request $request): array
    {
        $parent = $request->user();
        $children = $parent?->children()->orderBy('created_at')->get() ?? collect();
        $selectedChild = $children->firstWhere('id', $request->session()->get('active_child_id'))
            ?? $children->first();

        if ($selectedChild) {
            $request->session()->put('active_child_id', $selectedChild->id);
        }

        $attempts = $selectedChild
            ? $selectedChild->attempts()->latest()->get()
            : collect();

        $topics = config('learning.subjects');
        $topicProgress = collect($topics)->flatMap(function (array $subject, string $subjectSlug) use ($attempts) {
            return collect($subject['topics'])->map(function (array $topic, string $topicSlug) use (
                $attempts,
                $subject,
                $subjectSlug,
            ) {
                $topicAttempts = $attempts->where('subject', $subjectSlug)->where('topic', $topicSlug)->values();
                $answered = $topicAttempts->sum('question_count');
                $correct = $topicAttempts->sum(fn (LearningAttempt $attempt) => count(array_filter(
                    $attempt->answers,
                    fn (array $answer) => $answer['correct'],
                )));
                $completedLevels = $topicAttempts->pluck('level')->map(fn ($level) => (int) $level)->unique()->values();
                $levels = collect(range(1, $topic['island_count']))->map(function (int $level) use (
                    $topicAttempts,
                    $completedLevels,
                ) {
                    $levelAttempts = $topicAttempts->where('level', $level);

                    return [
                        'number' => $level,
                        'completed' => $levelAttempts->isNotEmpty(),
                        'unlocked' => $level === 1 || $completedLevels->contains($level - 1),
                        'bestStars' => $levelAttempts->max('stars') ?? 0,
                        'bestScore' => $levelAttempts->max('score') ?? 0,
                    ];
                });

                return [
                    'subject' => $subjectSlug,
                    'subjectName' => $subject['name'],
                    'topic' => $topicSlug,
                    'name' => $topic['name'],
                    'emoji' => $topic['emoji'],
                    'description' => $topic['description'],
                    'islandCount' => $topic['island_count'],
                    'completedLevels' => $completedLevels->count(),
                    'unlocked' => true,
                    'levels' => $levels,
                    'attempts' => $topicAttempts->count(),
                    'accuracy' => $answered ? (int) round($correct / $answered * 100) : 0,
                    'bestStars' => $topicAttempts->max('stars') ?? 0,
                ];
            });
        })->values();

        $reviewTopics = $topicProgress
            ->filter(fn (array $topic) => $topic['attempts'] > 0 && $topic['accuracy'] < 70)
            ->sortBy('accuracy')
            ->take(3)
            ->values();
        $childGrade = $selectedChild?->grade;
        $learningRecommendation = $reviewTopics->first()
            ?? $topicProgress->first(fn (array $topic) => $topic['attempts'] === 0
                && in_array(
                    $childGrade,
                    config("curriculum.subjects.{$topic['subject']}.topics.{$topic['topic']}.grades", []),
                    true,
                ))
            ?? $topicProgress->first();

        if ($learningRecommendation) {
            $learningRecommendation = [
                'subject' => $learningRecommendation['subject'],
                'topic' => $learningRecommendation['topic'],
                'name' => $learningRecommendation['name'],
                'emoji' => $learningRecommendation['emoji'],
                'subjectName' => $learningRecommendation['subjectName'],
                'reason' => $learningRecommendation['attempts'] > 0
                    ? "Latihan lagi untuk menguatkan pemahaman ({$learningRecommendation['accuracy']}% ketepatan)."
                    : "Topik baru yang sesuai untuk kelas {$childGrade}.",
            ];
        }

        $answered = $attempts->sum('question_count');
        $correct = $attempts->sum(fn (LearningAttempt $attempt) => count(array_filter(
            $attempt->answers,
            fn (array $answer) => $answer['correct'],
        )));
        $weekStart = now()->startOfWeek();
        $weeklyAttempts = $attempts
            ->filter(fn (LearningAttempt $attempt) => $attempt->created_at->greaterThanOrEqualTo($weekStart))
            ->values();
        $weeklyAnswered = $weeklyAttempts->sum('question_count');
        $weeklyCorrect = $weeklyAttempts->sum(fn (LearningAttempt $attempt) => count(array_filter(
            $attempt->answers,
            fn (array $answer) => $answer['correct'],
        )));
        $islandCount = $attempts->unique(
            fn (LearningAttempt $attempt) => "{$attempt->subject}.{$attempt->topic}.{$attempt->level}",
        )->count();
        $manualQuestionCounts = $parent
            ? $parent->parentQuestions()
                ->selectRaw('subject, topic, level, COUNT(*) AS question_count')
                ->groupBy('subject', 'topic', 'level')
                ->get()
                ->mapWithKeys(fn (ParentQuestion $question) => [
                    "{$question->subject}.{$question->topic}.{$question->level}" => $question->question_count,
                ])
            : collect();
        $quranSources = $parent
            ? ($parent->isQuranContentReviewer()
                ? QuranSourceSubmission::with(['submitter:id,name', 'reviewer:id,name'])
                    ->latest()
                    ->get()
                : $parent->quranSourceSubmissions()->with('reviewer:id,name')->latest()->get())
            : collect();

        return [
            'parent' => $parent ? [
                'name' => $parent->name,
                'email' => $parent->email,
            ] : null,
            'children' => $children->map(fn (Child $child) => [
                'id' => $child->id,
                'name' => $child->nickname,
                'avatar' => $child->avatar,
                'grade' => $child->grade,
            ])->values(),
            'selectedChildId' => $selectedChild?->id,
            'isQuranReviewer' => $parent?->isQuranContentReviewer() ?? false,
            'quranSources' => $quranSources->map(fn (QuranSourceSubmission $submission) => [
                'id' => $submission->id,
                'textSource' => $submission->text_source,
                'textSourceUrl' => $submission->text_source_url,
                'audioSource' => $submission->audio_source,
                'audioLicense' => $submission->audio_license,
                'status' => $submission->status,
                'reviewNote' => $submission->review_note,
                'submittedBy' => $submission->relationLoaded('submitter') ? $submission->submitter?->name : $parent?->name,
                'reviewedBy' => $submission->reviewer?->name,
                'canReview' => $parent?->isQuranContentReviewer() && $submission->user_id !== $parent->id,
                'submittedAt' => $submission->created_at->format('d M Y'),
            ])->values(),
            'topicProgress' => $topicProgress,
            'stats' => [
                'challengeCount' => $attempts->count(),
                'islandCount' => $islandCount,
                'stars' => $attempts->sum('stars'),
                'accuracy' => $answered ? (int) round($correct / $answered * 100) : 0,
                'questionCount' => $answered,
            ],
            'weeklyStats' => [
                'sessions' => $weeklyAttempts->count(),
                'activeDays' => $weeklyAttempts->pluck('created_at')->map(fn ($date) => $date->toDateString())->unique()->count(),
                'accuracy' => $weeklyAnswered ? (int) round($weeklyCorrect / $weeklyAnswered * 100) : 0,
                'questionCount' => $weeklyAnswered,
            ],
            'reviewTopics' => $reviewTopics,
            'learningRecommendation' => $learningRecommendation,
            'recentAttempts' => $attempts->take(5)->map(fn (LearningAttempt $attempt) => [
                'subject' => config("learning.subjects.{$attempt->subject}.name"),
                'topic' => config("learning.subjects.{$attempt->subject}.topics.{$attempt->topic}.name"),
                'score' => $attempt->score,
                'stars' => $attempt->stars,
                'durationSeconds' => $attempt->duration_seconds,
                'date' => $attempt->created_at->format('d M'),
                'level' => $attempt->level,
            ])->values(),
            'subjects' => $this->publicSubjects($topics),
            'manualQuestionCounts' => $manualQuestionCounts,
            'lastResult' => $request->session()->get('last_result'),
            'activeChallenge' => null,
        ];
    }

    private function publicSubjects(array $subjects): array
    {
        foreach ($subjects as $subjectSlug => $subject) {
            foreach ($subject['topics'] as $topicSlug => $topic) {
                $curriculum = config("curriculum.subjects.{$subjectSlug}.topics.{$topicSlug}", []);
                $subjects[$subjectSlug]['topics'][$topicSlug] = array_merge($topic, $curriculum);
                unset(
                    $subjects[$subjectSlug]['topics'][$topicSlug]['words'],
                    $subjects[$subjectSlug]['topics'][$topicSlug]['facts'],
                );
            }
        }

        return $subjects;
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $parent = User::create($data);
        Auth::login($parent);
        $request->session()->regenerate();

        return to_route('home');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi belum cocok.',
            ]);
        }

        $request->session()->regenerate();

        return to_route('home');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }

    public function storeChild(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nickname' => ['required', 'string', 'max:40'],
            'avatar' => ['required', 'in:🐢,🐬,🦊,🐼,🐸,🦄'],
            'pin' => ['required', 'digits:4'],
            'grade' => ['required', 'integer', 'between:1,6'],
        ]);

        $child = $request->user()->children()->create([
            'nickname' => $data['nickname'],
            'avatar' => $data['avatar'],
            'pin_hash' => Hash::make($data['pin']),
            'grade' => $data['grade'],
        ]);

        $request->session()->put('active_child_id', $child->id);

        return to_route('home')->with('activeView', 'map');
    }

    public function selectChild(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'child_id' => ['required', 'integer'],
        ]);

        $child = $request->user()->children()->findOrFail($data['child_id']);
        $request->session()->put('active_child_id', $child->id);

        return to_route('home');
    }

    public function storeParentQuestion(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'subject' => ['required', 'string', Rule::in(array_keys(config('learning.subjects')))],
            'topic' => ['required', 'string', 'max:50'],
            'level' => ['required', 'integer', 'min:1', 'max:255'],
            'prompt' => ['required', 'string', 'max:500'],
            'options' => ['required', 'array', 'size:4'],
            'options.*' => ['required', 'string', 'max:100'],
            'answer' => ['required', 'string', 'max:100'],
        ]);

        $topicData = config("learning.subjects.{$data['subject']}.topics.{$data['topic']}");
        abort_unless($topicData && $data['level'] <= $topicData['island_count'], 422, 'Wilayah atau pulau tidak ditemukan.');

        if (count(array_unique($data['options'])) !== 4) {
            throw ValidationException::withMessages([
                'options' => 'Keempat pilihan jawaban harus berbeda.',
            ]);
        }

        if (! in_array($data['answer'], $data['options'], true)) {
            throw ValidationException::withMessages([
                'answer' => 'Pilih salah satu opsi sebagai jawaban benar.',
            ]);
        }

        $duplicateExists = $request->user()->parentQuestions()
            ->where('subject', $data['subject'])
            ->where('topic', $data['topic'])
            ->where('level', $data['level'])
            ->where('prompt', $data['prompt'])
            ->exists();

        if ($duplicateExists) {
            throw ValidationException::withMessages([
                'prompt' => 'Soal dengan kalimat yang sama sudah dibuat untuk pulau ini.',
            ]);
        }

        $request->user()->parentQuestions()->create($data);

        return to_route('home');
    }

    public function storeQuranSource(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'text_source' => ['required', 'string', 'max:180'],
            'text_source_url' => ['required', 'url:http,https', 'max:2048'],
            'audio_source' => ['required', 'string', 'max:180'],
            'audio_license' => ['required', 'string', 'max:180'],
        ]);

        $request->user()->quranSourceSubmissions()->create($data);

        return to_route('home')->with('activeView', 'quran-review');
    }

    public function quranSourceCatalog(QuranSourceCatalog $catalog): JsonResponse
    {
        return response()->json($catalog->get());
    }

    public function reviewQuranSource(Request $request, QuranSourceSubmission $submission): RedirectResponse
    {
        abort_unless($request->user()->isQuranContentReviewer(), 403);
        abort_unless($submission->user_id !== $request->user()->id, 403, 'Peninjau tidak dapat meninjau pengajuan sendiri.');
        abort_unless($submission->status === 'pending', 409, 'Pengajuan ini sudah ditinjau.');

        $data = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'review_note' => ['required_if:decision,rejected', 'nullable', 'string', 'max:1000'],
        ]);

        $submission->update([
            'status' => $data['decision'],
            'reviewer_id' => $request->user()->id,
            'review_note' => $data['review_note'] ?? null,
            'reviewed_at' => now(),
        ]);

        return to_route('home')->with('activeView', 'quran-review');
    }

    public function completeChallenge(Request $request, string $subject, string $topic, int $level): RedirectResponse
    {
        $topicData = config("learning.subjects.{$subject}.topics.{$topic}");

        abort_unless($topicData && $level >= 1 && $level <= $topicData['island_count'], 404);

        $data = $request->validate([
            'challenge_token' => ['required', 'uuid'],
            'answers' => ['required', 'array'],
            'answers.*' => ['required', 'string', 'max:100'],
        ]);

        $token = $data['challenge_token'];
        $run = $request->session()->get("challenge_runs.{$token}");
        $child = $this->activeChild($request);

        abort_unless(
            is_array($run)
                && $run['child_id'] === $child->id
                && $run['subject'] === $subject
                && $run['topic'] === $topic
                && $run['level'] === $level
                && is_numeric($run['started_at'] ?? null),
            422,
            'Sesi tantangan sudah tidak berlaku. Silakan mulai lagi.',
        );

        $durationSeconds = max(0, now()->timestamp - (int) $run['started_at']);
        $questions = $run['questions'];
        abort_unless(count($data['answers']) === count($questions), 422, 'Jawaban belum lengkap.');

        $answers = [];
        foreach ($questions as $question) {
            $answer = $data['answers'][$question['id']] ?? null;
            abort_if($answer === null, 422, 'Jawaban belum lengkap.');

            $answers[] = [
                'question' => $question['prompt'],
                'answer' => $answer,
                'correct' => $answer === $question['answer'],
            ];
        }

        $correctCount = count(array_filter($answers, fn (array $answer) => $answer['correct']));
        $score = (int) round($correctCount / count($questions) * 100);
        $stars = $score >= 85 ? 3 : ($score >= 60 ? 2 : 1);

        $child->attempts()->create([
            'subject' => $subject,
            'topic' => $topic,
            'level' => $level,
            'score' => $score,
            'question_count' => count($questions),
            'stars' => $stars,
            'duration_seconds' => $durationSeconds,
            'answers' => $answers,
        ]);

        $request->session()->forget("challenge_runs.{$token}");

        return to_route('home')->with('last_result', [
            'score' => $score,
            'stars' => $stars,
            'correct' => $correctCount,
            'total' => count($questions),
            'topic' => $topicData['name'],
            'level' => $level,
            'durationSeconds' => $durationSeconds,
        ]);
    }

    private function ensureChallengeUnlocked(Child $child, string $subject, string $topic, int $level): void
    {
        $topicConfigs = config("learning.subjects.{$subject}.topics");
        abort_if(! isset($topicConfigs[$topic]), 404);

        if ($level > 1) {
            $previousLevelCompleted = $child->attempts()
                ->where('subject', $subject)
                ->where('topic', $topic)
                ->where('level', $level - 1)
                ->exists();

            abort_unless($previousLevelCompleted, 403, 'Selesaikan pulau sebelumnya untuk membuka tantangan ini.');
        }
    }

    private function activeChild(Request $request): Child
    {
        return $request->user()->children()->findOrFail($request->session()->get('active_child_id'));
    }
}
