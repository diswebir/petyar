@extends('layouts.app')
@section('title','جزئیات نوبت')
@section('content')
<div class="page-head"><div><h1>نوبت {{ \App\Support\Jalali::formatFa($appointment->appointment_date) }} ساعت {{ \App\Support\Fa::time($appointment->start_time) }}</h1><div><x-status-badge :status="$appointment->status"/></div></div>
<div class="actions"><a class="btn secondary" href="{{ route('admin.appointments.edit',$appointment) }}">تغییر وضعیت</a></div></div>
<div class="card"><dl class="dl">
<dt>مشتری</dt><dd><a href="{{ route('admin.customers.show',$appointment->customer) }}">{{ $appointment->customer?->full_name }}</a></dd>
<dt>حیوان</dt><dd>@if($appointment->pet)<a href="{{ route('admin.pets.show',$appointment->pet) }}">{{ $appointment->pet->name }}</a>@else—@endif</dd>
<dt>پزشک</dt><dd>{{ $appointment->doctor?->user?->full_name }}</dd>
<dt>بازه</dt><dd>{{ \App\Support\Fa::time($appointment->start_time) }} تا {{ \App\Support\Fa::time($appointment->end_time) }}</dd>
<dt>علت مراجعه</dt><dd>{{ $appointment->reason ?: '—' }}</dd>
<dt>یادداشت</dt><dd>{{ $appointment->notes ?: '—' }}</dd>
</dl></div>
@if($appointment->medicalRecords->isNotEmpty())
<div class="card"><h2>پرونده پزشکی مرتبط</h2>@foreach($appointment->medicalRecords as $r)<div style="padding:8px 0;border-bottom:1px solid var(--line)"><a href="{{ route('admin.medical.show',$r) }}">ثبت توسط دکتر {{ $r->doctor?->user?->full_name }}</a><div class="meta">{{ $r->diagnosis }}</div></div>@endforeach</div>
@endif
@endsection
