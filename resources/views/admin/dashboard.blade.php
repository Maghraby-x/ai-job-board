@extends('layouts.app')
@section('title','Admin Dashboard | JobMate AI')
@section('content')
<style>.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}.stat h3{margin:0;color:#667085;font-size:14px}.stat p{font-size:34px;font-weight:800;margin:10px 0 0}.admin-actions{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:28px}.admin-actions a{text-decoration:none}.action-card{transition:.2s}.action-card:hover{transform:translateY(-3px)}@media(max-width:750px){.stats,.admin-actions{grid-template-columns:1fr}}</style>
<div class="page-heading"><h1>Admin Dashboard</h1><p>Monitor candidates, jobs, and applications from one place.</p></div>
<div class="stats"><div class="card stat"><h3>Registered Candidates</h3><p>{{ $stats['candidates'] }}</p></div><div class="card stat"><h3>Total Jobs</h3><p>{{ $stats['jobs'] }}</p></div><div class="card stat"><h3>Total Applications</h3><p>{{ $stats['applications'] }}</p></div></div>
<div class="admin-actions"><a href="{{ route('admin.jobs.index') }}"><div class="card action-card"><h3>Manage Jobs</h3><p class="muted">Create, edit, and remove job listings.</p></div></a><a href="{{ route('admin.candidates') }}"><div class="card action-card"><h3>View Candidates</h3><p class="muted">Review all registered candidates.</p></div></a><a href="{{ route('admin.applications') }}"><div class="card action-card"><h3>View Applications</h3><p class="muted">See all submitted job applications.</p></div></a></div>
@endsection
