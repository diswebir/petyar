@extends('layouts.app')
@section('title','داشبورد من')
@section('content')
<div class="page-head"><div><h1>سلام {{ $customer->first_name }} 👋</h1><div class="hint">{{ \App\Support\Jalali::formatFa(now(), 'j F Y') }}</div></div>
<a class="btn" href="{{ route('customer.appointments.create') }}">رزرو نوبت جدید</a></div>
<div class="grid grid-3" style="margin-bottom:18px">
<div class="stat"><div class="num">{{ \App\Support\Fa::digits($petsCount) }}</div><div class="lbl">حیوان من</div></div>
<div class="stat"><div class="num">{{ \App\Support\Fa::digits($upcomingCount) }}</div><div class="lbl">نوبت پیشِ رو</div></div>
<div class="stat"><div class="num">{{ $customer->preferredDoctor?->user?->full_name ?? '—' }}</div><div class="lbl">پزشک اختصاصی من</div></div>
</div>
<div class="card"><h2>نوبت‌های پیشِ رو</h2>@if($upcoming->isEmpty())<div class="empty">نوبت آینده‌ای ندارید. <a href="{{ route('customer.appointments.create') }}">رزرو نوبت</a></div>@else
<div class="table-wrap"><table><tr><th>تاریخ</th><th>ساعت</th><th>پزشک</th><th>حیوان</th><th>وضعیت</th></tr>
@foreach($upcoming as $a)<tr><td><a href="{{ route('customer.appointments.show',$a) }}">{{ \App\Support\Jalali::formatFa($a->appointment_date) }}</a></td><td>{{ \App\Support\Fa::time($a->start_time) }}</td><td>{{ $a->doctor?->user?->full_name }}</td><td>{{ $a->pet?->name ?? '—' }}</td><td><x-status-badge :status="$a->status"/></td></tr>@endforeach</table></div>@endif</div>
<div class="card"><h2>آخرین سابقه</h2>@if($history->isEmpty())<div class="empty">سابقه‌ای نیست.</div>@else<div class="table-wrap"><table><tr><th>تاریخ</th><th>پزشک</th><th>حیوان</th><th>وضعیت</th></tr>
@foreach($history as $a)<tr><td>{{ \App\Support\Jalali::formatFa($a->appointment_date) }}</td><td>{{ $a->doctor?->user?->full_name }}</td><td>{{ $a->pet?->name ?? '—' }}</td><td><x-status-badge :status="$a->status"/></td></tr>@endforeach</table></div>@endif</div>
@endsection
