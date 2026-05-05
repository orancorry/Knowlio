<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\QuizAttempt;
use App\Models\Quiz;
use App\Models\QuizShare;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user()->load('favouriteCategory');
        $userId = $user->id;

        // Load the student's most recent quiz attempts for the dashboard summary.
        $recentAttempts = QuizAttempt::with('quiz')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $totalAttempts = QuizAttempt::where('user_id', $userId)->count();

        // Calculate the student's best result as a percentage rather than a raw score.
        $bestScore = QuizAttempt::where('user_id', $userId)
        ->where('total', '>', 0)
        ->selectRaw('MAX((score / total) * 100) as best_percentage')
        ->value('best_percentage');

        // Calculate the student's average performance across all completed attempts.
        $averagePercentage = QuizAttempt::where('user_id', $userId)
        ->where('total', '>', 0)
        ->selectRaw('AVG((score / total) * 100) as average_percentage')
        ->value('average_percentage');

        // Group quiz attempts by category to identify stronger and weaker topic areas.
        $categoryPerformance = QuizAttempt::query()
        ->join('quizzes', 'quiz_attempts.quiz_id', '=', 'quizzes.id')
        ->join('categories', 'quizzes.category_id', '=', 'categories.id')
        ->where('quiz_attempts.user_id', $userId)
        ->where('quiz_attempts.total', '>', 0)
        ->selectRaw('categories.name as category_name, AVG((quiz_attempts.score / quiz_attempts.total) * 100) as average_percentage')
        ->groupBy('categories.name')
        ->orderByDesc('average_percentage')
        ->get();

        // Use the lowest-performing topic to recommend targeted practice quizzes.
        $weakestTopic = $categoryPerformance->sortBy('average_percentage')->first();
        $practiceQuizzes = collect();

        if ($weakestTopic) {
            $weakestCategory = Category::where('name', $weakestTopic->category_name)->first();

            if ($weakestCategory) {
                $practiceQuizzes = Quiz::withCount(['questions', 'likes'])
                    ->with('category')
                    ->where('category_id', $weakestCategory->id)
                    ->latest()
                    ->take(5)
                    ->get();
            }
        }

        $quizzesAttempted = QuizAttempt::where('user_id', $userId)
        ->distinct('quiz_id')
        ->count('quiz_id');

        // Load a small set of categories for topic browsing on the dashboard.
        $categories = Category::withCount('quizzes')
            ->orderBy('name')
            ->take(6)
            ->get();

        // Show popular quizzes based on total likes.
        $mostLikedQuizzes = Quiz::withCount(['questions', 'likes'])
        ->with('category')
        ->orderByDesc('likes_count')
        ->take(5)
        ->get();

        $recommendedQuizzes = collect();

        // Recommend quizzes from the student's selected favourite category.
        if ($user->favourite_category_id) {
            $recommendedQuizzes = Quiz::withCount(['questions', 'likes'])
                ->with('category')
                ->where('category_id', $user->favourite_category_id)
                ->latest()
                ->take(5)
                ->get();
        }

        $unreadSharesCount = QuizShare::where('receiver_id', auth()->id())
         ->whereNull('read_at')
         ->count();


        return view('dashboards.student', compact(
            'user',
            'recentAttempts',
            'totalAttempts',
            'bestScore',
            'averagePercentage',
            'quizzesAttempted',
            'categories',
            'mostLikedQuizzes',
            'recommendedQuizzes',
            'categoryPerformance',
            'weakestTopic',
            'practiceQuizzes',
            'unreadSharesCount'
        ));
    }
}
