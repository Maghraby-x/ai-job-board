@extends('layouts.app')
@section('title','Create Account | JobMate AI')
@section('content')
<style>.auth-wrap{min-height:calc(100vh - 190px);display:grid;place-items:center}.auth-card{width:100%;max-width:470px}.auth-card h1{margin:0 0 6px;font-size:29px}.auth-card>p{margin:0 0 25px;color:#667085}.auth-card .btn{width:100%;padding:12px}.auth-footer{text-align:center;margin-top:20px;color:#667085}.auth-footer a{color:#5252c9;font-weight:700;text-decoration:none}</style>
<div class="auth-wrap"><div class="card auth-card"><h1>Create your account</h1><p>Build your profile and discover better job matches.</p>
<form method="POST" action="{{ route('register') }}">@csrf
<label>Full Name</label><input type="text" name="name" value="{{ old('name') }}" placeholder="Your full name" required>
<label>Email Address</label><input type="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required>
<label>Password</label><input type="password" name="password" placeholder="At least 6 characters" required>
<label>Confirm Password</label><input type="password" name="password_confirmation" placeholder="Repeat your password" required>
<button class="btn" type="submit">Create Account</button></form>
<div class="auth-footer">Already have an account? <a href="{{ route('login') }}">Sign in</a></div></div></div>
@endsection
