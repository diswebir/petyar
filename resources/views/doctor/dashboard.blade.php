@extends('layouts.app')
@section('title','داشبورد پزشک')
@section('content')
<div class="page-head"><div><h1>سلام دکتر {{ $doctor->display_name }}</h1><div class="hint">{{ \App\Support\Jalali::formatFa(now(), 'j F Y') }} · {{ \App\Support\Fa::digits($pendingCount) }} نوبت در انتظار تأیید</div></div>
<a class="btn" href="{{ route('doctor.medical.create') }}">ثبت ویزیت جدید</a></div>
<div class="card"><h2>نوبت‌های امروز من</h2>
@if($todayAppointments->isEmpty())<div class="empty">امروز نوبتی ندارید.</div>@else
<div class="table-wrap"><table><tr><th>ساعت</th><th>مشتری</th><th>حیوان</th><th>وضعیت</th><th></th></tr>
@foreach($todayAppointments as $a)<tr><td>{{ \App\Support\Fa::time($a->start_time) }} تا {{ \App\Support\Fa::time($a->end_time) }}</td><td>{{ $a->customer?->full_name }}</td><td>{{ $a->pet?->name ?? '—' }}</td><td><x-status-badge :status="$a->status"/></td><td><a class="btn secondary small" href="{{ route('doctor.appointments.show',$a) }}">مشاهده و اقدام</a></td></tr>@endforeach</table></div>@endif</div>
<div class="card"><h2>نوبت‌های پیشِ رو</h2>
@if($upcoming->isEmpty())<div class="empty">نوبت آینده‌ای نیست.</div>@else<div class="table-wrap"><table><tr><th>تاریخ</th><th>ساعت</th><th>مشتری</th><th>حیوان</th><th>وضعیت</th></tr>
@foreach($upcoming as $a)<tr><td>{{ \App\Support\Jalali::formatFa($a->appointment_date) }}</td><td>{{ \App\Support\Fa::time($a->start_time) }}</td><td>{{ $a->customer?->full_name }}</td><td>{{ $a->pet?->name ?? '—' }}</td><td><x-status-badge :status="$a->status"/></td></tr>@endforeach</table></div>@endif</div>
@endsection
