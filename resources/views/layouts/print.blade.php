<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','چاپ') | {{ $clinicName ?? 'پتیار' }}</title>
@vite(['resources/css/app.css'])
<style>:root{--brand: {{ $brandColor ?? '#0f766e' }};} @media print{.no-print{display:none!important}}</style>
</head>
<body>
<main style="max-width:860px;margin:24px auto;padding:0 16px">
<div class="no-print actions" style="margin-bottom:16px"><button class="btn" onclick="window.print()" type="button">چاپ</button><a class="btn secondary" href="javascript:history.back()">بازگشت</a></div>
@yield('content')
</main>
</body>
</html>
