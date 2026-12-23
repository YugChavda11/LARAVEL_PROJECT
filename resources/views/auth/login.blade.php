<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — YR Network Control Center Pvt.Ltd</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<div class="auth-page">
    <div class="auth-card">

        {{-- Logo --}}
        <div class="auth-logo">
            <div class="logo-mark">
                <svg width="64" height="64" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="22" cy="22" r="22" fill="#1a2d4f"/>
                    <text x="5" y="30" font-family="Inter,Arial,sans-serif" font-weight="800"
                          font-size="18" fill="#14b8a6">YR</text>
                    <circle cx="33" cy="10" r="3" fill="#0d9488"/>
                    <circle cx="38" cy="18" r="2" fill="#2dd4bf"/>
                    <circle cx="35" cy="26" r="2.5" fill="#0d9488"/>
                    <line x1="33" y1="10" x2="38" y2="18" stroke="#0d9488" stroke-width="1.2" opacity=".7"/>
                    <line x1="38" y1="18" x2="35" y2="26" stroke="#0d9488" stroke-width="1.2" opacity=".7"/>
                    <line x1="33" y1="10" x2="35" y2="26" stroke="#2dd4bf" stroke-width="1" opacity=".4"/>
                </svg>
            </div>
            <h1>YR Network Control Center<br>Pvt.Ltd</h1>
            <p>Professional Network Device Management System</p>
        </div>

        <h2 class="auth-title">Administrator Sign In</h2>

        {{-- Errors --}}
        @if($errors->any())
            <div class="alert alert-danger" style="margin-bottom:20px;">
                <span class="alert-icon">❌</span>
                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger" style="margin-bottom:20px;">
                <span class="alert-icon">❌</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group" style="margin-bottom:16px;">
                <label class="form-label" for="email">Email Address</label>
                <input type="email"
                       id="email"
                       name="email"
                       class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                       value="{{ old('email') }}"
                       placeholder="admin@yr.net"
                       required
                       autocomplete="email"
                       autofocus>
            </div>

            <div class="form-group" style="margin-bottom:24px;">
                <label class="form-label" for="password">Password</label>
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                       placeholder="••••••••"
                       required
                       autocomplete="current-password">
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
                <label style="display:flex;align-items:center;gap:8px;font-size:.85rem;cursor:pointer;">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>Remember me</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary w-100" style="justify-content:center;padding:11px;">
                🔐 Sign In
            </button>
        </form>

        <div class="auth-footer-text">
            © 2026 YR Network Control Center Pvt.Ltd. All rights reserved.
        </div>

    </div>
</div>

</body>
</html>
