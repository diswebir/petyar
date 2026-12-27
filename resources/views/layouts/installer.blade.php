<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','نصب سامانه') | {{ $clinicName ?? 'پتیار' }}</title>
@vite(['resources/css/app.css'])
<style>:root{--brand: {{ $brandColor ?? '#0f766e' }};}</style>
</head>
<body>
<div class="guest-wrap"><div class="guest-card" style="width:min(640px,100%)">
<div style="font-size:24px;font-weight:800;color:var(--brand)">🐾 نصب {{ $clinicName ?? 'پتیار' }}</div>
@yield('content')
</div></div>
</body>
</html>
