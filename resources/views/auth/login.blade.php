@extends('layouts.guest')

@section('title', 'Sign in · SEVEN CENTER')
@section('auth-page', 'login')

@section('content')
    <p class="kicker">Welcome back</p>
    <h2>Sign in to SEVEN CENTER</h2>
    <p class="lead">Use your center email. Enter your credentials below to access your dashboard.</p>

    <form method="POST" action="{{ route('login') }}" class="auth-form" novalidate>
        @csrf

        <div class="field @error('email') invalid @enderror">
            <label for="email">Email address</label>
            <div class="input-wrap">
                <i data-lucide="mail"></i>
                <input id="email" 
                       name="email" 
                       class="input with-ico" 
                       type="email" 
                       autocomplete="username" 
                       placeholder="name@sevencenter.edu.eg" 
                       value="{{ old('email') }}"
                       required 
                       autofocus>
            </div>
            @error('email')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field @error('password') invalid @enderror">
            <label for="password">Password</label>
            <div class="input-wrap">
                <i data-lucide="lock"></i>
                <input id="password" 
                       name="password" 
                       class="input with-ico" 
                       style="padding-right:46px" 
                       type="password" 
                       autocomplete="current-password" 
                       placeholder="Enter your password" 
                       required>
                <button type="button" class="toggle-pass" id="toggle-password" aria-label="Show password" aria-pressed="false">
                    <i data-lucide="eye"></i>
                </button>
            </div>
            @error('password')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="row-between">
            <label class="check-row" style="margin:0">
                <input type="checkbox" id="remember_me" name="remember"> 
                Remember me on this device
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">Forgot password?</a>
            @endif
        </div>

        <button type="submit" class="btn btn-primary btn-block" id="login-submit">
            Sign in <i data-lucide="arrow-right"></i>
        </button>
    </form>

    <p class="switch-line">New student? <a href="{{ route('register') }}">Create an account</a></p>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const pass = document.getElementById('password');
            const toggle = document.getElementById('toggle-password');
            
            if (toggle && pass) {
                toggle.addEventListener('click', () => {
                    const show = pass.type === 'password';
                    pass.type = show ? 'text' : 'password';
                    toggle.setAttribute('aria-pressed', String(show));
                    toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                    toggle.innerHTML = `<i data-lucide="${show ? 'eye-off' : 'eye'}"></i>`;
                    if (window.lucide) {
                        window.lucide.createIcons({ attrs: { 'stroke-width': 2 } });
                    }
                });
            }
        });
    </script>
@endsection
