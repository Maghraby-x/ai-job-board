@extends('layouts.app')
@section('title','Edit Job | JobMate AI')
@section('content')
<div class="page-heading"><h1>Edit Job</h1><p>Update the job listing details.</p></div><div class="card" style="max-width:720px"><form method="POST" action="{{ route('admin.jobs.update',$job) }}">@csrf @method('PUT') @include('admin.jobs._form')<button class="btn" type="submit">Save Changes</button></form></div>
@endsection
