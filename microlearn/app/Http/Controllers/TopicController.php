<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Quiz;
use App\Models\QuizAttempt;

class TopicController extends Controller
{
    public function index()
    {
        // Load all topic categories with the number of quizzes available in each.
        $categories = Category::withCount('quizzes')
             ->orderBy('name')
             ->get();

        return view('topics.index', compact('categories'));
    }
    public function show(Category $category)
    {
        // Load quizzes within the selected topic, including useful counts for display.
        $category->load([
            'quizzes' => function ($query) {
                $query->withCount(['questions', 'likes', 'attempts'])->latest();
            }
        ]);

        return view('topics.show', compact('category'));
    }
}
