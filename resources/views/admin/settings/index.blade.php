@extends('layouts.app')
@section('title','تنظیمات سامانه')
@section('content')
<div class="page-head"><div><h1>تنظیمات سامانه</h1><div class="hint">۱۹ دسته تنظیمات؛ هر دسته مستقل ذخیره می‌شود. توکن‌ها رمزنگاری‌شده نگهداری می‌شوند و خالی گذاشتن فیلد آن‌ها یعنی «بدون تغییر».</div></div></div>

<div class="card">
<h2>سلامت Cron</h2>
@if($cronLastBeat)
<div class="meta">آخرین نبض: {{ \App\Support\Jalali::formatFa($cronLastBeat, 'Y/m/d') }} ساعت {{ \App\Support\Fa::time($cronLastBeat->format('H:i')) }} · وضعیت:
@if($cronHealthy)<span class="badge completed">سالم</span>@else<span class="badge pending">نیاز به بررسی (بیش از ۱۵ دقیقه)</span>@endif</div>
@else<div class="meta">هنوز نبضی ثبت نشده است. در cPanel کرون را هر ۵ دقیقه با `schedule:run` تنظیم کنید.</div>@endif
</div>

<div class="card" data-tabs>
<div class="tabs" role="tablist">
@foreach($groups as $gk => $glabel)
<button type="button" class="tab-btn" role="tab" data-tab="{{ $gk }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $glabel }}</button>
@endforeach
</div>

@foreach($groups as $gk => $glabel)
<div data-tab-panel="{{ $gk }}" @if(!$loop->first) hidden @endif>
@if($gk === 'working_hours' || $gk === 'holidays')
<div class="empty">این بخش در فاز `ADM-11` (شیفت‌ها و تعطیلات) پیاده‌سازی می‌شود و میان‌بر آن در داشبورد مدیریت قرار می‌گیرد.</div>
@else
<form method="POST" action="{{ route('admin.settings.update') }}">
@csrf @method('PUT')
@php($keys = array_filter(array_keys($catalog), fn ($k) => $catalog[$k]['group'] === $gk))
@foreach($keys as $key)
@php($entry = $catalog[$key]); @php($val = $values[$key] ?? $entry['default']); @php($err = $errors->first('settings.' . $key))
@if($entry['type'] === 'file')
{{-- file-type white-label assets are uploaded via the branding forms below --}}
@elseif($entry['type'] === 'boolean')
<div class="field"><label>{{ $entry['label'] }}</label>
<input type="hidden" name="settings[{{ $key }}]" value="0">
<label style="display:flex;gap:10px;align-items:center;font-weight:500;cursor:pointer"><input type="checkbox" name="settings[{{ $key }}]" value="1" class="switch" role="switch" @checked((bool) $val)> فعال</label>
@if($err)<div class="err">{{ $err }}</div>@endif</div>
@elseif($entry['type'] === 'encrypted')
<div class="field"><label>{{ $entry['label'] }}</label>
<input type="password" name="settings[{{ $key }}]" value="" autocomplete="new-password" placeholder="••••••••">
<div class="hint">رمزنگاری‌شده ذخیره می‌شود. خالی بگذارید تا مقدار قبلی حفظ شود.</div>
@if($err)<div class="err">{{ $err }}</div>@endif</div>
@elseif($entry['type'] === 'json' && ($entry['csv_list'] ?? false))
<div class="field"><label>{{ $entry['label'] }}</label>
<textarea name="settings[{{ $key }}]" rows="2" dir="ltr" style="text-align:left" placeholder="203.0.113.10, 198.51.100.0/24">{{ is_array($val) ? implode(', ', $val) : $val }}</textarea>
<div class="hint">هر IP یا CIDR (IPv4/IPv6) با ویرگول جدا شود.</div>
@if($err)<div class="err">{{ $err }}</div>@endif</div>
@elseif($entry['type'] === 'json')
<div class="field"><label>{{ $entry['label'] }}</label>
@php($universe = ['image/jpeg','image/png','image/webp','application/pdf','text/plain'])
@foreach($universe as $mime)
<label style="display:flex;gap:8px;align-items:center;font-weight:500;cursor:pointer"><input type="checkbox" name="settings[{{ $key }}][]" value="{{ $mime }}" @checked(is_array($val) && in_array($mime, $val, true))> <span dir="ltr">{{ $mime }}</span></label>
@endforeach
@if($err)<div class="err">{{ $err }}</div>@endif</div>
@elseif($entry['type'] === 'color')
<div class="field"><label>{{ $entry['label'] }}</label>
<div style="display:flex;gap:8px;align-items:center"><input type="text" name="settings[{{ $key }}]" value="{{ $val }}" dir="ltr" style="text-align:left;max-width:160px" placeholder="#0F766E"><span style="width:28px;height:28px;border-radius:8px;border:1px solid var(--line);background:{{ $val }}" aria-hidden="true"></span></div>
@if($err)<div class="err">{{ $err }}</div>@endif</div>
@elseif(isset($entry['in']))
<div class="field"><label>{{ $entry['label'] }}</label>
<select name="settings[{{ $key }}]">@foreach($entry['in'] as $opt)<option value="{{ $opt }}" {{ (string) $val === (string) $opt ? 'selected' : '' }}>{{ $opt }}</option>@endforeach</select>
@if($err)<div class="err">{{ $err }}</div>@endif</div>
@elseif(in_array($key, ['clinic.address','general.booking_notice','white_label.footer_text','report.footer_text','white_label.clinic_tagline'], true))
<div class="field"><label>{{ $entry['label'] }}</label><textarea name="settings[{{ $key }}]" rows="2">{{ $val }}</textarea>
@if($err)<div class="err">{{ $err }}</div>@endif</div>
@else
<div class="field"><label>{{ $entry['label'] }}</label>
<input type="{{ $entry['type'] === 'integer' ? 'number' : 'text' }}" name="settings[{{ $key }}]" value="{{ $val }}" @if($entry['type'] !== 'integer') dir="auto" @endif>
@if($err)<div class="err">{{ $err }}</div>@endif</div>
@endif
@endforeach
<button class="btn" type="submit">ذخیره دسته «{{ $glabel }}»</button>
</form>

