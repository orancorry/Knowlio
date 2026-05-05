<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;

class LikeController extends Controller
{
    public function store(Quiz $quiz)
    {
        // Add the selected quiz to the user's liked quizzes.
        auth()->user()->likedQuizzes()->syncWithoutDetaching([$quiz->id]);

        return back()->with('success', 'Quiz liked.');
    }

    public function destroy(Quiz $quiz)
    {
        // Remove the selected quiz to the user's liked quizzes.
        auth()->user()->likedQuizzes()->detach($quiz->id);

        return back()->with('success', 'Quiz unliked.');
    }

}
