<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Course;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ModuleController extends Controller
{
    public function index(Course $course)
    {
        $modules = $course->modules()
            ->orderBy('order')
            ->with('lessons')
            ->get();

        return Inertia::render('Admin/Courses/Modules/Index', [
            'course'  => $course,
            'modules' => $modules,
        ]);
    }

    public function create(Course $course)
    {
        return Inertia::render('Admin/Courses/Modules/Create', [
            'course' => $course,
        ]);
    }

    public function store(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'order' => 'nullable|integer|min:1',
        ]);

        $validated['course_id'] = $course->id;

        Module::create($validated);

        return redirect()
            ->route('admin.courses.modules.index', $course->id)
            ->with('success', 'Modul creat cu succes.');
    }

    public function edit(Course $course, Module $module)
    {
        $module->load(['lessons' => function ($q) {
            $q->orderBy('order');
        }]);

        return Inertia::render('Admin/Courses/Modules/Edit', [
            'course'  => $course,
            'module'  => $module,
            'lessons' => $module->lessons,
        ]);
    }

    public function update(Request $request, Course $course, Module $module)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'order' => 'nullable|integer|min:1',
        ]);

        $module->update($validated);

        return redirect()
            ->route('admin.courses.modules.index', $course->id)
            ->with('success', 'Modul actualizat cu succes.');
    }

    public function destroy(Course $course, Module $module)
    {
        $module->delete();

        return redirect()
            ->route('admin.courses.modules.index', $course->id)
            ->with('success', 'Modul șters cu succes.');
    }
}