@if($gk === 'white_label')
<div style="border-top:1px solid var(--line);margin-top:18px;padding-top:14px">
<h3>فایل‌های برندینگ</h3>
<p class="hint">فقط PNG/JPG/WebP (و ICO برای favicon) مجاز است؛ حداکثر ۲ مگابایت برای لوگو و ۲۵۶ کیلوبایت برای favicon. ‏SVG رد می‌شود.</p>
@foreach(['logo' => 'لوگو', 'favicon' => 'آیکون صفحه (Favicon)', 'login_background' => 'تصویر پس‌زمینه ورود'] as $kind => $klabel)
@php($cur = $values['white_label.' . ($kind === 'login_background' ? 'login_background_path' : $kind . '_path')] ?? null)
<form method="POST" action="{{ route('admin.settings.branding', $kind) }}" enctype="multipart/form-data" class="actions" style="margin:10px 0">
@csrf
<strong>{{ $klabel }}:</strong>
@if($cur)<img src="{{ asset($cur) }}" alt="" style="height:36px;border-radius:8px;border:1px solid var(--line)"><span class="meta" dir="ltr">{{ $cur }}</span>@else<span class="meta">تنظیم نشده</span>@endif
<input type="file" name="file" accept=".png,.jpg,.jpeg,.webp,.ico">
<button class="btn secondary small" type="submit">بارگذاری امن</button>
</form>
@endforeach
</div>
@endif
@endif
</div>
@endforeach
</div>

<div class="card"><h2>نسخه سامانه</h2><p class="meta">نسخه نصب‌شده: {{ \App\Support\Fa::digits(config('petyar.version')) }} · منطقه زمانی: Asia/Tehran · ذخیره‌سازی تاریخ‌ها: میلادی، نمایش: شمسی</p></div>
@endsection
