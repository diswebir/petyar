@extends('layouts.app')
@section('title','پرونده مشتری')
@section('content')
<div class="page-head"><div><h1>{{ $customer->full_name }}</h1><div class="hint">کد مشتری: {{ \App\Support\Fa::digits($customer->customer_code) }}</div></div>
<div class="actions"><a class="btn" href="{{ route('admin.appointments.create',['customer_id'=>$customer->id]) }}">ثبت نوبت</a><a class="btn secondary" href="{{ route('admin.pets.create',['customer_id'=>$customer->id]) }}">حیوان جدید</a><a class="btn secondary" href="{{ route('admin.customers.edit',$customer) }}">ویرایش</a></div></div>
<div class="card"><h2>مشخصات</h2><dl class="dl">
<dt>موبایل / ورود</dt><dd>{{ \App\Support\Fa::digits($customer->user?->mobile) }} {{ $customer->user?->username ? '· نام کاربری: '.$customer->user->username : '' }}</dd>
<dt>تلفن دوم</dt><dd>{{ \App\Support\Fa::digits($customer->phone_secondary) ?: '—' }}</dd>
<dt>کد ملی</dt><dd>{{ \App\Support\Fa::digits($customer->national_code) ?: '—' }}</dd>
<dt>پزشک اختصاصی</dt><dd>{{ $customer->preferredDoctor?->user?->full_name ?? '—' }}</dd>
<dt>نشانی</dt><dd>{{ $customer->address ?: '—' }}</dd>
<dt>یادداشت مدیریتی</dt><dd>{{ $customer->notes ?: '—' }}</dd>
</dl></div>
<div class="card"><h2>حیوانات ({{ \App\Support\Fa::digits($customer->pets->count()) }})</h2>
@forelse($customer->pets as $p)<div style="padding:8px 0;border-bottom:1px solid var(--line)"><a href="{{ route('admin.pets.show',$p) }}"><strong>{{ $p->name }}</strong></a> <span class="meta">{{ $p->type?->name_fa }} {{ $p->breed }} · {{ $p->genderFa() }}{{ $p->is_archived ? ' · بایگانی‌شده' : '' }}</span></div>
@empty<div class="empty">حیوانی ثبت نشده است.</div>@endforelse</div>
<div class="card"><h2>نوبت‌های اخیر</h2>
@if($appointments->isEmpty())<div class="empty">نوبتی ثبت نشده است.</div>@else
<div class="table-wrap"><table><tr><th>تاریخ</th><th>ساعت</th><th>حیوان</th><th>پزشک</th><th>وضعیت</th></tr>
@foreach($appointments as $a)<tr><td><a href="{{ route('admin.appointments.show',$a) }}">{{ \App\Support\Jalali::formatFa($a->appointment_date) }}</a></td><td>{{ \App\Support\Fa::time($a->start_time) }}</td><td>{{ $a->pet?->name ?? '—' }}</td><td>{{ $a->doctor?->user?->full_name }}</td><td><x-status-badge :status="$a->status"/></td></tr>@endforeach</table></div>@endif</div>
<form method="POST" action="{{ route('admin.customers.destroy',$customer) }}" data-confirm="این مشتری بایگانی شود؟">@csrf @method('DELETE')<button class="btn danger small" type="submit">بایگانی مشتری</button></form>
@endsection
