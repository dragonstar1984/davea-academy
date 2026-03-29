<?php

namespace App\Http\Controllers;

use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function index()
    {
        return Language::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|max:5',
            'name' => 'required',
        ]);

        return Language::create($request->all());
    }

    public function show(Language $language)
    {
        return $language;
    }

    public function update(Request $request, Language $language)
    {
        $language->update($request->all());
        return $language;
    }

    public function destroy(Language $language)
    {
        $language->delete();
        return response()->json(['message' => 'Language deleted']);
    }
}