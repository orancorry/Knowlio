<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuizImportController;
use App\Http\Controllers\QuizTakeController;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ProfileController;
use App\Models\Question;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\QuizShareController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\AdminUserController;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/dashboard', function () {
        return redirect()->route(auth()->user()->role . '.dashboard');

    })->name('dashboard');

    Route::middleware(['auth', 'role:student'])->group(function () {

        Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])
            ->name('student.dashboard');

        Route::get('/quizzes', [QuizTakeController::class, 'index'])->name('quizzes.index');
        Route::get('/quizzes/{quiz}', [QuizTakeController::class, 'show'])->name('quizzes.show');
        Route::post('/quizzes/{quiz}/submit', [QuizTakeController::class, 'submit'])->name('quizzes.submit');
        Route::get('/attempts', [QuizTakeController::class, 'attempts'])->name('attempts.index');
        Route::get('/attempts/{attempt}', [QuizTakeController::class, 'result'])->name('attempts.result');

        Route::get('/topics', [TopicController::class, 'index'])->name('topics.index');
        Route::get('/topics/{category}', [TopicController::class, 'show'])->name('topics.show');

        Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmarks.index');
        Route::post('/quizzes/{quiz}/bookmark', [BookmarkController::class, 'store'])->name('quizzes.bookmark');
        Route::delete('/quizzes/{quiz}/bookmark', [BookmarkController::class, 'destroy'])->name('quizzes.unbookmark');

        Route::post('/quizzes/{quiz}/like', [LikeController::class, 'store'])->name('quizzes.like');
        Route::delete('/quizzes/{quiz}/like', [LikeController::class, 'destroy'])->name('quizzes.unlike');

        Route::post('/quizzes/{quiz}/feedback', [FeedbackController::class, 'store'])->name('quizzes.feedback');

        Route::get('/quizzes/{quiz}/share', [QuizShareController::class, 'create'])
            ->name('quizzes.share.create');

        Route::post('/quizzes/{quiz}/share', [QuizShareController::class, 'store'])
            ->name('quizzes.share.store');

        Route::get('/shared-with-me', [QuizShareController::class, 'index'])
            ->name('shares.index');

        Route::get('/following/students', [FollowController::class, 'students'])
            ->name('following.students');

        Route::get('/following/educators', [FollowController::class, 'educators'])
            ->name('following.educators');

        Route::post('/following/{user}/follow', [FollowController::class, 'follow'])
            ->name('following.follow');

        Route::delete('/following/{user}/unfollow', [FollowController::class, 'unfollow'])
            ->name('following.unfollow');

        Route::get('/following/leaderboard', [FollowController::class, 'leaderboard'])
            ->name('following.leaderboard');

        Route::get('/following/student-activity', [FollowController::class, 'studentActivity'])
            ->name('following.student-activity');

        Route::get('/following/educator-activity', [FollowController::class, 'educatorActivity'])
            ->name('following.educator-activity');
    });


    Route::middleware(['auth', 'role:educator'])->group(function () {

        Route::get('/educator/dashboard', function () {
            return view('dashboards.educator');
        })->name('educator.dashboard');

        Route::get('/educator/quizzes', [QuizController::class, 'index'])
           ->name('educator.quizzes.index');

        Route::get('/educator/quizzes/create', [QuizController::class, 'create'])
            ->name('educator.quizzes.create');

        Route::post('/educator/quizzes', [QuizController::class, 'store'])
            ->name('educator.quizzes.store');

        Route::get('/educator/quizzes/{quiz}', [QuizController::class, 'show'])
            ->name('educator.quizzes.show');

        Route::get('/educator/quizzes/{quiz}/edit', [QuizController::class, 'edit'])
        ->name('educator.quizzes.edit');

        Route::patch('/educator/quizzes/{quiz}', [QuizController::class, 'update'])
        ->name('educator.quizzes.update');

        Route::post('/educator/quizzes/{quiz}/import', [QuizImportController::class, 'store'])
        ->name('educator.quizzes.import');

        Route::delete('/educator/quizzes/{quiz}', [QuizController::class, 'destroy'])
        ->name('educator.quizzes.destroy');

        Route::delete('/educator/questions/{question}', [QuizController::class, 'destroyQuestion'])
        ->name('educator.questions.destroy');

        Route::get('/educator/questions/{question}/edit', [QuizController::class, 'editQuestion'])
        ->name('educator.questions.edit');

        Route::patch('/educator/questions/{question}', [QuizController::class, 'updateQuestion'])
        ->name('educator.questions.update');

        Route::get('/educator/quizzes/{quiz}/questions/create', [QuizController::class, 'createQuestion'])
        ->name('educator.questions.create');

        Route::post('/educator/quizzes/{quiz}/questions', [QuizController::class, 'storeQuestion'])
        ->name('educator.questions.store');
    });


    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');

        Route::get('/admin/users', [AdminUserController::class, 'index'])
            ->name('admin.users.index');

        Route::patch('/admin/users/{user}/clear-bio', [AdminUserController::class, 'clearBio'])
            ->name('admin.users.clearBio');

        Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])
            ->name('admin.users.destroy');
    });



});
require __DIR__.'/auth.php';
