<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\JobApplication;
use App\Models\JobPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = JobPost::query()
            ->with('category')
            ->whereDate('application_deadline', '>=', now());

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('name', $request->category));
        }

        if ($request->filled('work_type')) {
            $query->where('work_type', $request->work_type);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%'.$request->search.'%')
                    ->orWhere('description', 'like', '%'.$request->search.'%')
                    ->orWhere('required_skills', 'like', '%'.$request->search.'%');
            });
        }

        $jobs = $query->latest()->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('jobs.index', compact('jobs', 'categories'));
    }

    public function show(JobPost $job)
    {
        $alreadyApplied = false;

        if (auth()->check()) {
            $alreadyApplied = JobApplication::where('user_id', auth()->id())
                ->where('job_id', $job->id)
                ->exists();
        }

        return view('jobs.show', compact('job', 'alreadyApplied'));
    }

    public function apply(JobPost $job)
    {
        $user = auth()->user();

        if (! $user) {
            return redirect()->route('login')->with('error', 'Please sign in before applying.');
        }

        if (empty($user->resume)) {
            return redirect()
                ->route('candidate.profile.edit')
                ->with('error', 'Please upload your CV before applying for a job.');
        }

        if ($job->isExpired()) {
            return back()->with('error', 'The application deadline for this job has passed.');
        }

        JobApplication::firstOrCreate([
            'user_id' => $user->id,
            'job_id' => $job->id,
        ]);

        return back()->with('success', 'Your application was submitted successfully.');
    }

    public function cancel(JobPost $job)
    {
        JobApplication::where('user_id', auth()->id())
            ->where('job_id', $job->id)
            ->delete();

        return back()->with('success', 'Your application has been cancelled.');
    }

    public function myApplications()
    {
        $applications = JobApplication::with(['job.category'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('candidate.applications', compact('applications'));
    }

    public function dashboard()
    {
        $user = auth()->user();

        $openJobs = JobPost::whereDate('application_deadline', '>=', now())->count();
        $myApplications = JobApplication::where('user_id', $user->id)->count();
        $profileSkills = count($user->skillsArray());

        $recommendedJobs = JobPost::with('category')
            ->whereDate('application_deadline', '>=', now())
            ->get()
            ->map(function (JobPost $job) use ($user) {
                $job->match_percentage = $this->calculateMatch($user, $job);
                return $job;
            })
            ->sortByDesc('match_percentage')
            ->take(4)
            ->values();

        return view('candidate.dashboard', compact(
            'openJobs',
            'myApplications',
            'profileSkills',
            'recommendedJobs'
        ));
    }

    private function calculateMatch($user, JobPost $job): int
    {
        $userSkills = collect($user->skillsArray())
            ->map(fn ($skill) => Str::lower(trim($skill)))
            ->filter()
            ->unique();

        $jobSkills = collect($job->requiredSkillsArray())
            ->map(fn ($skill) => Str::lower(trim($skill)))
            ->filter()
            ->unique();

        $skillScore = 0;
        if ($jobSkills->isNotEmpty()) {
            $matched = $jobSkills->filter(fn ($skill) => $userSkills->contains($skill))->count();
            $skillScore = ($matched / $jobSkills->count()) * 70;
        }

        $profileText = Str::lower(trim(($user->job_title ?? '').' '.($user->profile_description ?? '')));
        $jobText = Str::lower($job->title.' '.$job->description);

        $profileWords = collect(preg_split('/[^a-z0-9+#.]+/i', $profileText, -1, PREG_SPLIT_NO_EMPTY))
            ->filter(fn ($word) => strlen($word) >= 3)
            ->unique();

        $textMatches = $profileWords->filter(fn ($word) => str_contains($jobText, $word))->count();
        $textScore = $profileWords->isNotEmpty()
            ? min(30, ($textMatches / $profileWords->count()) * 30)
            : 0;

        return (int) round(min(100, $skillScore + $textScore));
    }
}
