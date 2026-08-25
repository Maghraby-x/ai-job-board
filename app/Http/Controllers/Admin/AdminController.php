<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobPost;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'candidates' => User::where('role', 'candidate')->count(),
            'jobs' => JobPost::count(),
            'applications' => JobApplication::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function candidates()
    {
        $candidates = User::where('role', 'candidate')->withCount('jobApplications')->paginate(10);

        return view('admin.candidates', compact('candidates'));
    }

    public function applications()
    {
        $applications = JobApplication::with(['user', 'job'])->latest()->paginate(10);

        return view('admin.applications', compact('applications'));
    }
}
