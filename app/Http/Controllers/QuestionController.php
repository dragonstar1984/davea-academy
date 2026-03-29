<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index()
    {
        return Question::with(['quiz', 'answers'])->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
            'question' => 'required',
        ]);

        return Question::create($request->only([
            'quiz_id',
            'question',
        ]));
    }

    public function show(Question $question)
    {
        return $question->load(['quiz', 'answers']);
    }

    public function update(Request $request, Question $question)
    {
        $question->update($request->only([
            'quiz_id',
            'question',
        ]));

        return $question;
    }

    public function destroy(Question $question)
    {
        $question->delete();
        return response()->json(['message' => 'Question deleted']);
    }
}