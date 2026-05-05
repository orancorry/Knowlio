<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Question;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        // Social counts are shown for both student and educator profiles.
        $followerCount = $user->followers()->count();
        $followingCount = $user->following()->count();

        if ($user->role === 'educator') {
            $quizzesCreated = Quiz::where('created_by', $user->id)->count();

            $questionsAdded = Question::whereHas('quiz', function ($query) use ($user) {
                $query->where('created_by', $user->id);
            })->count();

            $studentAttempts = QuizAttempt::whereHas('quiz', function ($query) use ($user) {
                $query->where('created_by', $user->id);
            })->count();

             // Sum engagement received across all quizzes created by the educator.
            $likesReceived = Quiz::where('created_by', $user->id)
                ->withCount('likes')
                ->get()
                ->sum('likes_count');

            $bookmarksReceived = Quiz::where('created_by', $user->id)
                ->withCount('bookmarks')
                ->get()
                ->sum('bookmarks_count');

            $recentAttempts = collect();

            return view('profile.show', compact(
                'user',
                'followerCount',
                'followingCount',
                'quizzesCreated',
                'questionsAdded',
                'studentAttempts',
                'likesReceived',
                'bookmarksReceived',
                'recentAttempts'
            ));
        }

        // Student profile statistics focus on quiz activity and performance.
        $totalAttempts = QuizAttempt::where('user_id', $user->id)->count();
        $averageScore = QuizAttempt::where('user_id', $user->id)->avg('score');
        $bestScore = QuizAttempt::where('user_id', $user->id)->max('score');

        $bookmarkCount = method_exists($user, 'bookmarkedQuizzes')
            ? $user->bookmarkedQuizzes()->count()
            : 0;

        $likedCount = method_exists($user, 'likedQuizzes')
            ? $user->likedQuizzes()->count()
            : 0;

        $quizzesAttempted = QuizAttempt::where('user_id', $user->id)
            ->distinct('quiz_id')
            ->count('quiz_id');

        $recentAttempts = QuizAttempt::with('quiz')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();



        return view('profile.show', compact(
            'user',
            'totalAttempts',
            'bestScore',
            'averageScore',
            'quizzesAttempted',
            'bookmarkCount',
            'likedCount',
            'recentAttempts',
            'followerCount',
            'followingCount'
        ));
    }
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'favourite_category_id' => ['nullable', 'exists:categories,id'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->bio = $validated['bio'] ?? null;
        $user->favourite_category_id = $validated['favourite_category_id'] ?? null;
        $user->save();

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully.');
    }

    public function edit(Request $request)
    {
        $user = $request->user();

        $categories = Category::orderBy('name')->get();

        return view('profile.edit', compact('user', 'categories'));
    }
}
