<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use App\Models\User;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $message = trim($request->message);
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'answer' => 'Please sign in first to use the AI assistant.'
            ], 401);
        }

        $answer = $user->isAdmin()
            ? $this->handleAdminQuestion($message)
            : $this->handleCandidateQuestion($message, $user);

        return response()->json([
            'answer' => $answer
        ]);
    }

    private function handleAdminQuestion(string $message): string
    {
        $msg = Str::lower($message);

        if (
            str_contains($msg, 'how many candidates') ||
            str_contains($msg, 'candidate count')
        ) {
            $count = User::where('role', 'candidate')->count();

            return "There are {$count} registered candidates.";
        }

        if (
            str_contains($msg, 'most applications') ||
            str_contains($msg, 'most applied')
        ) {
            $job = JobPost::withCount('applications')
                ->orderByDesc('applications_count')
                ->first();

            return $job
                ? "{$job->title} has the most applications with {$job->applications_count} applications."
                : 'There are no jobs yet.';
        }

        if (
            str_contains($msg, 'list all available jobs') ||
            str_contains($msg, 'list all jobs') ||
            str_contains($msg, 'available jobs')
        ) {
            $titles = JobPost::whereDate(
                'application_deadline',
                '>=',
                now()
            )
            ->pluck('title')
            ->implode(', ');

            return $titles
                ? "Available jobs: {$titles}."
                : 'There are no available jobs right now.';
        }

        if (str_contains($msg, 'programming')) {
            $jobs = JobPost::whereDate(
                    'application_deadline',
                    '>=',
                    now()
                )
                ->whereHas(
                    'category',
                    fn ($q) => $q->where(
                        'name',
                        'like',
                        '%Programming%'
                    )
                )
                ->pluck('title')
                ->implode(', ');

            return $jobs
                ? "Programming jobs: {$jobs}."
                : 'There are no Programming jobs available right now.';
        }

        return $this->askGemini(
            $message,
            $this->buildAdminContext()
        );
    }

    private function handleCandidateQuestion(
        string $message,
        User $user
    ): string {
        $msg = Str::lower($message);

        $rankedJobs = $this->rankJobsForUser($user);

        if (
            str_contains($msg, 'best jobs') ||
            str_contains($msg, 'best job') ||
            str_contains($msg, 'recommend')
        ) {
            if ($rankedJobs->isEmpty()) {
                return 'There are no open jobs available right now.';
            }

            $top = $rankedJobs
                ->take(3)
                ->map(
                    fn ($item) =>
                    $item['job']->title .
                    ' (' .
                    $item['score'] .
                    '% match)'
                )
                ->implode(', ');

            return "Your best current matches are: {$top}.";
        }

        if (
            str_contains($msg, 'match my skills') ||
            str_contains($msg, 'jobs match') ||
            str_contains($msg, 'which jobs')
        ) {
            if ($rankedJobs->isEmpty()) {
                return 'There are no open jobs available right now.';
            }

            $top = $rankedJobs
                ->filter(
                    fn ($item) =>
                    $item['score'] > 0
                )
                ->take(4)
                ->map(
                    fn ($item) =>
                    $item['job']->title .
                    ' (' .
                    $item['score'] .
                    '%)'
                )
                ->implode(', ');

            return $top
                ? "Jobs that match your profile: {$top}."
                : 'I could not find a strong match yet. Add more skills and profile information for better recommendations.';
        }

        if (
            str_contains($msg, 'skills should i learn') ||
            str_contains($msg, 'what skills') ||
            str_contains($msg, 'learn')
        ) {
            $current = collect($user->skillsArray())
                ->map(
                    fn ($skill) =>
                    Str::lower(trim($skill))
                );

            $missing = $rankedJobs
                ->take(4)
                ->flatMap(
                    fn ($item) =>
                    $item['job']->requiredSkillsArray()
                )
                ->map(
                    fn ($skill) =>
                    trim($skill)
                )
                ->filter(
                    fn ($skill) =>
                    !$current->contains(
                        Str::lower($skill)
                    )
                )
                ->countBy()
                ->sortDesc()
                ->keys()
                ->take(5)
                ->implode(', ');

            return $missing
                ? "Useful skills to learn next: {$missing}."
                : 'Your current skills already cover the main requirements of the available jobs.';
        }

        return $this->askGemini(
            $message,
            $this->buildCandidateContext($user)
        );
    }

    private function rankJobsForUser(User $user)
    {
        $userSkills = collect($user->skillsArray())
            ->map(
                fn ($skill) =>
                Str::lower(trim($skill))
            )
            ->filter()
            ->unique();

        $profileText = Str::lower(
            trim(
                ($user->job_title ?? '') .
                ' ' .
                ($user->profile_description ?? '')
            )
        );

        $profileWords = collect(
            preg_split(
                '/[^a-z0-9+#.]+/i',
                $profileText,
                -1,
                PREG_SPLIT_NO_EMPTY
            )
        )
        ->filter(
            fn ($word) =>
            strlen($word) >= 3
        )
        ->unique();

        return JobPost::with('category')
            ->whereDate(
                'application_deadline',
                '>=',
                now()
            )
            ->get()
            ->map(
                function (JobPost $job) use (
                    $userSkills,
                    $profileWords
                ) {
                    $jobSkills = collect(
                        $job->requiredSkillsArray()
                    )
                    ->map(
                        fn ($skill) =>
                        Str::lower(trim($skill))
                    )
                    ->filter()
                    ->unique();

                    $skillScore = 0;

                    if ($jobSkills->isNotEmpty()) {
                        $matchedSkills = $jobSkills
                            ->filter(
                                fn ($skill) =>
                                $userSkills->contains($skill)
                            )
                            ->count();

                        $skillScore =
                            ($matchedSkills /
                            $jobSkills->count())
                            * 70;
                    }

                    $jobText = Str::lower(
                        $job->title .
                        ' ' .
                        $job->description
                    );

                    $textScore = 0;

                    if ($profileWords->isNotEmpty()) {
                        $matchedWords = $profileWords
                            ->filter(
                                fn ($word) =>
                                str_contains(
                                    $jobText,
                                    $word
                                )
                            )
                            ->count();

                        $textScore = min(
                            30,
                            (
                                $matchedWords /
                                $profileWords->count()
                            ) * 30
                        );
                    }

                    return [
                        'job' => $job,
                        'score' => (int) round(
                            min(
                                100,
                                $skillScore +
                                $textScore
                            )
                        ),
                    ];
                }
            )
            ->sortByDesc('score')
            ->values();
    }

    private function buildAdminContext(): string
    {
        $jobs = JobPost::with('category')
            ->get()
            ->map(
                fn ($job) =>
                "- {$job->title} (" .
                ($job->category->name ?? 'Uncategorized') .
                ") | Location: {$job->location}" .
                " | Work type: {$job->work_type}" .
                " | Applications: {$job->applications()->count()}"
            )
            ->implode("\n");

        $candidateCount = User::where(
            'role',
            'candidate'
        )->count();

        return <<<TEXT
You are the AI assistant for JobMate AI.

The current user is an administrator.

You can answer general questions as well as questions about the JobMate AI system.

Current number of registered candidates:
{$candidateCount}

Current jobs:
{$jobs}

When the question is about the system, use the provided database information.

You can also explain how to use the website, including:
- creating and managing jobs
- viewing candidates
- viewing job applications
- using the dashboard
- job categories
- application deadlines
- salaries
- work types

Answer clearly and naturally in English.
Do not invent database information that is not provided.
TEXT;
    }

    private function buildCandidateContext(User $user): string
    {
        $skills = $user->skills ?: 'Not specified';

        $jobs = JobPost::whereDate(
                'application_deadline',
                '>=',
                now()
            )
            ->get()
            ->map(
                fn ($job) =>
                "- {$job->title}" .
                " | Required skills: {$job->required_skills}" .
                " | Location: {$job->location}" .
                " | Work type: {$job->work_type}" .
                " | Salary: {$job->salary}" .
                " | Deadline: {$job->application_deadline}"
            )
            ->implode("\n");

        return <<<TEXT
You are the AI assistant for JobMate AI.

You are talking to a candidate.

Candidate information:
Name: {$user->name}
Job title: {$user->job_title}
Skills: {$skills}
Profile description: {$user->profile_description}

Available jobs:
{$jobs}

You should answer any reasonable question from the candidate.

For questions about JobMate AI, explain the website accurately.

Useful website information:
- Candidates can browse available jobs.
- Candidates can open a job to view its details.
- Candidates can apply for a job.
- A CV must be uploaded before submitting an application.
- Candidates can view their applications from the Applications page.
- Candidates can cancel an application from the Applications page.
- Candidates can update their profile from My Profile.
- The Dashboard shows available jobs, application count, skills and job recommendations.
- Job recommendations are based on profile information, job title and skills.

If the candidate asks about job recommendations, use their profile and the available jobs.

If the candidate asks a general career or technology question, answer normally.

Answer clearly, naturally and concisely in English.
TEXT;
    }

    private function askGemini(
        string $userMessage,
        string $systemContext
    ): string {
        $apiKey = config('services.gemini.key');

        $model = config(
            'services.gemini.model',
            'gemini-2.5-flash'
        );

        if (
            !$apiKey ||
            $apiKey === 'put_your_gemini_api_key_here'
        ) {
            return 'Gemini is not configured yet. Please add your Gemini API key to the .env file.';
        }

        try {
            $client = new Client();

            $response = $client->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                [
                    'headers' => [
                        'x-goog-api-key' => $apiKey,
                        'Content-Type' => 'application/json',
                    ],

                    'json' => [
                        'system_instruction' => [
                            'parts' => [
                                [
                                    'text' => $systemContext
                                ]
                            ]
                        ],

                        'contents' => [
                            [
                                'role' => 'user',
                                'parts' => [
                                    [
                                        'text' => $userMessage
                                    ]
                                ]
                            ]
                        ],

                        'generationConfig' => [
                            'temperature' => 0.5,
                            'maxOutputTokens' => 800,
                        ],
                    ],

                    'timeout' => 30,
                ]
            );

            $data = json_decode(
                $response->getBody()->getContents(),
                true
            );

            return $data['candidates'][0]['content']['parts'][0]['text']
                ?? 'I could not generate an answer right now.';

        } catch (\Throwable $e) {

            \Log::error(
                'Gemini chatbot error',
                [
                    'message' => $e->getMessage(),
                ]
            );

            return 'The AI service is temporarily unavailable. Please try again in a moment.';
        }
    }
}