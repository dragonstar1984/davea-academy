<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Module;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LessonController extends Controller
{
    public function index(Module $module)
    {
        $lessons = $module->lessons()
            ->orderBy('order')
            ->get();

        return Inertia::render('Admin/Modules/Lessons/Index', [
            'module'  => $module,
            'lessons' => $lessons,
        ]);
    }

    public function create(Module $module)
    {
        return Inertia::render('Admin/Modules/Lessons/Create', [
            'module' => $module,
        ]);
    }

    public function store(Request $request, Module $module)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'slug'          => 'required|string|unique:lessons,slug',
            'content_type'  => 'required|in:pdf,audio,video,text',
            'content_path'  => 'nullable|string',
            'is_free'       => 'boolean',
            'order'         => 'nullable|integer|min:1',
            'file'          => 'nullable|file|mimes:pdf,mp4,mp3,wav,mov,avi|max:51200',
        ]);

        if ($request->hasFile('file')) {
            $validated['content_path'] = $request->file('file')->store('lessons', 'public');
        }

        $validated['module_id'] = $module->id;
        $validated['course_id'] = $module->course_id;

        Lesson::create($validated);

        return redirect()
            ->route('admin.modules.lessons.index', $module->id)
            ->with('success', 'Lecție creată cu succes.');
    }

    public function edit(Module $module, Lesson $lesson)
    {
        if ($lesson->module_id !== $module->id) {
            abort(404);
        }

        return Inertia::render('Admin/Modules/Lessons/Edit', [
            'module'  => $module,
            'lesson'  => $lesson,
            'fileUrl' => $lesson->content_path
                ? asset('storage/' . $lesson->content_path)
                : null,
        ]);
    }

    public function update(Request $request, Module $module, Lesson $lesson)
    {
        if ($lesson->module_id !== $module->id) {
            abort(404);
        }

        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'slug'          => 'required|string|unique:lessons,slug,' . $lesson->id,
            'content_type'  => 'required|in:pdf,audio,video,text',
            'content_path'  => 'nullable|string',
            'is_free'       => 'boolean',
            'order'         => 'nullable|integer|min:1',
            'file'          => 'nullable|file|mimes:pdf,mp4,mp3,wav,mov,avi|max:51200',
        ]);

        if ($request->hasFile('file')) {
            $validated['content_path'] = $request->file('file')->store('lessons', 'public');
        }

        $lesson->update($validated);

        return redirect()
            ->route('admin.modules.lessons.index', $module->id)
            ->with('success', 'Lecție actualizată cu succes.');
    }

    public function destroy(Module $module, Lesson $lesson)
    {
        if ($lesson->module_id !== $module->id) {
            abort(404);
        }

        $lesson->delete();

        return redirect()
            ->route('admin.modules.lessons.index', $module->id)
            ->with('success', 'Lecție ștearsă cu succes.');
    }

    public function reorder(Request $request, Module $module)
    {
        foreach ($request->ordered as $item) {
            Lesson::where('id', $item['id'])
                ->update(['order' => $item['order']]);
        }

        return back()->with('success', 'Ordinea lecțiilor a fost actualizată.');
    }

    public function allLessons()
    {
        return Inertia::render('Admin/Lessons/All', [
            'lessons' => Lesson::with('module.course')
                ->orderBy('id')
                ->paginate(50),
        ]);
    }

    public function show(Lesson $lesson)
    {
        $fileUrl = $lesson->content_path
            ? asset('storage/' . $lesson->content_path)
            : null;

        $course = $lesson->module->course;
        $user = auth()->user();

        // User înscris?
        $isEnrolled = $user
            ? $user->courses()->where('course_id', $course->id)->exists()
            : false;

        // Acces premium = lecție gratuită OR user înscris
        $hasAccess = $lesson->is_free || $isEnrolled;

        return Inertia::render('Student/Lessons/Show', [
            'course'     => $course,
            'lesson'     => $lesson,
            'fileUrl'    => $fileUrl,
            'hasAccess'  => $hasAccess,
            'isEnrolled' => $isEnrolled,
            'backUrl'    => url()->previous(),
        ]);
    }
}
