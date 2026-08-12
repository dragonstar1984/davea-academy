<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\StudentCourseController;
use App\Http\Controllers\StudentLessonController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\PublicLessonController;
use App\Http\Controllers\StripeController;

/*
|--------------------------------------------------------------------------
| PAGINA PRINCIPALĂ PUBLICĂ
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'index'])->name('public.home');

/*
|--------------------------------------------------------------------------
| PAGINI INFORMAȚII PUBLICE
|--------------------------------------------------------------------------
*/
Route::get('/despre-noi', fn() => inertia('Public/About'))->name('about');
Route::get('/contact', fn() => inertia('Public/Contact'))->name('contact');
Route::get('/faq', fn() => inertia('Public/FAQ'))->name('faq');
Route::get('/cum-functioneaza', fn() => inertia('Public/HowItWorks'))->name('how');
Route::get('/testimoniale', fn() => inertia('Public/Testimonials'))->name('testimonials');
Route::get('/politica-de-rambursare', fn() => inertia('Public/RefundPolicy'))->name('refund');
Route::get('/termeni-si-conditii', fn() => inertia('Public/Terms'))->name('terms');
Route::get('/politica-de-confidentialitate', fn() => inertia('Public/PrivacyPolicy'))->name('privacy');

/*
|--------------------------------------------------------------------------
| PAGINA DE ÎNREGISTRARE
|--------------------------------------------------------------------------
*/
Route::get('/inregistrare', fn() => inertia('Auth/Register'))->name('register.romanian');

/*
|--------------------------------------------------------------------------
| CURSURI PUBLICE
|--------------------------------------------------------------------------
*/
Route::get('/cursuri', [CourseController::class, 'indexPublic'])->name('courses.index');
Route::get('/cursuri/{course:slug}', [CourseController::class, 'showPublic'])->name('courses.show');

/*
|--------------------------------------------------------------------------
| STRIPE CHECKOUT ROUTES
|--------------------------------------------------------------------------
*/
Route::post('/checkout/{course}', [StripeController::class, 'createCheckoutSession'])
    ->middleware(['auth'])
    ->name('checkout.start');

Route::get('/checkout/success', [StripeController::class, 'checkoutSuccess'])
    ->name('checkout.success');

Route::get('/checkout/cancel', [StripeController::class, 'checkoutCancel'])
    ->name('checkout.cancel');

Route::post('/stripe/webhook', [StripeController::class, 'handleWebhook'])
    ->withoutMiddleware([VerifyCsrfToken::class])
    ->name('stripe.webhook');

/*
|--------------------------------------------------------------------------
| LECȚII GRATUITE
|--------------------------------------------------------------------------
*/
Route::get('/cursuri/{course:slug}/lectii/{lesson:slug}', [PublicLessonController::class, 'show'])
    ->name('lessons.show');

/*
|--------------------------------------------------------------------------
| DASHBOARD STUDENT / ADMIN
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {

    if (auth()->user()->role === 'admin') {
        return inertia('Admin/Dashboard', [
            'courses' => \App\Models\Course::with('modules.lessons')->get(),
            'users'   => \App\Models\User::count(),
        ]);
    }

    return inertia('Student/Dashboard', [
        'myCourses' => auth()->user()->courses()->with('category')->get(),
        'allCourses' => \App\Models\Course::with('category')->get(),
    ]);

})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| ZONA STUDENT
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/student/cursuri', [StudentCourseController::class, 'index'])->name('student.courses.index');
    Route::get('/student/cursuri/{course}', [StudentCourseController::class, 'show'])->name('student.courses.show');

    Route::get('/student/cursuri/{course}/lectii/{lesson}', [StudentLessonController::class, 'show'])
        ->name('student.lessons.show');

    /*
    |--------------------------------------------------------------------------
    | PROFIL
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ZONA ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/', fn() => redirect()->route('dashboard'))->name('admin.home');

        /*
        |--------------------------------------------------------------------------
        | USERS
        |--------------------------------------------------------------------------
        */
        Route::prefix('users')->group(function () {
            Route::get('/', [AdminUserController::class, 'index'])->name('admin.users.index');
            Route::get('/create', [AdminUserController::class, 'create'])->name('admin.users.create');
            Route::post('/', [AdminUserController::class, 'store'])->name('admin.users.store');
            Route::get('/{user}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
            Route::put('/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
            Route::post('/{user}/delete', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
        });

        /*
        |--------------------------------------------------------------------------
        | COURSES
        |--------------------------------------------------------------------------
        */
        Route::prefix('courses')->group(function () {

            Route::get('/', [CourseController::class, 'index'])->name('admin.courses.index');
            Route::get('/create', [CourseController::class, 'create'])->name('admin.courses.create');
            Route::post('/', [CourseController::class, 'store'])->name('admin.courses.store');

            Route::prefix('{course}')->group(function () {

                Route::get('/', [CourseController::class, 'adminShow'])->name('admin.courses.show');
                Route::get('/edit', [CourseController::class, 'edit'])->name('admin.courses.edit');
                Route::put('/', [CourseController::class, 'update'])->name('admin.courses.update');
                Route::delete('/', [CourseController::class, 'destroy'])->name('admin.courses.destroy');

                /*
                |--------------------------------------------------------------------------
                | MODULES
                |--------------------------------------------------------------------------
                */
                Route::get('/modules', [ModuleController::class, 'index'])->name('admin.courses.modules.index');
                Route::get('/modules/create', [ModuleController::class, 'create'])->name('admin.courses.modules.create');
                Route::post('/modules', [ModuleController::class, 'store'])->name('admin.courses.modules.store');
                Route::get('/modules/{module}/edit', [ModuleController::class, 'edit'])->name('admin.courses.modules.edit');
                Route::put('/modules/{module}', [ModuleController::class, 'update'])->name('admin.courses.modules.update');
                Route::delete('/modules/{module}', [ModuleController::class, 'destroy'])->name('admin.courses.modules.destroy');
            });
        });

        /*
        |--------------------------------------------------------------------------
        | LESSONS
        |--------------------------------------------------------------------------
        */
        Route::prefix('modules/{module}/lessons')->group(function () {
            Route::get('/', [LessonController::class, 'index'])->name('admin.modules.lessons.index');
            Route::get('/create', [LessonController::class, 'create'])->name('admin.modules.lessons.create');
            Route::post('/', [LessonController::class, 'store'])->name('admin.modules.lessons.store');
            Route::get('/{lesson}/edit', [LessonController::class, 'edit'])->name('admin.modules.lessons.edit');
            Route::put('/{lesson}', [LessonController::class, 'update'])->name('admin.modules.lessons.update');
            Route::delete('/{lesson}', [LessonController::class, 'destroy'])->name('admin.modules.lessons.destroy');
        });
    });

/*
|--------------------------------------------------------------------------
| SERVIREA IMAGINILOR
|--------------------------------------------------------------------------
*/
Route::get('/images/{filename}', function ($filename) {
    $path = public_path('images/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path);
});

/*
|--------------------------------------------------------------------------
| TEST — verificăm dacă userul este înscris în curs
|--------------------------------------------------------------------------
*/
Route::get('/test-enroll', function () {
    $user = auth()->user();

    if (!$user) {
        return 'Nu ești logat.';
    }

    return $user->courses()->pluck('course_id');
});

/*
|--------------------------------------------------------------------------
| FALLBACK 404
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    return inertia('Public/NotFound');
})->name('404');

require __DIR__.'/auth.php';
