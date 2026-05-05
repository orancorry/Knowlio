<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Quiz;
use App\Models\Category;
use App\Models\QuizAttempt;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Overall platform totals shown on the admin dashboard.
        $totalUsers = User::count();

        $totalStudents = User::where('role', 'student')->count();

        $totalEducators = User::where('role', 'educator')->count();

        $totalAdmins = User::where('role', 'admin')->count();

        $totalQuizzes = Quiz::count();

        $totalAttempts = QuizAttempt::count();

        $totalCategories = Category::count();

        // Identify the quiz with the highest number of likes.
        $mostLikedQuiz = Quiz::withCount('likes')
            ->orderByDesc('likes_count')
            ->first();

        // Identify the quiz with the highest number of completed attempts
        $mostAttemptedQuiz = Quiz::withCount('attempts')
            ->orderByDesc('attempts_count')
            ->first();

        // Identify the category containing the most quizzes.
        $mostPopularCategory = Category::withCount('quizzes')
            ->orderByDesc('quizzes_count')
            ->first();

        return view('dashboards.admin', compact(
            'totalUsers',
            'totalStudents',
            'totalEducators',
            'totalAdmins',
            'totalQuizzes',
            'totalAttempts',
            'totalCategories',
            'mostLikedQuiz',
            'mostAttemptedQuiz',
            'mostPopularCategory'
        ));
    }
}
