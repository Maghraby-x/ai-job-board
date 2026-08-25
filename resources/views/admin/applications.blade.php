@extends('layouts.app')
@section('title','Applications | JobMate AI')
@section('content')
<div class="page-heading"><h1>Job Applications</h1><p>Review every application submitted by candidates.</p></div>
<div class="card" style="overflow-x:auto"><table><thead><tr><th>Candidate</th><th>Job</th><th>Status</th><th>Applied On</th></tr></thead><tbody>@forelse($applications as $app)<tr><td><strong>{{ $app->user->name }}</strong><br><span class="muted">{{ $app->user->email }}</span></td><td>{{ $app->job->title }}</td><td><span class="tag">{{ ucfirst($app->status) }}</span></td><td>{{ $app->created_at->format('M d, Y') }}</td></tr>@empty<tr><td colspan="4" style="text-align:center;color:#667085">No applications found.</td></tr>@endforelse</tbody></table><div style="margin-top:20px">{{ $applications->links() }}</div></div>
@endsection
