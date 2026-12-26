@extends('layouts.guest')

@section('title', 'Create account · SEVEN CENTER')
@section('auth-page', 'signup')

@section('content')
    <p class="kicker">Join SEVEN CENTER</p>
    <h2>Create your student account</h2>
    <p class="lead">Staff accounts (teachers and assistants) are created by the center administrator.</p>

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf

        <div class="form-grid">
            <div class="field span-2 @error('name') invalid @enderror">
                <label for="name">Full name <span class="req">*</span></label>
                <input id="name"
                       name="name"
                       class="input"
                       autocomplete="name"
                       placeholder="e.g. Nour Ahmed Hassan"
                       value="{{ old('name') }}"
                       required autofocus>
                @error('name')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field @error('email') invalid @enderror">
                <label for="email">Email <span class="req">*</span></label>
                <input id="email"
                       name="email"
                       class="input"
                       type="email"
                       autocomplete="email"
                       placeholder="you@example.com"
                       value="{{ old('email') }}"
                       required>
                @error('email')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field span-2 @error('password') invalid @enderror">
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

            <div class="field span-2 @error('password_confirmation') invalid @enderror">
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
        </div>

        <button type="submit" class="btn btn-primary btn-block" id="signup-submit">
            Create account <i data-lucide="arrow-right"></i>
        </button>
    </form>

    <p class="switch-line">Already registered? <a href="{{ route('login') }}">Sign in</a></p>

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