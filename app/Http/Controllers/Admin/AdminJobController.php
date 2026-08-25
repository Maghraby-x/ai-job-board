<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\JobPost;
use Illuminate\Http\Request;

class AdminJobController extends Controller
{
    public function index()
    {
        $jobs = JobPost::withCount('applications')->latest()->paginate(10);

        return view('admin.jobs.index', compact('jobs'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.jobs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateJob($request);
        $validated['admin_id'] = auth()->id();

        JobPost::create($validated);

        return redirect()->route('admin.jobs.index')->with('success', 'Job created successfully.');
    }

    public function edit(JobPost $job)
    {
        $categories = Category::all();

        return view('admin.jobs.edit', compact('job', 'categories'));
    }

    public function update(Request $request, JobPost $job)
    {
        $validated = $this->validateJob($request);
        $job->update($validated);

        return redirect()->route('admin.jobs.index')->with('success', 'Job updated successfully.');
    }

    public function destroy(JobPost $job)
    {
        $job->delete();

        return back()->with('success', 'Job deleted successfully.');
    }

    private function validateJob(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'required_skills' => ['required', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'location' => ['required', 'string', 'max:255'],
            'work_type' => ['required', 'in:Remote,On-site,Hybrid'],
            'salary' => ['nullable', 'numeric'],
            'application_deadline' => ['required', 'date'],
        ]);
    }
}
