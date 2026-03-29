<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Progress;
use Inertia\Inertia;

class StudentCourseController extends Controller
{
    /**
     * Afișează toate cursurile cumpărate de student.
     */
    public function index()
    {
        $courses = auth()->user()
            ->courses()
            ->with('category')
            ->get();

        return Inertia::render('Student/Courses/Index', [
            'courses' => $courses
        ]);
    }

    /**
     * Afișează un curs cumpărat + module + lecții + progres.
     */
    public function show(Course $course)
    {
        // verificăm dacă studentul are acces
        $hasAccess = auth()->user()
            ->courses()
            ->where('course_id', $course->id)
            ->exists();

        if (!$hasAccess) {
            abort(403, 'Nu ai acces la acest curs.');
        }

        // încărcăm modulele și lecțiile
        $course->load([
            'modules.lessons' => fn($q) => $q->orderBy('order')
        ]);

        // încărcăm progresul studentului pentru acest curs
        $progress = Progress::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->pluck('is_completed', 'lesson_id');

        return Inertia::render('Student/Courses/Show', [
            'course'   => $course,
            'progress' => $progress, // <--- ADĂUGAT
        ]);
    }
}