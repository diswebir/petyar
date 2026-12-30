@extends('layouts.app')
@section('title','پرونده حیوان')
@section('content')
<div class="page-head"><div><h1>{{ $pet->name }}</h1><div class="hint">مشتری: <a href="{{ route('doctor.customers.show',$pet->customer) }}">{{ $pet->customer?->full_name }}</a></div></div>
<a class="btn" href="{{ route('doctor.medical.create') }}">ثبت ویزیت برای این حیوان</a></div>
<div class="card"><dl class="dl"><dt>نوع / نژاد</dt><dd>{{ $pet->type?->name_fa ?? '—' }} {{ $pet->breed }}</dd><dt>جنسیت</dt><dd>{{ $pet->genderFa() }}</dd><dt>تاریخ تولد</dt><dd>{{ $pet->birth_date ? \App\Support\Jalali::formatFa($pet->birth_date) : '—' }}</dd><dt>رنگ</dt><dd>{{ $pet->color ?: '—' }}</dd><dt>توضیحات</dt><dd>{{ $pet->description ?: '—' }}</dd></dl></div>
<div class="card"><h2>تاریخچه پزشکی</h2>
@forelse($records as $r)<div style="padding:10px 0;border-bottom:1px solid var(--line)"><div class="meta">{{ $r->recorded_at ? \App\Support\Jalali::formatFa($r->recorded_at) : '' }} · دکتر {{ $r->doctor?->user?->full_name }}</div>
@if($r->chief_complaint)<div><strong>علائم:</strong> {{ $r->chief_complaint }}</div>@endif
@if($r->diagnosis)<div><strong>تشخیص:</strong> {{ $r->diagnosis }}</div>@endif
@if($r->treatment)<div><strong>درمان:</strong> {{ $r->treatment }}</div>@endif
@if($r->notes)<div><strong>یادداشت:</strong> {{ $r->notes }}</div>@endif</div>
@empty<div class="empty">پرونده پزشکی‌ای نیست.</div>@endforelse</div>
<div class="card"><h2>نوبت‌ها با من</h2>@if($appointments->isEmpty())<div class="empty">نوبتی نیست.</div>@else<div class="table-wrap"><table><tr><th>تاریخ</th><th>ساعت</th><th>وضعیت</th></tr>@foreach($appointments as $a)<tr><td><a href="{{ route('doctor.appointments.show',$a) }}">{{ \App\Support\Jalali::formatFa($a->appointment_date) }}</a></td><td>{{ \App\Support\Fa::time($a->start_time) }}</td><td><x-status-badge :status="$a->status"/></td></tr>@endforeach</table></div>@endif</div>
@include('pets.documents')
@endsection
