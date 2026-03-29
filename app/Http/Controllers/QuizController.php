<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizResult;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index()
    {
        return Quiz::with('lesson')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'title' => 'required',
        ]);

        return Quiz::create($request->only([
            'lesson_id',
            'title',
        ]));
    }

    public function show(Quiz $quiz)
    {
        return $quiz->load('questions.answers');
    }

    public function update(Request $request, Quiz $quiz)
    {
        $quiz->update($request->only([
            'lesson_id',
            'title',
        ]));

        return $quiz;
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();
        return response()->json(['message' => 'Quiz deleted']);
    }

    public function startQuiz($quizId)
    {
        return Quiz::with('questions.answers')->findOrFail($quizId);
    }

    public function submitQuiz(Request $request, Quiz $quiz)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'answers' => 'required|array',
        ]);

        $score = 0;

        foreach ($quiz->questions as $question) {
            $correct = $question->answers()->where('is_correct', true)->first();

            if ($correct && in_array($correct->id, $request->answers)) {
                $score++;
            }
        }

        return QuizResult::create([
            'user_id' => $request->user_id,
            'quiz_id' => $quiz->id,
            'score' => $score,
        ]);
    }
}