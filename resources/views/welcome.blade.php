<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SEVEN CENTER · Tutoring Center Management System</title>
  <meta name="description" content="SEVEN CENTER — premium educational center management platform.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="{{ asset('assets/js/tailwind-config.js') }}"></script>
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/animations.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/pages.css') }}">
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="fc-body auth-body" data-auth="landing">
  <main class="landing max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
    <header class="landing-top w-full">
      <a class="brand" href="{{ url('/') }}" style="display:flex;align-items:center;gap:12px">
        <span class="brand-mark">7</span>
        <span class="brand-text"><b>SEVEN CENTER</b><span>Premium Educational Center</span></span>
      </a>

      <div class="btn-group">
        @auth
          <a class="btn btn-primary" href="{{ url('/dashboard') }}">Dashboard</a>
        @else
          <a class="btn btn-ghost" href="{{ route('login') }}">Sign in</a>
          @if (Route::has('register'))
            <a class="btn btn-primary" href="{{ route('register') }}">Create account</a>
          @endif
        @endauth
      </div>
    </header>

    <section class="landing-hero">
      <p class="kicker">Mīt Abū Ghālib · Damietta</p>
      <h1>The operating system for a <em>modern</em> tutoring center.</h1>
      <p>Students, teachers, assistants and administrators each get a focused workspace. Attendance takes minutes, timetables flag conflicts, and every payment stays traceable.</p>

      <div class="btn-group">
        @auth
          <a class="btn btn-primary btn-lg" href="{{ url('/dashboard') }}">Open the platform <i data-lucide="arrow-right"></i></a>
        @else
          <a class="btn btn-primary btn-lg" href="{{ route('login') }}">Open the platform <i data-lucide="arrow-right"></i></a>
          @if (Route::has('register'))
            <a class="btn btn-outline btn-lg" href="{{ route('register') }}">I’m a new student</a>
          @endif
        @endauth
      </div>
    </section>

    <section class="landing-roles" aria-label="Roles">
      <article>
        <i data-lucide="shield-check"></i>
        <h3>Administrator</h3>
        <p>Students, staff, finance, timetables and reports across the whole center.</p>
      </article>
      <article>
        <i data-lucide="graduation-cap"></i>
        <h3>Teacher</h3>
        <p>Your groups, class notes, exam grades and student performance.</p>
      </article>
      <article>
        <i data-lucide="clipboard-check"></i>
        <h3>Assistant</h3>
        <p>Fast tablet-friendly attendance for today’s sessions.</p>
      </article>
      <article>
        <i data-lucide="book-open"></i>
        <h3>Student</h3>
        <p>Your timetable, results, attendance and announcements in one place.</p>
      </article>
    </section>

    <div class="landing-foot flex items-center justify-center gap-4 text-sm">
      @auth
        Signed in as {{ Auth::user()->name }}. <a href="{{ url('/dashboard') }}" class="link-btn">Go to your dashboard</a>
      @else
        <span>Already signed in?</span>
        <a href="{{ route('login') }}" class="link-btn">Log in to your account</a>
        @if (Route::has('register'))
          <span class="text-muted">or</span>
          <a href="{{ route('register') }}" class="link-btn">New here? Create an account</a>
        @endif
      @endauth
    </div>
  </main>

  <script src="{{ asset('assets/js/storage.js') }}"></script>
  <script src="{{ asset('assets/js/components.js') }}"></script>
  <script src="{{ asset('assets/js/app.js') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      if (window.lucide && window.lucide.createIcons) {
        window.lucide.createIcons({ attrs: { 'stroke-width': 2 } });
      }
    });
  </script>
</body>
</html>
