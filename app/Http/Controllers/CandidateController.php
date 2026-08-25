<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    public function editProfile()
    {
        return view('candidate.profile', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'min:16', 'max:100'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'profile_description' => ['nullable', 'string'],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'skills' => ['nullable', 'string'],
            'profile_image' => ['nullable', 'image', 'max:2048'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')
                ->store('profile_images', 'public');
        }

        if ($request->hasFile('resume')) {
            $validated['resume'] = $request->file('resume')
                ->store('resumes', 'public');
        }

        $user->update($validated);

        return back()->with('success', 'Your profile has been updated successfully.');
    }
}
