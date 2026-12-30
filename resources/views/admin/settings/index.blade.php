@extends('layouts.app')
@section('title','تنظیمات')
@section('content')
<div class="page-head"><div><h1>تنظیمات و هویت بصری کلینیک</h1><div class="hint">بدون تغییر کد، نام و برند کلینیک را تغییر دهید.</div></div></div>
<div class="card"><form method="POST" action="{{ route('admin.settings.update') }}">@csrf @method('PUT')
<div class="field"><label>نام کلینیک</label><input name="clinic_name" value="{{ old('clinic_name', $values['clinic_name'] ?? '') }}" required></div>
<div class="grid grid-2">
<div class="field"><label>تلفن کلینیک</label><input name="clinic_phone" dir="ltr" style="text-align:left" value="{{ old('clinic_phone', $values['clinic_phone'] ?? '') }}"></div>
<div class="field"><label>رنگ برند (کد HEX)</label><input name="brand_color" dir="ltr" style="text-align:left" value="{{ old('brand_color', $values['brand_color'] ?? '#0f766e') }}" required></div>
</div>
<div class="field"><label>نشانی کلینیک</label><textarea name="clinic_address" rows="2">{{ old('clinic_address', $values['clinic_address'] ?? '') }}</textarea></div>
<div class="field"><label>مدت پیش‌فرض هر نوبت</label><select name="appointment_duration_minutes">@foreach([10,15,20,30,45,60] as $m)<option value="{{ $m }}" {{ (string)old('appointment_duration_minutes', $values['appointment_duration_minutes'] ?? '30')===(string)$m?'selected':'' }}>{{ \App\Support\Fa::digits($m) }} دقیقه</option>@endforeach</select></div>
<div class="field"><label>پیام راهنمای رزرو مشتری</label><textarea name="booking_notice" rows="2">{{ old('booking_notice', $values['booking_notice'] ?? '') }}</textarea></div>
<div class="field"><label>لیست سفید IP پنل مدیریت</label>
<select name="admin_ip_whitelist_enabled"><option value="0" {{ (string)old('admin_ip_whitelist_enabled', $values['admin_ip_whitelist_enabled'] ?? '0')==='0'?'selected':'' }}>غیرفعال (پیش‌فرض)</option><option value="1" {{ (string)old('admin_ip_whitelist_enabled', $values['admin_ip_whitelist_enabled'] ?? '0')==='1'?'selected':'' }}>فعال — فقط IPهای زیر وارد پنل مدیریت شوند</option></select>
<textarea name="admin_ip_whitelist" rows="2" dir="ltr" style="text-align:left" placeholder="203.0.113.10, 198.51.100.0/24, 2001:db8::1/128">{{ old('admin_ip_whitelist', $values['admin_ip_whitelist'] ?? '') }}</textarea>
<div class="hint">هر IP یا بازه CIDR (IPv4/IPv6) را با ویرگول جدا کنید. فقط وقتی فعال است اثر دارد.</div></div>
<button class="btn" type="submit">ذخیره تنظیمات</button>
</form></div>
<div class="card"><h2>نسخه سامانه</h2><p class="meta">نسخه نصب‌شده: {{ \App\Support\Fa::digits(config('petyar.version')) }} · منطقه زمانی: Asia/Tehran · ذخیره‌سازی تاریخ‌ها: میلادی، نمایش: شمسی</p></div>
@endsection
