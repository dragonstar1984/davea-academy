<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminUserController extends Controller
{
    // LISTARE UTILIZATORI
    public function index()
    {
        return Inertia::render('Admin/Users/Index', [
            'users' => User::orderBy('id')->get()
        ]);
    }

    // FORMULAR CREARE
    public function create()
    {
        return Inertia::render('Admin/Users/Create');
    }

    // SALVARE UTILIZATOR NOU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,student'
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role'     => $validated['role']
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilizator creat cu succes!');
    }

    // FORMULAR EDITARE
    public function edit(User $user)
    {
        return Inertia::render('Admin/Users/Edit', [
            'user' => $user
        ]);
    }

    // ACTUALIZARE UTILIZATOR
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email',
            'role'  => 'required|in:admin,student'
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilizator actualizat cu succes!');
    }

    // ȘTERGERE UTILIZATOR
    public function destroy(User $user)
    {
        if ($user->id === 1) {
            return back()->with('error', 'Nu poți șterge administratorul principal.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilizator șters cu succes!');
    }
}