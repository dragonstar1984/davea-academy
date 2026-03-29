<?php

namespace App\Http\Controllers;

use App\Models\Course;

class PublicController extends Controller
{
    public function index()
    {
        $courses = Course::with('category')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return inertia('Public/Home', [
            'courses' => $courses,
        ]);
    }
}