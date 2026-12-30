@extends('layouts.app')
@section('title','رزرو نوبت')
@section('content')
<div class="page-head"><div><h1>رزرو نوبت</h1><div class="hint">{{ $notice }}</div></div></div>
<div class="card"><form method="POST" action="{{ route('customer.appointments.store') }}">@csrf
<div class="grid grid-2">
<div class="field"><label>حیوان</label><select name="pet_id"><option value="">— بدون حیوان مشخص —</option>@foreach($pets as $p)<option value="{{ $p->id }}" {{ (string)old('pet_id')===(string)$p->id?'selected':'' }}>{{ $p->name }} ({{ $p->type?->name_fa }} {{ $p->breed }})</option>@endforeach</select>@error('pet_id')<div class="err">{{ $message }}</div>@enderror</div>
<div class="field"><label>پزشک *</label><select name="doctor_id" id="doctor_id" required><option value="">انتخاب پزشک…</option>@foreach($doctors as $d)<option value="{{ $d->id }}" {{ (string)old('doctor_id',$defaultDoctorId)===(string)$d->id?'selected':'' }}>{{ $d->user?->full_name }}{{ $d->specialty_fa ? ' · '.$d->specialty_fa : '' }}{{ (int)$defaultDoctorId===(int)$d->id ? ' (پزشک اختصاصی شما)' : '' }}</option>@endforeach</select>@error('doctor_id')<div class="err">{{ $message }}</div>@enderror</div>
</div>
<div class="grid grid-2">
<div class="field"><label>تاریخ نوبت *</label><input type="date" name="appointment_date" id="appointment_date" value="{{ old('appointment_date', now()->toDateString()) }}" required>@error('appointment_date')<div class="err">{{ $message }}</div>@enderror<div class="meta">تاریخ‌ها در سامانه شمسی نمایش داده می‌شوند؛ این ورودی تاریخ میلادی مرورگر است.</div></div>
<div class="field"><label>ساعت شروع *</label><select name="start_time" id="start_time" data-duration="{{ $duration }}" required>@for($h=8;$h<=20;$h++)@for($m=0;$m<60;$m+=$duration)<option value="{{ sprintf('%02d:%02d',$h,$m) }}" {{ old('start_time')===sprintf('%02d:%02d',$h,$m)?'selected':'' }}>{{ \App\Support\Fa::digits(sprintf('%02d:%02d',$h,$m)) }}</option>@endfor@endfor</select>@error('start_time')<div class="err">{{ $message }}</div>@enderror<div class="meta" id="availabilityBox">پزشک و تاریخ را انتخاب کنید تا ساعت‌های پر نمایش داده شود.</div></div>
</div>
<div class="field"><label>علت مراجعه</label><input name="reason" value="{{ old('reason') }}" placeholder="مثلاً: واکسیناسیون، بی‌اشتهایی، چکاپ…"></div>
<button class="btn" type="submit">ثبت درخواست نوبت</button>
</form></div>
@endsection
