<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','داشبورد') | {{ $clinicName ?? 'پتیار' }}</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<link rel="icon" href="data:,">
<style>:root{--brand: {{ $brandColor ?? '#0f766e' }};@foreach($brandVars ?? [] as $bk => $bv) {{ $bk }}: {{ $bv }}; @endforeach}</style>
@if(!empty($whiteLabel['favicon_path']))<link rel="icon" href="{{ asset($whiteLabel['favicon_path']) }}">@endif
</head>
<body>
<div class="layout">
  <aside class="sidebar" id="sidebar">
    <div class="brand-box">
      <div class="logo">@if(!empty($whiteLabel['logo_path']))<img src="{{ asset($whiteLabel['logo_path']) }}" alt="" style="height:30px;vertical-align:middle;border-radius:6px"> @else🐾 @endif{{ $clinicName ?? 'پتیار' }}</div>
      <div class="sub">سامانه مدیریت کلینیک دامپزشکی</div>
    </div>
    @php($user = auth()->user())
    @if($user && $user->hasRole('admin'))
      <a class="side-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">داشبورد</a>
      <a class="side-link {{ request()->is('admin/customers*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">مشتریان</a>
      <a class="side-link {{ request()->is('admin/pets*') ? 'active' : '' }}" href="{{ route('admin.pets.index') }}">حیوانات</a>
      <a class="side-link {{ request()->is('admin/doctors*') ? 'active' : '' }}" href="{{ route('admin.doctors.index') }}">پزشکان</a>
      <a class="side-link {{ request()->is('admin/pet-types*') ? 'active' : '' }}" href="{{ route('admin.pet-types.index') }}">انواع حیوان</a>
      <a class="side-link {{ request()->is('admin/appointments*') ? 'active' : '' }}" href="{{ route('admin.appointments.index') }}">نوبت‌ها</a>
      <a class="side-link {{ request()->is('admin/medical*') ? 'active' : '' }}" href="{{ route('admin.medical.index') }}">پرونده‌های پزشکی</a>
      <a class="side-link {{ request()->is('admin/settings*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">تنظیمات</a>
      <a class="side-link {{ request()->is('admin/roles*') ? 'active' : '' }}" href="{{ route('admin.roles.index') }}">نقش‌ها و مجوزها</a>
    @elseif($user && $user->hasRole('doctor'))
      <a class="side-link {{ request()->is('doctor/dashboard') ? 'active' : '' }}" href="{{ route('doctor.dashboard') }}">داشبورد من</a>
      <a class="side-link {{ request()->is('doctor/calendar') ? 'active' : '' }}" href="{{ route('doctor.calendar') }}">تقویم امروز</a>
      <a class="side-link {{ request()->is('doctor/appointments*') ? 'active' : '' }}" href="{{ route('doctor.appointments.index') }}">نوبت‌های من</a>
      <a class="side-link {{ request()->is('doctor/customers*') ? 'active' : '' }}" href="{{ route('doctor.customers.index') }}">مشتریان من</a>
      <a class="side-link {{ request()->is('doctor/medical*') ? 'active' : '' }}" href="{{ route('doctor.medical.index') }}">پرونده‌های پزشکی</a>
      <a class="side-link" href="{{ route('doctor.medical.create') }}">ثبت ویزیت جدید</a>
      <a class="side-link {{ request()->is('doctor/profile*') ? 'active' : '' }}" href="{{ route('doctor.profile.edit') }}">پروفایل من</a>
    @elseif($user && $user->hasRole('customer'))
      <a class="side-link {{ request()->is('customer/dashboard') ? 'active' : '' }}" href="{{ route('customer.dashboard') }}">داشبورد من</a>
      <a class="side-link {{ request()->is('customer/pets*') ? 'active' : '' }}" href="{{ route('customer.pets.index') }}">حیوانات من</a>
      <a class="side-link" href="{{ route('customer.appointments.create') }}">رزرو نوبت</a>
      <a class="side-link {{ request()->is('customer/appointments*') ? 'active' : '' }}" href="{{ route('customer.appointments.index') }}">نوبت‌های من</a>
      <a class="side-link {{ request()->is('customer/history') ? 'active' : '' }}" href="{{ route('customer.history') }}">تاریخچه و پرونده پزشکی</a>
      <a class="side-link {{ request()->is('customer/profile*') ? 'active' : '' }}" href="{{ route('customer.profile.edit') }}">پروفایل من</a>
    @endif
    <div class="side-user">
      <div>{{ $user?->full_name }}</div>
      <div class="sub">{{ $user?->roles->first()?->name_fa ?? '' }} · {{ \App\Support\Fa::digits($user?->mobile ?? '') }}</div>
      <a class="side-link" href="{{ route('notifications.index') }}">اعلان‌ها @if($user && method_exists($user, 'unreadNotificationsCount') && $user->unreadNotificationsCount() > 0)<span class="notif-dot">{{ \App\Support\Fa::digits($user->unreadNotificationsCount()) }}</span>@endif</a>
      <a class="side-link" href="{{ route('password.change') }}">تغییر رمز عبور</a>
      <form method="POST" action="{{ route('logout') }}" class="logout-form">@csrf
        <button class="btn secondary small" type="submit">خروج از حساب</button>
      </form>
    </div>
  </aside>
  <main class="main">
    <button class="btn secondary small menu-btn" id="menuBtn" type="button">☰ منو</button>
    @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
    @if(session('warning'))<div class="alert warning">{{ session('warning') }}</div>@endif
    @if($errors->any() && session('show_errors_box', true))
      <div class="alert error"><ul style="margin:0;padding-inline-start:18px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
  </main>
</div>
</body>
</html>
