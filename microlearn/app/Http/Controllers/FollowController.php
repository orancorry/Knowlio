<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function students()
    {
        $currentUser = auth()->user();

        $students = User::where('role', 'student')
            ->where('id', '!=', $currentUser->id)
            ->with('favouriteCategory')
            ->get()
            ->map(function ($student) {
                // Calculate each student's overall quiz performance.
                $attempts = QuizAttempt::where('user_id', $student->id)->get();

                $totalScore = $attempts->sum('score');
                $totalQuestions = $attempts->sum('total');

                $student->average_percentage = $totalQuestions > 0
                    ? round(($totalScore / $totalQuestions) * 100, 1)
                    : 0;

                return $student;
            });

        // Store followed user IDs so the view can show follow/unfollow states.
        $followingIds = $currentUser->following()
            ->pluck('users.id')
            ->toArray();

        return view('following.students', compact('students', 'followingIds'));
    }

    public function educators()
    {
        $currentUser = auth()->user();

        $educators = User::where('role', 'educator')
            ->withCount('followers')
            ->get();

        $followingIds = $currentUser->following()
            ->pluck('users.id')
            ->toArray();

        return view('following.educators', compact('educators', 'followingIds'));
    }

    public function follow(User $user)
    {
         // Prevent users from following their own account.
        if ($user->id === auth()->id()) {
            return back()->with('success', 'You cannot follow yourself.');
        }

        auth()->user()->following()->syncWithoutDetaching([$user->id]);

        return back()->with('success', 'You are now following ' . $user->name . '.');
    }

    public function unfollow(User $user)
    {
        auth()->user()->following()->detach($user->id);

        return back()->with('success', 'You have unfollowed ' . $user->name . '.');
    }

    public function leaderboard()
    {
        $followedStudentIds = auth()->user()
            ->following()
            ->where('role', 'student')
            ->pluck('users.id');

        // Include followed students and the current user in the leaderboard.
        $students = User::whereIn('id', $followedStudentIds)
             ->orWhere('id', auth()->id())
             ->with('favouriteCategory')
             ->get()
             ->map(function ($student) {
                 $attempts = QuizAttempt::where('user_id', $student->id)->get();

                 $totalScore = $attempts->sum('score');
                 $totalQuestions = $attempts->sum('total');

                 $student->average_percentage = $totalQuestions > 0
                     ? round(($totalScore / $totalQuestions) * 100, 1)
                     : 0;

                 $student->attempt_count = $attempts->count();

                 return $student;
             })
             ->sortByDesc('average_percentage');

        return view('following.leaderboard', compact('students'));
    }

    public function studentActivity()
    {
        // Get recent quiz attempts from students the user follows.
        $followedStudentIds = auth()->user()
            ->following()
            ->where('role', 'student')
            ->pluck('users.id');

        $attempts = QuizAttempt::with(['user', 'quiz'])
            ->whereIn('user_id', $followedStudentIds)
            ->latest()
            ->take(20)
            ->get();

        return view('following.student-activity', compact('attempts'));
    }

    public function educatorActivity()
    {
        // Get recently created quizzes from educators the user follows.
         $followedEducatorIds = auth()->user()
            ->following()
            ->where('role', 'educator')
            ->pluck('users.id');

        $quizzes = Quiz::with(['category', 'creator'])
            ->whereIn('created_by', $followedEducatorIds)
            ->latest()
            ->take(20)
            ->get();

        return view('following.educator-activity', compact('quizzes'));
    }
}
