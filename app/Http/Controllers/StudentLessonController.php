<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Progress;
use Inertia\Inertia;

class StudentLessonController extends Controller
{
    public function show(Course $course, Lesson $lesson)
    {
        $user = auth()->user();

        // 1. Verificăm dacă lecția aparține cursului
        if ($lesson->module->course_id !== $course->id) {
            abort(404);
        }

        // 2. Verificăm accesul studentului sau adminului
        $isEnrolled = $user->courses()->where('course_id', $course->id)->exists();
        $isAdmin = $user->role === 'admin';

        if (!$isEnrolled && !$isAdmin) {
            abort(403, 'Nu ai acces la acest curs.');
        }

        // 3. Marcăm lecția ca finalizată în progres (doar pentru studenți)
        if (!$isAdmin) {
            Progress::updateOrCreate(
                [
                    'user_id'   => $user->id,
                    'course_id' => $course->id,
                    'module_id' => $lesson->module_id,
                    'lesson_id' => $lesson->id,
                ],
                [
                    'is_completed' => true,
                    'completed_at' => now(),
                ]
            );
        }

        // 4. Construim URL-ul către fișier
        $fileUrl = $lesson->content_path
            ? asset('storage/' . $lesson->content_path)
            : null;

        // 5. Returnăm lecția premium + accesul
        return Inertia::render('Student/Lessons/Show', [
            'course'    => $course,
            'lesson'    => $lesson,
            'fileUrl'   => $fileUrl,
            'hasAccess' => true,   // 🔥 FIX CRITIC
        ]);
    }
}
