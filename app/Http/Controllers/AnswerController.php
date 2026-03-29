<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use Illuminate\Http\Request;

class AnswerController extends Controller
{
    public function index()
    {
        return Answer::with('question')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'question_id' => 'required|exists:questions,id',
            'answer' => 'required',
            'is_correct' => 'required|boolean',
        ]);

        return Answer::create($request->only([
            'question_id',
            'answer',
            'is_correct',
        ]));
    }

    public function show(Answer $answer)
    {
        return $answer->load('question');
    }

    public function update(Request $request, Answer $answer)
    {
        $request->validate([
            'answer' => 'sometimes|required',
            'is_correct' => 'sometimes|boolean',
        ]);

        $answer->update($request->only([
            'answer',
            'is_correct',
        ]));

        return $answer;
    }

    public function destroy(Answer $answer)
    {
        $answer->delete();
        return response()->json(['message' => 'Answer deleted']);
    }
}