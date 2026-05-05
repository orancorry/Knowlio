<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\QuizFeedback;

class FeedbackController extends Controller
{
    public function store(Request $request, Quiz $quiz)
    {
        // Validate that a valid feedback type is provided.
        $request->validate([
            'feedback_type' => ['required', 'in:helpful,challenging,easy,good_revision,enjoyable'],
        ]);

        // Create or update the user's feedback for this quiz.
        QuizFeedback::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'quiz_id' => $quiz->id,
            ],
            [
                'feedback_type' => $request->feedback_type,
            ]
        );

        return back()->with('success', 'Feedback saved successfully.');
    }
}
