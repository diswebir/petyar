@extends('layouts.app')
@section('title','ثبت نوبت')
@section('content')
<div class="page-head"><div><h1>ثبت نوبت جدید</h1><div class="hint">نوبت ثبت‌شده برای مدیریت وضعیت «تأییدشده» دارد. تداخل زمانی پزشک/حیوان به‌صورت خودکار بررسی می‌شود. مدت هر نوبت: {{ \App\Support\Fa::digits($duration) }} دقیقه</div></div></div>
<div class="card"><form method="POST" action="{{ route('admin.appointments.store') }}">@csrf
<div class="field"><label>مشتری *</label><select name="customer_id" required><option value="">انتخاب مشتری…</option>@foreach($customers as $c)<option value="{{ $c->id }}" {{ (string)old('customer_id',$customerId)===(string)$c->id?'selected':'' }}>{{ $c->full_name }} · {{ \App\Support\Fa::digits($c->user?->mobile) }}</option>@endforeach</select>@error('customer_id')<div class="err">{{ $message }}</div>@enderror</div>
<div class="field"><label>حیوان (اختیاری)</label><select name="pet_id"><option value="">— بدون حیوان مشخص —</option>@foreach($customers as $c)@foreach($c->pets->where('is_archived',false) as $p)<option value="{{ $p->id }}" {{ (string)old('pet_id')===(string)$p->id?'selected':'' }}>{{ $p->name }} ({{ $c->full_name }})</option>@endforeach@endforeach</select>@error('pet_id')<div class="err">{{ $message }}</div>@enderror</div>
<div class="grid grid-3">
<div class="field"><label>پزشک *</label><select name="doctor_id" required><option value="">انتخاب پزشک…</option>@foreach($doctors as $d)<option value="{{ $d->id }}" {{ (string)old('doctor_id',$doctorId)===(string)$d->id?'selected':'' }}>{{ $d->user?->full_name }}{{ $d->specialty_fa ? ' · '.$d->specialty_fa : '' }}</option>@endforeach</select>@error('doctor_id')<div class="err">{{ $message }}</div>@enderror</div>
<div class="field"><label>تاریخ نوبت *</label><input type="date" name="appointment_date" value="{{ old('appointment_date', now()->toDateString()) }}" required>@error('appointment_date')<div class="err">{{ $message }}</div>@enderror</div>
<div class="field"><label>ساعت شروع *</label><input type="time" name="start_time" value="{{ old('start_time','10:00') }}" required>@error('start_time')<div class="err">{{ $message }}</div>@enderror</div>
</div>
<div class="field"><label>علت مراجعه</label><input name="reason" value="{{ old('reason') }}"></div>
<div class="field"><label>یادداشت داخلی</label><textarea name="notes" rows="2">{{ old('notes') }}</textarea></div>
<div class="actions"><button class="btn" type="submit">ثبت نوبت</button><a class="btn secondary" href="{{ route('admin.appointments.index') }}">انصراف</a></div>
</form></div>
@endsection
