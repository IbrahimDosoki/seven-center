@extends('layouts.guest')

@section('title', 'Forgot Password · SEVEN CENTER')
@section('auth-page', 'forgot')

@section('content')
    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm" style="margin-bottom:24px">
        <i data-lucide="arrow-left"></i>Back to sign in
    </a>
    <p class="kicker">Account recovery</p>
    <h2>Forgot your password?</h2>
    <p class="lead">
        Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
    </p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf

        <div class="field @error('email') invalid @enderror">
            <label for="email">Email address</label>
            <div class="input-wrap">
                <i data-lucide="mail"></i>
                <input id="email" 
                       name="email" 
                       class="input with-ico" 
                       type="email" 
                       placeholder="name@example.com" 
                       autocomplete="email" 
                       value="{{ old('email') }}" 
                       required 
                       autofocus>
            </div>
            @error('email')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block" id="fp-submit">
            Email Password Reset Link <i data-lucide="send"></i>
        </button>
    </form>
@endsection
