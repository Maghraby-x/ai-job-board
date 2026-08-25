@extends('layouts.app')
@section('title','My Profile | JobMate AI')
@section('content')
<style>.profile-layout{display:grid;grid-template-columns:280px 1fr;gap:24px;align-items:start}.profile-summary{text-align:center}.avatar{width:96px;height:96px;border-radius:50%;object-fit:cover;background:#eef0f5;display:grid;place-items:center;margin:0 auto 14px;font-size:34px}.profile-summary h2{margin:0 0 4px}.profile-summary p{margin:0;color:#667085}.profile-summary .tag{margin-top:13px}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:0 16px}.full{grid-column:1/-1}.file-note{font-size:12px;color:#667085;margin-top:-8px;margin-bottom:15px}.current-file{display:inline-block;margin:-6px 0 16px;color:#5252c9;font-weight:700;text-decoration:none}@media(max-width:800px){.profile-layout{grid-template-columns:1fr}.form-grid{grid-template-columns:1fr}.full{grid-column:auto}}</style>
<div class="page-heading"><h1>My Profile</h1><p>Keep your profile complete to improve your job recommendations.</p></div>
<div class="profile-layout">
<aside class="card profile-summary">
@if($user->profile_image)<img class="avatar" src="{{ Storage::url($user->profile_image) }}" alt="Profile photo">@else<div class="avatar">👤</div>@endif
<h2>{{ $user->name }}</h2><p>{{ $user->job_title ?: 'Candidate' }}</p>@if($user->skills)<div style="margin-top:14px">@foreach($user->skillsArray() as $skill)<span class="tag">{{ $skill }}</span>@endforeach</div>@endif
</aside>
<section class="card"><h2 class="section-title">Profile Details</h2><p class="muted" style="margin-top:0;margin-bottom:22px">These details are used by the recommendation system.</p>
<form method="POST" action="{{ route('candidate.profile.update') }}" enctype="multipart/form-data">@csrf @method('PUT')
<div class="form-grid">
<div><label>Full Name</label><input type="text" name="name" value="{{ old('name',$user->name) }}" required></div>
<div><label>Age</label><input type="number" name="age" min="16" max="100" value="{{ old('age',$user->age) }}" placeholder="e.g. 22"></div>
<div><label>Job Title</label><input type="text" name="job_title" value="{{ old('job_title',$user->job_title) }}" placeholder="e.g. Backend Developer"></div>
<div><label>Phone Number</label><input type="text" name="phone_number" value="{{ old('phone_number',$user->phone_number) }}" placeholder="e.g. +20 10 1234 5678"></div>
<div class="full"><label>Profile Description</label><textarea name="profile_description" rows="4" placeholder="Tell employers about your experience and goals...">{{ old('profile_description',$user->profile_description) }}</textarea></div>
<div class="full"><label>Skills</label><input type="text" name="skills" value="{{ old('skills',$user->skills) }}" placeholder="PHP, Laravel, MySQL, JavaScript"><div class="file-note">Separate skills with commas.</div></div>
<div><label>Profile Image</label><input type="file" name="profile_image" accept="image/*"><div class="file-note">JPG or PNG, up to 2 MB.</div></div>
<div><label>Resume (CV)</label><input type="file" name="resume" accept=".pdf,.doc,.docx"><div class="file-note">PDF, DOC or DOCX, up to 5 MB.</div>@if($user->resume)<a class="current-file" href="{{ Storage::url($user->resume) }}" target="_blank">View current CV ↗</a>@endif</div>
</div><button class="btn" type="submit">Save Changes</button>
</form></section></div>
@endsection
