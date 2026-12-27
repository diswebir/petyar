@extends('layouts.app')
@section('title','نوبت‌های من')
@section('content')
<div class="page-head"><div><h1>نوبت‌های من</h1></div><a class="btn" href="{{ route('customer.appointments.create') }}">رزرو نوبت جدید</a></div>
<div class="card"><div class="actions" style="margin-bottom:16px">
<a class="btn {{ $filter==='all'?'':'secondary' }} small" href="{{ route('customer.appointments.index',['filter'=>'all']) }}">همه</a>
<a class="btn {{ $filter==='upcoming'?'':'secondary' }} small" href="{{ route('customer.appointments.index',['filter'=>'upcoming']) }}">پیشِ رو</a>
<a class="btn {{ $filter==='history'?'':'secondary' }} small" href="{{ route('customer.appointments.index',['filter'=>'history']) }}">تاریخچه</a></div>
<div class="table-wrap"><table><tr><th>تاریخ</th><th>ساعت</th><th>پزشک</th><th>حیوان</th><th>وضعیت</th><th></th></tr>
@forelse($appointments as $a)<tr><td>{{ \App\Support\Jalali::formatFa($a->appointment_date) }}</td><td>{{ \App\Support\Fa::time($a->start_time) }} تا {{ \App\Support\Fa::time($a->end_time) }}</td><td>{{ $a->doctor?->user?->full_name }}</td><td>{{ $a->pet?->name ?? '—' }}</td><td><x-status-badge :status="$a->status"/></td><td><a class="btn secondary small" href="{{ route('customer.appointments.show',$a) }}">مشاهده</a></td></tr>
@empty<tr><td colspan="6"><div class="empty">نوبتی در این بخش نیست.</div></td></tr>@endforelse</table></div>{{ $appointments->links() }}</div>
@endsection
