<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Purchase;
use App\Models\Certificate;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return User::withCount('purchases')->get();
    }

    public function show(User $user)
    {
        return $user->load([
            'purchases.course.modules.lessons',
            'progress.lesson.module.course',
            'certificates.course'
        ]);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'sometimes|string',
            'email' => 'sometimes|email',
            'password' => 'sometimes|min:6',
        ]);

        $data = $request->only(['name', 'email', 'password']);

        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }

        $user->update($data);

        return $user;
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'User deleted']);
    }

    public function myCourses($userId)
    {
        return Purchase::where('user_id', $userId)
            ->with('course.modules.lessons')
            ->get();
    }

    public function myCertificates($userId)
    {
        return Certificate::where('user_id', $userId)
            ->with('course')
            ->get();
    }
}