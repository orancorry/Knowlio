<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use App\Models\QuizShare;
use App\Models\Category;
use App\Models\QuizFeedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizTakeController extends Controller
{
    public function index(Request $request)
    {
        // Build the quiz browsing query with category data and useful counts.
        $query = Quiz::query()
            ->with('category')
            ->withCount(['questions', 'likes']);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->sort === 'liked') {
            $query->orderByDesc('likes_count');
        } else {
            $query->latest();
        }

        $quizzes = $query->paginate(12)->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('quizzes.index', compact('quizzes', 'categories'));
    }

    public function show(Quiz $quiz)
    {
        QuizShare::where('quiz_id', $quiz->id)
        ->where('receiver_id', auth()->id())
        ->whereNull('read_at')
        ->update([
          'read_at' => now(),
        ]);

        // Load questions and answers ready for the quiz-taking page.
        $quiz->load(['questions.answers' => function ($q) {
            $q->orderBy('id');
        }]);

        $quiz->load(['questions.answers' => function ($q) {
            $q->orderBy('id');
        }]);

        $likeCount = $quiz->likes()->count();

        $isBookmarked = auth()->user()
        ->bookmarkedQuizzes()
        ->where('quiz_id', $quiz->id)
        ->exists();

        $isLiked = auth()->user()
        ->likedQuizzes()
        ->where('quiz_id', $quiz->id)
        ->exists();

        $userFeedback = \App\Models\QuizFeedback::where('user_id', auth()->id())
        ->where('quiz_id', $quiz->id)
        ->value('feedback_type');

        $feedbackSummary = $quiz->feedback()
        ->selectRaw('feedback_type, COUNT(*) as total')
        ->groupBy('feedback_type')
        ->pluck('total', 'feedback_type');


        return view('quizzes.show', compact('quiz', 'isBookmarked', 'isLiked', 'likeCount', 'userFeedback', 'feedbackSummary'));
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $quiz->load(['questions.answers']);

        // Validate submitted answers. Answers are optional so unanswered questions are allowed.
        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'integer'],
        ]);

        $submitted = $validated['answers'] ?? [];

        $userId = auth()->id();

        // Store the attempt and all selected answers together.
        $attempt = DB::transaction(function () use ($quiz, $submitted, $userId) {

            $questions = $quiz->questions;
            $total = $questions->count();
            $score = 0;

            $attempt = QuizAttempt::create([
                'quiz_id' => $quiz->id,
                'user_id' => $userId,
                'score' => 0,
                'total' => $total,
                'started_at' => now(),
                'submitted_at' => now(),
            ]);

            foreach ($questions as $question) {
                $selectedAnswerId = $submitted[$question->id] ?? null;


                $correctAnswer = $question->answers->firstWhere('is_correct', true);
                $correctAnswerId = $correctAnswer ? $correctAnswer->id : null;

                // Ensure the submitted answer actually belongs to the current question.
                $selectedBelongsToQuestion = $selectedAnswerId
                    ? $question->answers->contains('id', (int)$selectedAnswerId)
                    : false;

                $isCorrect = false;

                if ($selectedAnswerId && $selectedBelongsToQuestion && $correctAnswerId) {
                    $isCorrect = ((int)$selectedAnswerId === (int)$correctAnswerId);
                }

                if ($isCorrect) {
                    $score++;
                }

                QuizAttemptAnswer::create([
                    'quiz_attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'answer_id' => $selectedBelongsToQuestion ? (int)$selectedAnswerId : null,
                    'is_correct' => $isCorrect,
                ]);
            }

            // Update the attempt with the final score after all questions are checked.
            $attempt->update([
                'score' => $score,
                'total' => $total,
            ]);

            return $attempt;
        });

        return redirect()->route('attempts.result', $attempt);
    }

    public function result(QuizAttempt $attempt)
    {

        if ((int)$attempt->user_id !== (int)auth()->id()) {
            abort(403);
        }

        // Load the quiz, each attempted answer, and the available answers for review.
        $attempt->load([
            'quiz',
            'answers.question.answers',
            'answers.answer',
        ]);

        $userFeedback = QuizFeedback::where('user_id', auth()->id())
    ->where('quiz_id', $attempt->quiz->id)
    ->value('feedback_type');


        $percentage = $attempt->total > 0
        ? round(($attempt->score / $attempt->total) * 100, 1)
        : 0;

        $correctCount = $attempt->answers->where('is_correct', true)->count();
        $incorrectCount = $attempt->answers->where('is_correct', false)->count();

        $feedbackSummary = $attempt->quiz->feedback()
        ->selectRaw('feedback_type, COUNT(*) as total')
        ->groupBy('feedback_type')
        ->pluck('total', 'feedback_type');

        return view('attempts.result', compact(
            'attempt',
            'percentage',
            'correctCount',
            'incorrectCount',
            'userFeedback',
            'feedbackSummary'
        ));
    }


    public function attempts()
    {
        // Display the authenticated student's quiz attempt history.
        $attempts = QuizAttempt::with('quiz')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('attempts.index', compact('attempts'));
    }
}
