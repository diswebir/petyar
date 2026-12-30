@extends('layouts.app')
@section('title','پروفایل پزشک')
@section('content')
<div class="page-head"><div><h1>{{ $doctor->user?->full_name }}</h1><div class="hint">{{ $doctor->specialty_fa }} {{ $doctor->medical_code ? '· کد: '.\App\Support\Fa::digits($doctor->medical_code) : '' }}</div></div>
<div class="actions"><a class="btn secondary" href="{{ route('admin.doctors.edit',$doctor) }}">ویرایش</a><a class="btn" href="{{ route('admin.appointments.create',['doctor_id'=>$doctor->id]) }}">ثبت نوبت</a></div></div>
<div class="card"><dl class="dl">
<dt>موبایل</dt><dd>{{ \App\Support\Fa::digits($doctor->user?->mobile) }}</dd>
<dt>تلفن</dt><dd>{{ \App\Support\Fa::digits($doctor->phone) ?: '—' }}</dd>
<dt>وضعیت</dt><dd>{{ $doctor->is_active && $doctor->user?->is_active ? 'فعال' : 'غیرفعال' }}</dd>
<dt>معرفی</dt><dd>{{ $doctor->bio ?: '—' }}</dd>
</dl></div>
<div class="card"><h2>نوبت‌های اخیر</h2>
@if($appointments->isEmpty())<div class="empty">نوبتی ثبت نشده است.</div>@else<div class="table-wrap"><table><tr><th>تاریخ</th><th>ساعت</th><th>مشتری</th><th>حیوان</th><th>وضعیت</th></tr>
@foreach($appointments as $a)<tr><td><a href="{{ route('admin.appointments.show',$a) }}">{{ \App\Support\Jalali::formatFa($a->appointment_date) }}</a></td><td>{{ \App\Support\Fa::time($a->start_time) }}</td><td>{{ $a->customer?->full_name }}</td><td>{{ $a->pet?->name ?? '—' }}</td><td><x-status-badge :status="$a->status"/></td></tr>@endforeach</table></div>@endif</div>
@endsection
