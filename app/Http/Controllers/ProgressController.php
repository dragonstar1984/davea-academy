<?php

namespace App\Http\Controllers;

use App\Models\Progress;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProgressController extends Controller
{
    public function index()
    {
        $progress = Progress::with(['user', 'lesson.module.course'])
            ->orderBy('completed_at', 'desc')
            ->paginate(30);

        return Inertia::render('Admin/Progress/Index', [
            'progress' => $progress,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'   => 'required|exists:users,id',
            'lesson_id' => 'required|exists:lessons,id',
        ]);

        $lesson = Lesson::findOrFail($validated['lesson_id']);

        return Progress::updateOrCreate(
            [
                'user_id'   => $validated['user_id'],
                'lesson_id' => $lesson->id,
            ],
            [
                'course_id'   => $lesson->course_id,
                'module_id'   => $lesson->module_id,
                'completed'   => true,
                'completed_at'=> now(),
            ]
        );
    }

    public function show(Progress $progress)
    {
        return Inertia::render('Admin/Progress/Show', [
            'progress' => $progress->load(['user', 'lesson.module.course']),
        ]);
    }

    public function destroy(Progress $progress)
    {
        $progress->delete();

        return redirect()
            ->route('admin.progress.index')
            ->with('success', 'Progress deleted successfully.');
    }

    public function userProgress($userId)
    {
        $progress = Progress::where('user_id', $userId)
            ->with('lesson.module.course')
            ->orderBy('completed_at', 'desc')
            ->paginate(50);

        return Inertia::render('User/Progress', [
            'progress' => $progress,
        ]);
    }
}