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
        $user = auth()->user();

        // Verificăm dacă studentul este înscris (are înregistrare în pivotul course_user)
        $isEnrolled = $user->courses()->where('course_id', $course->id)->exists();
        $isAdmin = $user->role === 'admin';

        // Dacă nu e înscris și nu e admin, nu are acces
        if (!$isEnrolled && !$isAdmin) {
            abort(403, 'Nu ai acces la acest curs.');
        }

        // Încărcăm modulele și lecțiile
        $course->load([
            'modules.lessons' => fn($q) => $q->orderBy('order')
        ]);

        // Încărcăm progresul studentului pentru acest curs
        $progress = Progress::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->pluck('is_completed', 'lesson_id');

        // 🔥 FIX FINAL — Studentul are acces dacă a trecut de verificarea de mai sus
        $hasAccess = true;

        return Inertia::render('Student/Courses/Show', [
            'course'     => $course,
            'progress'   => $progress,
            'isEnrolled' => $isEnrolled,
            'hasAccess'  => $hasAccess,   // <--- AICI era problema
        ]);
    }
}
