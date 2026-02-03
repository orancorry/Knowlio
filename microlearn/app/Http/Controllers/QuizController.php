<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::where('created_by', auth()->id())->get();
        return view('educator.quizzes.index',compact('quizzes'));
    }
    public function create()
    {
        return view('educator.quizzes.create');
    }

    public function show(Quiz $quiz)
{
    if ($quiz->created_by !== auth()->id()) {
        abort(403);
    }

    return view('educator.quizzes.show', compact('quiz'));
}

    public function store(Request $request)
    {
        Quiz::create([
            'title' => $request->title,
            'description'=>$request->description,
            'created_by'=> auth()->id(),
        ]);
        return redirect()->route('educator.quizzes.index');
    }
}
