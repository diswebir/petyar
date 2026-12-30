@extends('layouts.app')
@section('title','داشبورد مدیریت')
@section('content')
<div class="page-head"><div><h1>داشبورد مدیریت</h1><div class="hint">{{ \App\Support\Jalali::formatFa(now(), 'j F Y') }} · {{ $clinicName }}</div></div>
<div class="actions"><a class="btn" href="{{ route('admin.appointments.create') }}">ثبت نوبت جدید</a><a class="btn secondary" href="{{ route('admin.customers.create') }}">مشتری جدید</a></div></div>
<div class="grid grid-4" style="margin-bottom:18px">
  <div class="stat"><div class="num">{{ \App\Support\Fa::digits($customersCount) }}</div><div class="lbl">مشتری</div></div>
  <div class="stat"><div class="num">{{ \App\Support\Fa::digits($petsCount) }}</div><div class="lbl">حیوان</div></div>
  <div class="stat"><div class="num">{{ \App\Support\Fa::digits($doctorsCount) }}</div><div class="lbl">پزشک فعال</div></div>
  <div class="stat"><div class="num">{{ \App\Support\Fa::digits($todayCount) }}</div><div class="lbl">نوبت امروز · {{ \App\Support\Fa::digits($pendingCount) }} در انتظار تأیید</div></div>
</div>
<div class="card"><h2>نوبت‌های امروز</h2>
@if($todayAppointments->isEmpty())<div class="empty">برای امروز نوبتی ثبت نشده است.</div>@else
<div class="table-wrap"><table><tr><th>ساعت</th><th>مشتری</th><th>حیوان</th><th>پزشک</th><th>وضعیت</th><th></th></tr>
@foreach($todayAppointments as $a)<tr><td>{{ \App\Support\Fa::time($a->start_time) }} تا {{ \App\Support\Fa::time($a->end_time) }}</td><td>{{ $a->customer?->full_name }}</td><td>{{ $a->pet?->name ?? '—' }}</td><td>{{ $a->doctor?->user?->full_name }}</td><td><x-status-badge :status="$a->status"/></td><td><a class="btn secondary small" href="{{ route('admin.appointments.show',$a) }}">مشاهده</a></td></tr>@endforeach
</table></div>@endif</div>
<div class="card"><h2>نوبت‌های پیشِ رو</h2>
@if($upcoming->isEmpty())<div class="empty">نوبت آینده‌ای نیست.</div>@else
<div class="table-wrap"><table><tr><th>تاریخ</th><th>ساعت</th><th>مشتری</th><th>حیوان</th><th>پزشک</th><th>وضعیت</th></tr>
@foreach($upcoming as $a)<tr><td>{{ \App\Support\Jalali::formatFa($a->appointment_date) }}</td><td>{{ \App\Support\Fa::time($a->start_time) }}</td><td>{{ $a->customer?->full_name }}</td><td>{{ $a->pet?->name ?? '—' }}</td><td>{{ $a->doctor?->user?->full_name }}</td><td><x-status-badge :status="$a->status"/></td></tr>@endforeach
</table></div>@endif</div>
@endsection
