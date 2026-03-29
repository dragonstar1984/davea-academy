<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Inertia\Inertia;

class PublicLessonController extends Controller
{
    public function show(Course $course, Lesson $lesson)
    {
        // Verificăm dacă lecția aparține cursului prin modul
        if ($lesson->module->course_id !== $course->id) {
            abort(404, 'Lecția nu aparține acestui curs.');
        }

        // Dacă lecția NU este gratuită → redirect înapoi la curs
        if (! $lesson->is_free) {
            return redirect()
                ->route('courses.show', $course->slug)
                ->with('error', 'Această lecție este premium.');
        }

        // Construim URL-ul către fișier (PDF / video / audio)
        $fileUrl = $lesson->content_path
            ? asset('storage/' . $lesson->content_path)
            : null;

        return Inertia::render('Public/Lesson', [
            // Trimitem doar datele necesare, nu modelul complet
            'course' => [
                'id'    => $course->id,
                'title' => $course->title,
                'slug'  => $course->slug,
            ],
            'lesson'  => $lesson,
            'fileUrl' => $fileUrl,
            'backUrl' => route('courses.show', $course->slug),
        ]);
    }
}