<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — EduAdmin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --accent: #06b6d4;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #0f172a;
        }

        .login-left {
            flex: 1;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #0e7490 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(79,70,229,.3) 0%, transparent 70%);
            top: -100px; left: -100px;
        }

        .login-left::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(6,182,212,.2) 0%, transparent 70%);
            bottom: -50px; right: -50px;
        }

        .left-content { position: relative; z-index: 1; text-align: center; max-width: 380px; }

        .brand-icon {
            width: 72px; height: 72px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; color: #fff; font-weight: 900;
            margin: 0 auto 1.5rem;
            box-shadow: 0 16px 40px rgba(79,70,229,.4);
        }

        .brand-title {
            font-size: 2.2rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.5px;
            margin-bottom: .5rem;
        }

        .brand-sub {
            color: rgba(255,255,255,.5);
            font-size: .95rem;
            line-height: 1.6;
            margin-bottom: 2.5rem;
        }

        .feature-list { list-style: none; text-align: left; }
        .feature-list li {
            display: flex; align-items: center; gap: .75rem;
            color: rgba(255,255,255,.7);
            font-size: .875rem;
            margin-bottom: .75rem;
        }
        .feature-list li i {
            width: 28px; height: 28px;
            background: rgba(255,255,255,.1);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: .8rem; color: var(--accent);
            flex-shrink: 0;
        }

        .grid-pattern {
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .login-right {
            width: 480px;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem;
        }

        .login-header { margin-bottom: 2rem; }
        .login-title { font-size: 1.75rem; font-weight: 800; color: #0f172a; letter-spacing: -.5px; }
        .login-sub { color: #64748b; font-size: .875rem; margin-top: .3rem; }

        .form-group { margin-bottom: 1.25rem; }

        .form-label {
            font-size: .8rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: .4rem;
            display: block;
        }

        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: .9rem; top: 50%;
            transform: translateY(-50%);
            color: #94a3b8; font-size: .95rem;
        }

        .form-control {
            width: 100%;
            padding: .75rem 1rem .75rem 2.5rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-size: .875rem;
            font-family: inherit;
            transition: all .2s;
            outline: none;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,.12);
        }

        .form-control.is-invalid { border-color: #ef4444; }

        .invalid-feedback {
            font-size: .75rem;
            color: #ef4444;
            margin-top: .3rem;
            display: flex; align-items: center; gap: .3rem;
        }

        .remember-row {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .remember-label { display: flex; align-items: center; gap: .5rem; font-size: .85rem; color: #64748b; cursor: pointer; }
        .remember-label input[type=checkbox] { accent-color: var(--primary); width: 15px; height: 15px; }

        .btn-login {
            width: 100%;
            padding: .85rem;
            background: linear-gradient(135deg, var(--primary), #6366f1);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-size: .95rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: all .2s;
            letter-spacing: -.2px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(79,70,229,.4);
        }

        .demo-hint {
            margin-top: 1.5rem;
            background: #f8fafc;
            border-radius: 12px;
            padding: 1rem;
            font-size: .8rem;
        }

        .demo-hint-title { font-weight: 700; color: #0f172a; margin-bottom: .4rem; }
        .demo-hint-row { display: flex; justify-content: space-between; color: #64748b; margin-bottom: .2rem; }
        .demo-hint-val { font-family: 'Space Mono', monospace; color: var(--primary); font-size: .78rem; }

        @media (max-width: 768px) {
            .login-left { display: none; }
            .login-right { width: 100%; min-height: 100vh; }
        }
    </style>
</head>
<body>

<div class="login-left">
    <div class="grid-pattern"></div>
    <div class="left-content">
        <div class="brand-icon">E</div>
        <div class="brand-title">EduAdmin</div>
        <div class="brand-sub">A modern student management system to streamline academic administration.</div>
        <ul class="feature-list">
            <li><i class="bi bi-people-fill"></i> Complete student CRUD management</li>
            <li><i class="bi bi-search"></i> Advanced search & filtering</li>
            <li><i class="bi bi-file-earmark-pdf-fill"></i> Export reports to PDF</li>
            <li><i class="bi bi-graph-up-arrow"></i> Real-time dashboard analytics</li>
            <li><i class="bi bi-shield-check-fill"></i> Secure authentication system</li>
        </ul>
    </div>
</div>

<div class="login-right">
    <div class="login-header">
        <div class="login-title">Welcome back 👋</div>
        <div class="login-sub">Sign in to access your admin dashboard</div>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label class="form-label" for="email">Email Address</label>
            <div class="input-wrap">
                <i class="bi bi-envelope-fill input-icon"></i>
                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', 'admin@school.com') }}" required autocomplete="email">
            </div>
            @error('email')
                <div class="invalid-feedback"><i class="bi bi-exclamation-circle-fill"></i>{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <div class="input-wrap">
                <i class="bi bi-lock-fill input-icon"></i>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror"
                       value="password" required autocomplete="current-password">
            </div>
            @error('password')
                <div class="invalid-feedback"><i class="bi bi-exclamation-circle-fill"></i>{{ $message }}</div>
            @enderror
        </div>

        <div class="remember-row">
            <label class="remember-label">
                <input type="checkbox" name="remember" checked>
                Remember me
            </label>
        </div>

        <button type="submit" class="btn-login">
            <i class="bi bi-arrow-right-circle-fill me-2"></i>Sign In
        </button>

        <div class="demo-hint">
            <div class="demo-hint-title">🔑 Demo Credentials</div>
            <div class="demo-hint-row">
                <span>Email:</span>
                <span class="demo-hint-val">admin@school.com</span>
            </div>
            <div class="demo-hint-row">
                <span>Password:</span>
                <span class="demo-hint-val">password</span>
            </div>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>