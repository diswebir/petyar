<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'ورود') | {{ $clinicName ?? 'پتیار' }}</title>
<link rel="stylesheet" href="{{ asset('assets/app.css') }}">
<link rel="icon" href="data:,">
</head>
<body>
<div class="guest-wrap">
  <div class="guest-card">
    <div style="font-size:28px;font-weight:800;color:var(--brand)">🐾 {{ $clinicName ?? 'پتیار' }}</div>
    @yield('content')
  </div>
</div>
</body>
</html>
