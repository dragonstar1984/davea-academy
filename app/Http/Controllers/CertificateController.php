<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index()
    {
        return Certificate::with(['user', 'course'])->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'course_id' => 'required|exists:courses,id',
            'certificate_url' => 'required',
        ]);

        return Certificate::create($request->only([
            'user_id',
            'course_id',
            'certificate_url',
        ]));
    }

    public function show(Certificate $certificate)
    {
        return $certificate->load(['user', 'course']);
    }

    public function destroy(Certificate $certificate)
    {
        $certificate->delete();
        return response()->json(['message' => 'Certificate deleted']);
    }

    public function userCertificates($userId)
    {
        return Certificate::where('user_id', $userId)
            ->with('course')
            ->get();
    }
}