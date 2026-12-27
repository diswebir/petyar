@extends('layouts.app')
@section('title','پروفایل من')
@section('content')
<div class="page-head"><div><h1>پروفایل من</h1><div class="hint">کد مشتری: {{ \App\Support\Fa::digits($customer->customer_code) }} · پزشک اختصاصی: {{ $customer->preferredDoctor?->user?->full_name ?? '—' }}</div></div></div>
<div class="card"><form method="POST" action="{{ route('customer.profile.update') }}">@csrf @method('PUT')
<div class="grid grid-2">
<div class="field"><label>نام و نام خانوادگی</label><input name="full_name" value="{{ old('full_name', $customer->user?->full_name) }}" required></div>
<div class="field"><label>شماره موبایل (شناسه ورود)</label><input name="mobile" dir="ltr" style="text-align:left" value="{{ old('mobile', $customer->user?->mobile) }}" required>@error('mobile')<div class="err">{{ $message }}</div>@enderror</div>
</div>
<div class="grid grid-2">
<div class="field"><label>تلفن دوم</label><input name="phone_secondary" dir="ltr" style="text-align:left" value="{{ old('phone_secondary', $customer->phone_secondary) }}"></div>
<div class="field"><label>کد ملی</label><input name="national_code" dir="ltr" style="text-align:left" value="{{ old('national_code', $customer->national_code) }}"></div>
</div>
<div class="field"><label>نشانی</label><textarea name="address" rows="3">{{ old('address', $customer->address) }}</textarea></div>
<button class="btn" type="submit">ذخیره پروفایل</button>
</form></div>
@endsection
