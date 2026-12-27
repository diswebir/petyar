@extends('layouts.app')
@section('title','نوبت‌ها')
@section('content')
<div class="page-head"><div><h1>نوبت‌ها</h1></div><a class="btn" href="{{ route('admin.appointments.create') }}">نوبت جدید</a></div>
<div class="card">
<form class="searchbar" method="GET">
<select name="status"><option value="">همه وضعیت‌ها</option>@foreach($statuses as $k=>$v)<option value="{{ $k }}" {{ $status===$k?'selected':'' }}>{{ $v }}</option>@endforeach</select>
<input type="date" name="date" value="{{ $date }}">
<select name="doctor_id"><option value="">همه پزشکان</option>@foreach($doctors as $d)<option value="{{ $d->id }}" {{ (string)$doctorId===(string)$d->id?'selected':'' }}>{{ $d->user?->full_name }}</option>@endforeach</select>
<button class="btn secondary" type="submit">فیلتر</button></form>
<div class="table-wrap"><table><tr><th>تاریخ</th><th>ساعت</th><th>مشتری</th><th>حیوان</th><th>پزشک</th><th>وضعیت</th><th></th></tr>
@forelse($appointments as $a)<tr><td>{{ \App\Support\Jalali::formatFa($a->appointment_date) }}</td><td>{{ \App\Support\Fa::time($a->start_time) }} تا {{ \App\Support\Fa::time($a->end_time) }}</td><td>{{ $a->customer?->full_name }}</td><td>{{ $a->pet?->name ?? '—' }}</td><td>{{ $a->doctor?->user?->full_name }}</td><td><x-status-badge :status="$a->status"/></td><td><a class="btn secondary small" href="{{ route('admin.appointments.show',$a) }}">مشاهده</a></td></tr>
@empty<tr><td colspan="7"><div class="empty">نوبتی یافت نشد.</div></td></tr>@endforelse</table></div>{{ $appointments->links() }}</div>
@endsection
