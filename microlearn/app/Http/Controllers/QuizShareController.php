<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\User;
use App\Models\QuizShare;

class QuizShareController extends Controller
{
    public function create(Quiz $quiz)
    {
        // Load all other student users so the current user can choose who to share the quiz with.
        $users = User::where('id', '!=', auth()->id())
            ->where('role', 'student')
            ->orderBy('name')
            ->get();

        return view('shares.create', compact('quiz', 'users'));
    }

    public function store(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'receiver_id' => ['required', 'exists:users,id'],
            'message' => ['nullable', 'string', 'max:500'],
        ]);

        // Store the quiz share so it can appear in the receiver's "Shared With Me" page.
        QuizShare::create([
            'quiz_id' => $quiz->id,
            'sender_id' => auth()->id(),
            'receiver_id' => $validated['receiver_id'],
            'message' => $validated['message'] ?? null,
        ]);

        return redirect()
            ->route('quizzes.show', $quiz)
            ->with('success', 'Quiz shared successfully.');
    }

    public function index()
    {
        // Retrieve quizzes shared with the authenticated user.
        $shares = QuizShare::with(['quiz.category', 'sender'])
            ->where('receiver_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('shares.index', compact('shares'));
    }
}
