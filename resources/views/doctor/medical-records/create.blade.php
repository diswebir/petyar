@extends('layouts.app')
@section('title','ثبت ویزیت')
@section('content')
<div class="page-head"><div><h1>ثبت ویزیت / پرونده پزشکی</h1><div class="hint">پس از ثبت، رکورد قابل ویرایش یا حذف نیست و نوبت مرتبط «انجام‌شده» می‌شود.</div></div></div>
<div class="card"><form method="POST" action="{{ route('doctor.medical.store') }}">@csrf
<input type="hidden" name="appointment_id" value="{{ $appointment?->id }}">
@if($appointment)<div class="alert success">نوبت مرتبط: {{ \App\Support\Jalali::formatFa($appointment->appointment_date) }} ساعت {{ \App\Support\Fa::time($appointment->start_time) }} · {{ $appointment->customer?->full_name }}</div>@endif
<div class="field"><label>حیوان *</label><select name="pet_id" required><option value="">انتخاب حیوان…</option>@foreach($pets as $p)<option value="{{ $p->id }}" {{ (string)old('pet_id', $pet?->id ?? $appointment?->pet_id)===(string)$p->id?'selected':'' }}>{{ $p->name }} ({{ $p->customer?->full_name }})</option>@endforeach</select>@error('pet_id')<div class="err">{{ $message }}</div>@enderror</div>
<div class="field"><label>علائم / علت مراجعه (شکایت اصلی)</label><textarea name="chief_complaint" rows="2">{{ old('chief_complaint') }}</textarea></div>
<div class="field"><label>تشخیص</label><textarea name="diagnosis" rows="3">{{ old('diagnosis') }}</textarea></div>
<div class="field"><label>درمان / نسخه / دستورها</label><textarea name="treatment" rows="3">{{ old('treatment') }}</textarea></div>
<div class="field"><label>یادداشت پزشک</label><textarea name="notes" rows="2">{{ old('notes') }}</textarea></div>
<div class="actions"><button class="btn" type="submit">ثبت نهایی ویزیت</button><a class="btn secondary" href="{{ route('doctor.medical.index') }}">انصراف</a></div>
</form></div>
@endsection
