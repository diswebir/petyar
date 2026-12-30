@extends('layouts.app')
@section('title','جزئیات نوبت')
@section('content')
<div class="page-head"><div><h1>نوبت {{ \App\Support\Jalali::formatFa($appointment->appointment_date) }} ساعت {{ \App\Support\Fa::time($appointment->start_time) }}</h1><div><x-status-badge :status="$appointment->status"/></div></div></div>
<div class="card"><dl class="dl">
<dt>مشتری</dt><dd><a href="{{ route('doctor.customers.show',$appointment->customer) }}">{{ $appointment->customer?->full_name }}</a> · {{ \App\Support\Fa::digits($appointment->customer?->user?->mobile) }}</dd>
<dt>حیوان</dt><dd>@if($appointment->pet)<a href="{{ route('doctor.pets.show',$appointment->pet) }}">{{ $appointment->pet->name }}</a> ({{ $appointment->pet->type?->name_fa }} {{ $appointment->pet->breed }})@else—@endif</dd>
<dt>علت مراجعه</dt><dd>{{ $appointment->reason ?: '—' }}</dd>
<dt>یادداشت نوبت</dt><dd>{{ $appointment->notes ?: '—' }}</dd>
</dl></div>
@if(in_array($appointment->status, ['pending','confirmed'], true))
<div class="card"><h2>اقدام</h2>
<div class="actions" style="margin-bottom:14px">
<a class="btn" href="{{ route('doctor.medical.create',['appointment_id'=>$appointment->id]) }}">ثبت ویزیت و تکمیل نوبت</a>
</div>
<form method="POST" action="{{ route('doctor.appointments.update',$appointment) }}" class="searchbar">@csrf @method('PUT')
<select name="status" style="max-width:240px"><option value="confirmed">تأیید نوبت</option><option value="completed">انجام‌شده (بدون پرونده)</option><option value="no_show">عدم مراجعه</option><option value="cancelled">لغو نوبت</option></select>
<button class="btn secondary" type="submit">تغییر وضعیت</button></form></div>
@endif
@if($appointment->medicalRecords->isNotEmpty())
<div class="card"><h2>پرونده پزشکی این نوبت</h2>@foreach($appointment->medicalRecords as $r)<div><a href="{{ route('doctor.medical.show',$r) }}">رکورد ثبت‌شده</a><div class="meta">{{ $r->diagnosis }}</div></div>@endforeach</div>
@endif
@endsection
