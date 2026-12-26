@extends('layouts.guest')

@section('title', 'Verify Email · SEVEN CENTER')
@section('auth-page', 'verify')

@section('content')
    <p class="kicker">Account verification</p>
    <h2>Verify your email address</h2>
    <p class="lead">
        Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="success-state" style="display:block;margin-bottom:20px;padding:16px;">
            <div class="success-ico" style="width:40px;height:40px;margin-bottom:12px;">
                <i data-lucide="check" style="width:20px;height:20px;"></i>
            </div>
            <p style="font-size:13.5px;color:var(--success);font-weight:600;">
                A new verification link has been sent to the email address you provided during registration.
            </p>
        </div>
    @endif

    <div class="btn-group" style="flex-direction:column;gap:10px;margin-top:12px;">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary btn-block">
                Resend Verification Email <i data-lucide="mail"></i>
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline btn-block">
                Log Out
            </button>
        </form>
    </div>
@endsection
