<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\QuizController;


Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth'])->group(function () {

Route::get('/dashboard', function() {
return redirect()->route(auth()->user()->role . '.dashboard');

})->name('dashboard');

Route::middleware(['auth', 'role:student'])->group(function () {

Route::get('/student/dashboard', function () {
        return view('dashboards.student');
    })->name('student.dashboard');
});


Route::middleware(['auth', 'role:educator'])->group(function () {
    
    Route::get('/quizzes/create', [QuizController::class, 'create']);
    Route::post('/quizzes', [QuizController::class, 'store']);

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
});


 Route::get('/admin/dashboard', function () {
        return view('dashboards.admin');
    })->name('admin.dashboard');



});
require __DIR__.'/auth.php';

