<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'ورود') | {{ $clinicName ?? 'پتیار' }}</title>
@vite(['resources/css/app.css'])
<style>:root{--brand: {{ $brandColor ?? '#0f766e' }};@foreach($brandVars ?? [] as $bk => $bv) {{ $bk }}: {{ $bv }}; @endforeach}</style>
@if(!empty($whiteLabel['favicon_path']))<link rel="icon" href="{{ asset($whiteLabel['favicon_path']) }}">@else<link rel="icon" href="data:,">@endif
</head>
<body>
<div class="guest-wrap" @if(!empty($whiteLabel['login_background_path'])) style="background-image:url('{{ asset($whiteLabel['login_background_path']) }}');background-size:cover;background-position:center" @endif>
  <div class="guest-card">
    <div style="font-size:28px;font-weight:800;color:var(--brand)">@if(!empty($whiteLabel['logo_path']))<img src="{{ asset($whiteLabel['logo_path']) }}" alt="" style="height:44px;vertical-align:middle;border-radius:8px"> @else🐾 @endif{{ $clinicName ?? 'پتیار' }}</div>
    @yield('content')
  </div>
</div>
</body>
</html>
