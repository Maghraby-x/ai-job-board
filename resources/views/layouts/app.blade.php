<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JobMate AI')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root{--primary:#5b5bd6;--primary-dark:#4646b8;--primary-soft:#eeeeff;--navy:#111827;--navy-2:#1f2937;--bg:#f7f8fc;--surface:#fff;--text:#111827;--muted:#667085;--border:#e6e8f0;--success:#15803d;--success-bg:#ecfdf3;--danger:#b42318;--danger-bg:#fef3f2;--shadow:0 12px 32px rgba(17,24,39,.07)}
        *{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;font-family:Inter,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;background:var(--bg);color:var(--text);line-height:1.55}
        a{color:inherit}.navbar{height:72px;background:rgba(17,24,39,.98);display:flex;align-items:center;justify-content:space-between;padding:0 5%;position:sticky;top:0;z-index:1000;box-shadow:0 1px 0 rgba(255,255,255,.06)}
        .brand{display:flex;align-items:center;gap:10px;color:white;text-decoration:none;font-size:20px;font-weight:800;letter-spacing:-.4px}.brand-mark{width:38px;height:38px;border-radius:11px;display:grid;place-items:center;background:linear-gradient(135deg,#6d5dfc,#7c3aed);font-size:19px}
        .nav-links{display:flex;align-items:center;gap:6px}.nav-link{color:#cbd5e1;text-decoration:none;padding:9px 12px;border-radius:9px;font-size:14px;font-weight:600;transition:.2s}.nav-link:hover{color:#fff;background:rgba(255,255,255,.08)}
        .container{width:min(1180px,92%);margin:0 auto;padding:38px 0 72px}.card{background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:24px;box-shadow:var(--shadow)}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;border:none;border-radius:10px;padding:10px 17px;font-size:14px;font-weight:700;text-decoration:none;cursor:pointer;transition:.2s;background:var(--primary);color:#fff}.btn:hover{background:var(--primary-dark);transform:translateY(-1px)}.btn.secondary{background:#eef0f5;color:#344054}.btn.secondary:hover{background:#e4e7ec}.btn.danger{background:#d92d20}.btn.outline{background:#fff;color:var(--primary);border:1px solid #c7c9f7}.btn.outline:hover{background:var(--primary-soft)}
        .logout-form{display:inline;margin:0}.logout-btn{border:1px solid rgba(255,255,255,.14);background:rgba(255,255,255,.08);color:#fff;padding:9px 14px;border-radius:9px;font-weight:700;cursor:pointer}.logout-btn:hover{background:rgba(255,255,255,.15)}
        label{display:block;font-size:13px;font-weight:700;color:#344054;margin-bottom:6px}input,textarea,select{width:100%;padding:11px 12px;border:1px solid #d0d5dd;border-radius:10px;background:#fff;font:inherit;font-size:14px;outline:none;margin-bottom:15px;transition:.2s}input:focus,textarea:focus,select:focus{border-color:#8b8be8;box-shadow:0 0 0 4px rgba(91,91,214,.1)}
        .alert-success,.alert-error{padding:12px 14px;border-radius:11px;margin-bottom:20px;font-size:14px;font-weight:600}.alert-success{background:var(--success-bg);color:var(--success);border:1px solid #abefc6}.alert-error{background:var(--danger-bg);color:var(--danger);border:1px solid #fecdca}
        .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:18px}.tag{display:inline-flex;background:var(--primary-soft);color:#4f46b5;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:700;margin:2px}
        table{width:100%;border-collapse:collapse;background:white}th,td{padding:13px 15px;border-bottom:1px solid var(--border);text-align:left;font-size:14px}th{color:#667085;background:#fafbfc;font-weight:700}
        .page-heading{margin-bottom:26px}.page-heading h1{margin:0;font-size:31px;letter-spacing:-.8px}.page-heading p{margin:7px 0 0;color:var(--muted)}
        .section-title{font-size:22px;margin:0 0 6px}.muted{color:var(--muted)}
        @media(max-width:820px){.navbar{height:auto;padding:14px 4%;align-items:flex-start;gap:12px;flex-direction:column}.nav-links{width:100%;flex-wrap:wrap}.container{width:94%;padding-top:26px}}
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar">
    <a href="{{ route('jobs.index') }}" class="brand"><span class="brand-mark">💼</span>JobMate AI</a>
    <div class="nav-links">
        <a href="{{ route('jobs.index') }}" class="nav-link">Jobs</a>
        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
                <a href="{{ route('admin.jobs.index') }}" class="nav-link">Manage Jobs</a>
                <a href="{{ route('admin.candidates') }}" class="nav-link">Candidates</a>
                <a href="{{ route('admin.applications') }}" class="nav-link">Applications</a>
            @else
                <a href="{{ route('candidate.dashboard') }}" class="nav-link">Dashboard</a>
                <a href="{{ route('candidate.profile.edit') }}" class="nav-link">My Profile</a>
                <a href="{{ route('candidate.applications') }}" class="nav-link">My Applications</a>
            @endif
            <form action="{{ route('logout') }}" method="POST" class="logout-form">@csrf<button class="logout-btn" type="submit">Sign Out</button></form>
        @else
            <a href="{{ route('login') }}" class="nav-link">Sign In</a>
            <a href="{{ route('register') }}" class="btn">Create Account</a>
        @endauth
    </div>
</nav>
<main class="container">
    @if(session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert-error">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="alert-error"><ul style="margin:0;padding-left:18px">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
@auth @include('chatbot.widget') @endauth
@stack('scripts')
</body>
</html>
