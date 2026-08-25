@extends('layouts.app')
@section('title','My Applications | JobMate AI')
@section('content')
<div class="page-heading"><h1>My Applications</h1><p>Track the jobs you have applied for.</p></div>
<div class="card" style="overflow-x:auto"><table><thead><tr><th>Job</th><th>Category</th><th>Status</th><th>Applied On</th><th>Action</th></tr></thead><tbody>
@forelse($applications as $app)<tr><td><a style="font-weight:700;color:#4646b8;text-decoration:none" href="{{ route('jobs.show',$app->job) }}">{{ $app->job->title }}</a></td><td>{{ $app->job->category->name ?? 'General' }}</td><td><span class="tag">{{ ucfirst($app->status) }}</span></td><td>{{ $app->created_at->format('M d, Y') }}</td><td><form action="{{ route('jobs.cancel',$app->job) }}" method="POST">@csrf @method('DELETE')<button class="btn danger" type="submit">Cancel</button></form></td></tr>
@empty<tr><td colspan="5" style="text-align:center;padding:34px;color:#667085">You have not applied for any jobs yet.</td></tr>@endforelse
</tbody></table></div>
@endsection
