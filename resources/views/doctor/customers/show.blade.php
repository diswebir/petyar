@extends('layouts.app')
@section('title','مشتری')
@section('content')
<div class="page-head"><div><h1>{{ $customer->full_name }}</h1><div class="hint">کد مشتری: {{ \App\Support\Fa::digits($customer->customer_code) }}</div></div></div>
<div class="card"><dl class="dl"><dt>موبایل</dt><dd>{{ \App\Support\Fa::digits($customer->user?->mobile) }}</dd><dt>تلفن دوم</dt><dd>{{ \App\Support\Fa::digits($customer->phone_secondary) ?: '—' }}</dd><dt>نشانی</dt><dd>{{ $customer->address ?: '—' }}</dd></dl></div>
<div class="card"><h2>حیوانات</h2>@forelse($customer->pets as $p)<div style="padding:8px 0;border-bottom:1px solid var(--line)"><a href="{{ route('doctor.pets.show',$p) }}"><strong>{{ $p->name }}</strong></a> <span class="meta">{{ $p->type?->name_fa }} {{ $p->breed }}</span></div>@empty<div class="empty">حیوانی نیست.</div>@endforelse</div>
<div class="card"><h2>نوبت‌های این مشتری با من</h2>
@if($appointments->isEmpty())<div class="empty">نوبتی با شما ندارد.</div>@else<div class="table-wrap"><table><tr><th>تاریخ</th><th>ساعت</th><th>حیوان</th><th>وضعیت</th></tr>
@foreach($appointments as $a)<tr><td><a href="{{ route('doctor.appointments.show',$a) }}">{{ \App\Support\Jalali::formatFa($a->appointment_date) }}</a></td><td>{{ \App\Support\Fa::time($a->start_time) }}</td><td>{{ $a->pet?->name ?? '—' }}</td><td><x-status-badge :status="$a->status"/></td></tr>@endforeach</table></div>@endif</div>
@endsection
