@extends('layouts.app')
@section('title','پرونده حیوان')
@section('content')
<div class="page-head"><div><h1>{{ $pet->name }}</h1><div class="hint">مشتری: <a href="{{ route('admin.customers.show',$pet->customer) }}">{{ $pet->customer?->full_name }}</a></div></div>
<div class="actions"><a class="btn secondary" href="{{ route('admin.pets.edit',$pet) }}">ویرایش</a><a class="btn" href="{{ route('admin.appointments.create',['customer_id'=>$pet->customer_id]) }}">ثبت نوبت</a></div></div>
<div class="card"><dl class="dl">
<dt>نوع / نژاد</dt><dd>{{ $pet->type?->name_fa ?? '—' }} {{ $pet->breed ? '· '.$pet->breed : '' }}</dd>
<dt>جنسیت</dt><dd>{{ $pet->genderFa() }}</dd>
<dt>تاریخ تولد</dt><dd>{{ $pet->birth_date ? \App\Support\Jalali::formatFa($pet->birth_date) : '—' }}</dd>
<dt>رنگ</dt><dd>{{ $pet->color ?: '—' }}</dd>
<dt>توضیحات</dt><dd>{{ $pet->description ?: '—' }}</dd>
<dt>وضعیت</dt><dd>{{ $pet->is_archived ? 'بایگانی‌شده' : 'فعال' }}</dd>
</dl></div>
<div class="card"><h2>پرونده پزشکی</h2>
@forelse($records as $r)<div style="padding:10px 0;border-bottom:1px solid var(--line)"><div class="meta">{{ $r->recorded_at ? \App\Support\Jalali::formatFa($r->recorded_at, 'Y/m/d') : '' }} · دکتر {{ $r->doctor?->user?->full_name }}</div>
@if($r->chief_complaint)<div><strong>علائم:</strong> {{ $r->chief_complaint }}</div>@endif
@if($r->diagnosis)<div><strong>تشخیص:</strong> {{ $r->diagnosis }}</div>@endif
@if($r->treatment)<div><strong>درمان:</strong> {{ $r->treatment }}</div>@endif
@if($r->notes)<div><strong>یادداشت:</strong> {{ $r->notes }}</div>@endif</div>
@empty<div class="empty">پرونده پزشکی‌ای ثبت نشده است.</div>@endforelse</div>
<form method="POST" action="{{ route('admin.pets.destroy',$pet) }}" data-confirm="این حیوان بایگانی شود؟">@csrf @method('DELETE')<button class="btn danger small" type="submit">بایگانی حیوان</button></form>
@include('pets.documents')
@endsection
