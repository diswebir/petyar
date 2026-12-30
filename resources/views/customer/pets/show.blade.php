@extends('layouts.app')
@section('title','حیوان من')
@section('content')
<div class="page-head"><div><h1>{{ $pet->name }}</h1></div><div class="actions"><a class="btn secondary" href="{{ route('customer.pets.edit',$pet) }}">ویرایش</a><a class="btn" href="{{ route('customer.appointments.create') }}">رزرو نوبت</a></div></div>
<div class="card"><dl class="dl"><dt>نوع / نژاد</dt><dd>{{ $pet->type?->name_fa ?? '—' }} {{ $pet->breed }}</dd><dt>جنسیت</dt><dd>{{ $pet->genderFa() }}</dd><dt>تاریخ تولد</dt><dd>{{ $pet->birth_date ? \App\Support\Jalali::formatFa($pet->birth_date) : '—' }}</dd><dt>رنگ</dt><dd>{{ $pet->color ?: '—' }}</dd><dt>توضیحات</dt><dd>{{ $pet->description ?: '—' }}</dd></dl></div>
<div class="card"><h2>پرونده پزشکی {{ $pet->name }}</h2>
@forelse($records as $r)<div style="padding:10px 0;border-bottom:1px solid var(--line)"><div class="meta">{{ $r->recorded_at ? \App\Support\Jalali::formatFa($r->recorded_at) : '' }} · دکتر {{ $r->doctor?->user?->full_name }}</div>
@if($r->chief_complaint)<div><strong>علائم:</strong> {{ $r->chief_complaint }}</div>@endif
@if($r->diagnosis)<div><strong>تشخیص:</strong> {{ $r->diagnosis }}</div>@endif
@if($r->treatment)<div><strong>درمان:</strong> {{ $r->treatment }}</div>@endif
@if($r->notes)<div><strong>یادداشت پزشک:</strong> {{ $r->notes }}</div>@endif</div>
@empty<div class="empty">پرونده پزشکی‌ای برای این حیوان ثبت نشده است.</div>@endforelse</div>
<div class="card"><h2>نوبت‌های اخیر</h2>@if($appointments->isEmpty())<div class="empty">نوبتی نیست.</div>@else<div class="table-wrap"><table><tr><th>تاریخ</th><th>ساعت</th><th>پزشک</th><th>وضعیت</th></tr>@foreach($appointments as $a)<tr><td><a href="{{ route('customer.appointments.show',$a) }}">{{ \App\Support\Jalali::formatFa($a->appointment_date) }}</a></td><td>{{ \App\Support\Fa::time($a->start_time) }}</td><td>{{ $a->doctor?->user?->full_name }}</td><td><x-status-badge :status="$a->status"/></td></tr>@endforeach</table></div>@endif</div>
<form method="POST" action="{{ route('customer.pets.destroy',$pet) }}" data-confirm="این حیوان بایگانی شود؟">@csrf @method('DELETE')<button class="btn danger small" type="submit">بایگانی حیوان</button></form>
@include('pets.documents')
@endsection
