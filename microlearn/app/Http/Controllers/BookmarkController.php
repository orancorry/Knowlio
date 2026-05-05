<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\QuizBookmark;

class BookmarkController extends Controller
{
    public function store(Quiz $quiz)
    {
        // Attach the selected quiz to the authenticated user's bookmarks.
        auth()->user()->bookmarkedQuizzes()->syncWithoutDetaching([$quiz->id]);

        return back()->with('success', 'Quiz bookmarked.');

    }

    public function destroy(Quiz $quiz)
    {
        // Remove the selected quiz from the user's bookmarks.
        auth()->user()->bookmarkedQuizzes()->detach($quiz->id);

        return back()->with('success', 'Bookmark removed.');
    }

    public function index()
    {
        // Retrieve all bookmarked quizzes for the authenticated user.
        $bookmarks = auth()->user()
            ->bookmarkedQuizzes()
            ->withCount('questions')
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('bookmarks.index', compact('bookmarks'));
    }
}
