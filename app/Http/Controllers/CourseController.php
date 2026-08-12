<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class CourseController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PAGINI PUBLICE
    |--------------------------------------------------------------------------
    */

    public function indexPublic()
    {
        $courses = Course::with('category')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return Inertia::render('Public/Courses/Index', [
            'courses' => $courses
        ]);
    }

    public function showPublic(Course $course)
    {
        $course->load([
            'modules.lessons' => function ($q) {
                $q->select(
                    'lessons.id',
                    'lessons.module_id',
                    'lessons.title',
                    'lessons.slug',
                    'lessons.is_free',
                    'lessons.content_type',
                    'lessons.content_path',
                    'lessons.order'
                );
            },
            'category'
        ]);

        $user = auth()->user();

        // User înscris?
        $isEnrolled = $user
            ? $user->courses()->where('course_id', $course->id)->exists()
            : false;

        // 🔥 FIX LOGICĂ ACCES PREMIUM
        // Acces premium = user înscris SAU curs gratuit
        $hasAccess = $isEnrolled || $course->price == 0;

        return Inertia::render('Public/Courses/Show', [
            'course' => [
                ...$course->toArray(),

                // Promo
                'discounted_price' => $course->discounted_price,
                'is_promo_active' => $course->is_promo_active,
            ],

            // Flags reale
            'isEnrolled' => $isEnrolled,
            'hasAccess' => $hasAccess,

            // Alte props
            'isLogged' => auth()->check(),
            'canBuy' => !$isEnrolled && $course->price > 0,
            'price' => $course->price,
            'finalPrice' => $course->discounted_price ?? $course->price,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | PAGINI STUDENT
    |--------------------------------------------------------------------------
    */

    public function show(Course $course)
    {
        $course->load('modules.lessons', 'category');

        return Inertia::render('Courses/Show', [
            'course' => $course
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $courses = Course::with('category')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $courses->getCollection()->transform(function ($course) {
            return [
                'id' => $course->id,
                'title' => $course->title,
                'slug' => $course->slug,
                'price' => $course->price,
                'category' => $course->category,
                'status' => $course->status,
                'image' => $course->image,

                'promo_percent' => $course->promo_percent,
                'promo_limit' => $course->promo_limit,
                'promo_used' => $course->promo_used,
                'promo_expires_at' => $course->promo_expires_at,
                'discounted_price' => $course->discounted_price,
                'is_promo_active' => $course->is_promo_active,
            ];
        });

        return Inertia::render('Admin/Courses/Index', [
            'courses' => $courses
        ]);
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return Inertia::render('Admin/Courses/Create', [
            'categories' => $categories
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|min:3',
            'description' => 'required|min:10',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'nullable|numeric',
            'image'       => 'nullable|image|max:2048',
            'status'      => 'required|string',

            'promo_percent'     => 'nullable|numeric|min:1|max:100',
            'promo_limit'       => 'nullable|numeric|min:1',
            'promo_expires_at'  => 'nullable|date',
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('courses', 'public')
            : null;

        Course::create([
            ...$validated,
            'slug'  => Str::slug($validated['title']),
            'image' => $imagePath,
            'promo_used' => 0,
        ]);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Curs creat cu succes.');
    }

    public function adminShow(Course $course)
    {
        $course->load('modules.lessons', 'category');

        return Inertia::render('Admin/Courses/Show', [
            'course' => $course
        ]);
    }

    public function edit(Course $course)
    {
        $categories = Category::orderBy('name')->get();

        return Inertia::render('Admin/Courses/Edit', [
            'course'     => $course,
            'categories' => $categories
        ]);
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title'       => 'required|min:3',
            'description' => 'required|min:10',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'nullable|numeric',
            'image'       => 'nullable|image|max:2048',
            'status'      => 'required|string',

            'promo_percent'     => 'nullable|numeric|min:1|max:100',
            'promo_limit'       => 'nullable|numeric|min:1',
            'promo_expires_at'  => 'nullable|date',
        ]);

        $imagePath = $course->image;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('courses', 'public');
        }

        $course->update([
            ...$validated,
            'slug'  => Str::slug($validated['title']),
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Curs actualizat cu succes.');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Curs șters cu succes.');
    }
}
