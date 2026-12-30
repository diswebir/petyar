@extends('layouts.app')
@section('title','جزئیات نوبت من')
@section('content')
<div class="page-head"><div><h1>نوبت {{ \App\Support\Jalali::formatFa($appointment->appointment_date) }}</h1><div><x-status-badge :status="$appointment->status"/></div></div></div>
<div class="card"><dl class="dl">
<dt>ساعت</dt><dd>{{ \App\Support\Fa::time($appointment->start_time) }} تا {{ \App\Support\Fa::time($appointment->end_time) }}</dd>
<dt>پزشک</dt><dd>{{ $appointment->doctor?->user?->full_name }}{{ $appointment->doctor?->specialty_fa ? ' · '.$appointment->doctor->specialty_fa : '' }}</dd>
<dt>حیوان</dt><dd>{{ $appointment->pet?->name ?? '—' }}</dd>
<dt>علت مراجعه</dt><dd>{{ $appointment->reason ?: '—' }}</dd>
</dl></div>
@if($appointment->medicalRecords->isNotEmpty())
<div class="card"><h2>نتیجه ویزیت</h2>@foreach($appointment->medicalRecords as $r)<div style="padding:8px 0;border-bottom:1px solid var(--line)">
@if($r->diagnosis)<div><strong>تشخیص:</strong> {{ $r->diagnosis }}</div>@endif
@if($r->treatment)<div><strong>درمان:</strong> {{ $r->treatment }}</div>@endif
@if($r->chief_complaint)<div><strong>علائم ثبت‌شده:</strong> {{ $r->chief_complaint }}</div>@endif
@if($r->notes)<div><strong>یادداشت پزشک:</strong> {{ $r->notes }}</div>@endif</div>@endforeach</div>
@endif
@if(in_array($appointment->status, ['pending','confirmed'], true))
<form method="POST" action="{{ route('customer.appointments.cancel',$appointment) }}" data-confirm="این نوبت لغو شود؟">@csrf<button class="btn danger" type="submit">لغو این نوبت</button></form>
@endif
@endsection
