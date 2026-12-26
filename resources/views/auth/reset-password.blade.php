@extends('layouts.guest')

@section('title', 'Reset Password · SEVEN CENTER')
@section('auth-page', 'reset')

@section('content')
    <p class="kicker">Account recovery</p>
    <h2>Reset your password</h2>
    <p class="lead">Choose a new secure password for your account.</p>

    <form method="POST" action="{{ route('password.store') }}" novalidate>
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="field @error('email') invalid @enderror">
            <label for="email">Email address</label>
            <div class="input-wrap">
                <i data-lucide="mail"></i>
                <input id="email" 
                       name="email" 
                       class="input with-ico" 
                       type="email" 
                       placeholder="name@example.com"
                       autocomplete="username"
                       value="{{ old('email', $request->email) }}"
                       required 
                       autofocus>
            </div>
            @error('email')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field @error('password') invalid @enderror">
            <label for="password">Password <span class="req">*</span></label>
            <div class="input-wrap">
                <input id="password" 
                       name="password" 
                       class="input"
                       style="padding-right:46px"
                       type="password" 
                       autocomplete="new-password"
                       placeholder="8+ characters"
                       required>
                <button type="button" class="toggle-pass" data-toggle-for="password" aria-label="Show password" aria-pressed="false">
                    <i data-lucide="eye"></i>
                </button>
            </div>
            @error('password')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field @error('password_confirmation') invalid @enderror">
            <label for="password_confirmation">Confirm password <span class="req">*</span></label>
            <div class="input-wrap">
                <input id="password_confirmation" 
                       name="password_confirmation" 
                       class="input"
                       style="padding-right:46px"
                       type="password" 
                       autocomplete="new-password"
                       placeholder="Repeat password"
                       required>
                <button type="button" class="toggle-pass" data-toggle-for="password_confirmation" aria-label="Show password" aria-pressed="false">
                    <i data-lucide="eye"></i>
                </button>
            </div>
            @error('password_confirmation')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            Reset Password <i data-lucide="arrow-right"></i>
        </button>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.toggle-pass').forEach(btn => {
                const targetId = btn.getAttribute('data-toggle-for');
                const pass = document.getElementById(targetId);
                if (!pass) return;
                btn.addEventListener('click', () => {
                    const show = pass.type === 'password';
                    pass.type = show ? 'text' : 'password';
                    btn.setAttribute('aria-pressed', String(show));
                    btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                    btn.innerHTML = `<i data-lucide="${show ? 'eye-off' : 'eye'}"></i>`;
                    if (window.lucide) {
                        window.lucide.createIcons({ attrs: { 'stroke-width': 2 } });
                    }
                });
            });
        });
    </script>
@endsection
