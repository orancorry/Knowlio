<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Question;
use App\Models\QuizAttempt;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        // Retrieve quizzes created by the authenticated educator,
        $query = Quiz::with(['category'])
        ->withCount(['questions', 'attempts', 'likes', 'bookmarks'])
        ->where('created_by', auth()->id());

         if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
         }

         if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
        }

         if ($request->sort === 'oldest') {
        $query->oldest();
         } elseif ($request->sort === 'most_liked') {
        $query->orderByDesc('likes_count');
         } elseif ($request->sort === 'most_attempted') {
        $query->orderByDesc('attempts_count');
         } else {
        $query->latest();
            }

    $quizzes = $query->paginate(10)->withQueryString();

    $categories = Category::orderBy('name')->get();

    return view('educator.quizzes.index', compact('quizzes', 'categories'));
}

        public function create()
    {
    $categories = Category::orderBy('name')->get();

    return view('educator.quizzes.create', compact('categories'));
    }   

    public function show(Quiz $quiz)
    {
        // Ensure educators can only manage quizzes they created.
        if ($quiz->created_by !== auth()->id()) {
            abort(403);
        }

        $quiz->load([
            'category',
            'questions.answers',
        ]);

        $quiz->loadCount(['questions', 'attempts', 'likes', 'bookmarks']);

         // Summarise quiz feedback by feedback type for educator analytics.
        $feedbackSummary = $quiz->feedback()
            ->selectRaw('feedback_type, COUNT(*) as total')
            ->groupBy('feedback_type')
            ->pluck('total', 'feedback_type');

        return view('educator.quizzes.show', compact('quiz', 'feedbackSummary'));
    }

    public function store(Request $request)
    {
        // Validate quiz details before creating a new educator quiz.
        $request->validate([
        'title' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
        'category_id' => ['nullable', 'exists:categories,id'],
    ]);

        Quiz::create([
            'title' => $request->title,
            'description' => $request->description,
            'created_by' => auth()->id(),
            'category_id' => $request->category_id,
        ]);
        return redirect()->route('educator.quizzes.index');
    }
    public function attempts()
    {
        $userId = auth()->id();

        $view = request('view', 'best');
        $quizId = request('quiz');

        if ($view === 'all') {
            $query = QuizAttempt::query()
                ->with('quiz')
                ->where('user_id', $userId)
                ->latest('submitted_at');

            if ($quizId) {
                $query->where('quiz_id', (int) $quizId);
            }

            $attempts = $query->paginate(10)->withQueryString();

            return view('attempts.index', [
                'mode' => 'all',
                'attempts' => $attempts,
                'quizId' => $quizId,
            ]);
        }
        // Default view groups attempts by quiz and shows the best result per quiz.
        $attemptsAll = QuizAttempt::query()
            ->with('quiz')
            ->where('user_id', $userId)
            ->get();

        $bestByQuiz = $attemptsAll
            ->groupBy('quiz_id')
            ->map(function ($group) {
                $best = $group->sortByDesc('score')->first();
                $latest = $group->sortByDesc(function ($a) {
                    return $a->submitted_at ?? $a->created_at;
                })->first();

                return [
                    'quiz' => $best->quiz,
                    'best_score' => $best->score,
                    'best_total' => $best->total,
                    'best_attempt_id' => $best->id,
                    'latest_at' => $latest->submitted_at ?? $latest->created_at,
                    'attempt_count' => $group->count(),
                ];
            })
            ->values();

        return view('attempts.index', [
            'mode' => 'best',
            'bestByQuiz' => $bestByQuiz,
        ]);
    }

    public function edit(Quiz $quiz)
    {
        if ((int) $quiz->created_by !== (int) auth()->id()) {
            abort(403);
        }

        $categories = Category::orderBy('name')->get();

        return view('educator.quizzes.edit', compact('quiz', 'categories'));
    }

    public function destroyQuestion(Question $question)
    {
        $quiz = $question->quiz;

        if ((int) $quiz->created_by !== (int) auth()->id()) {
            abort(403);
        }

        $question->answers()->delete();
        $question->delete();

        return redirect()
            ->route('educator.quizzes.show', $quiz)
            ->with('success', 'Question deleted successfully.');
    }

    public function update(Request $request, Quiz $quiz)
    {
        if ((int) $quiz->created_by !== (int) auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'category_id' => ['nullable', 'exists:categories,id'],
        ]);

        $quiz->update($validated);

        return redirect()
            ->route('educator.quizzes.show', $quiz)
            ->with('success', 'Quiz updated successfully.');
    }
    public function destroy(Quiz $quiz)
    {
        if ((int) $quiz->created_by !== (int) auth()->id()) {
            abort(403);
        }

        $quiz->delete();

        return redirect()
            ->route('educator.quizzes.index')
            ->with('success', 'Quiz deleted successfully.');
    }

    public function createQuestion(Quiz $quiz)
    {
        if ((int) $quiz->created_by !== (int) auth()->id()) {
            abort(403);
        }

        return view('educator.questions.create', compact('quiz'));
    }

    public function storeQuestion(Request $request, Quiz $quiz)
    {
        if ((int) $quiz->created_by !== (int) auth()->id()) {
            abort(403);
        }
        // Validate the question prompt, four answers, and selected correct answer.
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:1000'],
            'answer_a' => ['required', 'string', 'max:500'],
            'answer_b' => ['required', 'string', 'max:500'],
            'answer_c' => ['required', 'string', 'max:500'],
            'answer_d' => ['required', 'string', 'max:500'],
            'correct' => ['required', 'in:A,B,C,D'],
        ]);

        $order = $quiz->questions()->max('order') ?? 0;

        $question = $quiz->questions()->create([
            'prompt' => $validated['prompt'],
            'order' => $order + 1,
        ]);

        $answers = [
            'A' => $validated['answer_a'],
            'B' => $validated['answer_b'],
            'C' => $validated['answer_c'],
            'D' => $validated['answer_d'],
        ];
        // Store all four answers and mark the selected answer as correct.
        foreach ($answers as $letter => $text) {
            $question->answers()->create([
                'text' => $text,
                'is_correct' => $validated['correct'] === $letter,
            ]);
        }

        return redirect()
            ->route('educator.quizzes.show', $quiz)
            ->with('success', 'Question added successfully.');
    }
}
