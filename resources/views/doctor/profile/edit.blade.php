@extends('layouts.app')
@section('title','پروفایل من')
@section('content')
<div class="page-head"><div><h1>پروفایل پزشک من</h1></div></div>
<div class="card"><form method="POST" action="{{ route('doctor.profile.update') }}">@csrf @method('PUT')
<div class="field"><label>نام و نام خانوادگی</label><input name="full_name" value="{{ old('full_name', $doctor->user?->full_name) }}" required></div>
<div class="grid grid-3">
<div class="field"><label>کد نظام/مجوز</label><input name="medical_code" value="{{ old('medical_code', $doctor->medical_code) }}"></div>
<div class="field"><label>تخصص</label><input name="specialty_fa" value="{{ old('specialty_fa', $doctor->specialty_fa) }}"></div>
<div class="field"><label>تلفن</label><input name="phone" dir="ltr" style="text-align:left" value="{{ old('phone', $doctor->phone) }}"></div>
</div>
<div class="field"><label>معرفی کوتاه</label><textarea name="bio" rows="3">{{ old('bio', $doctor->bio) }}</textarea></div>
<button class="btn" type="submit">ذخیره پروفایل</button>
</form></div>
@endsection
