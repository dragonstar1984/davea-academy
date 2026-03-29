<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Inertia\Inertia;

class PublicCourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('category')
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Courses/Index', [
            'courses' => $courses,
        ]);
    }

    public function show(Course $course)
    {
        $course->load([
            'category',
            'modules.lessons' => fn ($q) => $q->orderBy('order'),
        ]);

        return Inertia::render('Courses/Show', [
            'course' => $course,
        ]);
    }
}