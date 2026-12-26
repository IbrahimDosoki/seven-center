@extends('layouts.guest')

@section('title', 'Confirm Password · SEVEN CENTER')
@section('auth-page', 'confirm')

@section('content')
    <p class="kicker">Security check</p>
    <h2>Confirm your password</h2>
    <p class="lead">This is a secure area of the application. Please confirm your password before continuing.</p>

    <form method="POST" action="{{ route('password.confirm') }}" novalidate>
        @csrf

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
                       required 
                       autofocus>
                <button type="button" class="toggle-pass" id="toggle-password" aria-label="Show password" aria-pressed="false">
                    <i data-lucide="eye"></i>
                </button>
            </div>
            @error('password')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            Confirm <i data-lucide="arrow-right"></i>
        </button>
    </form>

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
