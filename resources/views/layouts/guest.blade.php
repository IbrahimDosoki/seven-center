<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'SEVEN CENTER')</title>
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
<body class="fc-body auth-body" data-auth="@yield('auth-page', '')">
  <div class="auth-shell">
    <section class="auth-art" aria-label="About SEVEN CENTER">
      <a class="brand" href="{{ url('/') }}" style="display:flex;align-items:center;gap:12px;color:#fff">
        <span class="brand-mark">7</span>
        <span class="brand-text"><b>SEVEN CENTER</b><span>Premium Educational Center</span></span>
      </a>
      <div>
        <p class="kicker" style="color:#FBBF24;margin:0 0 14px">Damietta · Mīt Abū Ghālib</p>
        <h1>Run your whole center from <em>one calm workspace.</em></h1>
        <p style="margin-top:18px">Students, teachers, timetables, attendance, exams and payments, connected in one platform built for focused teaching.</p>
        <div class="auth-points">
          <div><span class="ap-ico"><i data-lucide="clipboard-check"></i></span>Attendance in under a minute per group</div>
          <div><span class="ap-ico"><i data-lucide="calendar-days"></i></span>Conflict-aware weekly timetable</div>
          <div><span class="ap-ico"><i data-lucide="wallet"></i></span>Subscriptions, balances and receipts</div>
        </div>
      </div>
      <div class="auth-foot">© 2026 SEVEN CENTER · Sat–Thu, closed Fridays</div>
    </section>
    <section class="auth-panel">
      <div class="auth-card">
        @yield('content')
      </div>
    </section>
  </div>
  <script src="{{ asset('assets/js/storage.js') }}"></script>
  <script src="{{ asset('assets/js/components.js') }}"></script>
  <script src="{{ asset('assets/js/auth.js') }}"></script>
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
