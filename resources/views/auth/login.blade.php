@extends('layouts.app')
@section('title','Sign In | JobMate AI')
@section('content')
<style>.auth-wrap{min-height:calc(100vh - 190px);display:grid;place-items:center}.auth-card{width:100%;max-width:440px}.auth-card h1{margin:0 0 6px;font-size:29px}.auth-card>p{margin:0 0 25px;color:#667085}.remember{display:flex;align-items:center;gap:8px;margin:2px 0 18px}.remember input{width:auto;margin:0}.auth-card .btn{width:100%;padding:12px}.auth-footer{text-align:center;margin-top:20px;color:#667085}.auth-footer a{color:#5252c9;font-weight:700;text-decoration:none}</style>
<div class="auth-wrap"><div class="card auth-card"><h1>Welcome back</h1><p>Sign in to continue to JobMate AI.</p>
<form method="POST" action="{{ route('login') }}">@csrf
<label>Email Address</label><input type="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required autofocus>
<label>Password</label><input type="password" name="password" placeholder="Enter your password" required>
<div class="remember"><input type="checkbox" name="remember" id="remember"><label for="remember" style="margin:0">Remember me</label></div>
<button class="btn" type="submit">Sign In</button></form>
<div class="auth-footer">New to JobMate AI? <a href="{{ route('register') }}">Create an account</a></div></div></div>
@endsection
