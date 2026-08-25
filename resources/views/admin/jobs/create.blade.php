@extends('layouts.app')
@section('title','Create Job | JobMate AI')
@section('content')
<div class="page-heading"><h1>Create Job</h1><p>Add a new opportunity to the platform.</p></div><div class="card" style="max-width:720px"><form method="POST" action="{{ route('admin.jobs.store') }}">@csrf @include('admin.jobs._form')<button class="btn" type="submit">Create Job</button></form></div>
@endsection
