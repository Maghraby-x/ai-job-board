@extends('layouts.app')
@section('title','Candidates | JobMate AI')
@section('content')
<div class="page-heading"><h1>Candidates</h1><p>All registered candidate accounts.</p></div>
<div class="card" style="overflow-x:auto"><table><thead><tr><th>Name</th><th>Email</th><th>Job Title</th><th>Phone</th><th>Skills</th><th>Applications</th></tr></thead><tbody>@forelse($candidates as $c)<tr><td><strong>{{ $c->name }}</strong></td><td>{{ $c->email }}</td><td>{{ $c->job_title ?: '—' }}</td><td>{{ $c->phone_number ?: '—' }}</td><td>{{ $c->skills ?: '—' }}</td><td>{{ $c->job_applications_count }}</td></tr>@empty<tr><td colspan="6" style="text-align:center;color:#667085">No candidates found.</td></tr>@endforelse</tbody></table><div style="margin-top:20px">{{ $candidates->links() }}</div></div>
@endsection
