@extends('layouts.app')
@section('title','تاریخچه من')
@section('content')
<div class="page-head"><div><h1>تاریخچه مراجعات و پرونده پزشکی</h1></div></div>
<div class="card"><h2>نوبت‌های گذشته</h2>
@if($appointments->isEmpty())<div class="empty">سابقه‌ای نیست.</div>@else<div class="table-wrap"><table><tr><th>تاریخ</th><th>پزشک</th><th>حیوان</th><th>وضعیت</th></tr>
@foreach($appointments as $a)<tr><td><a href="{{ route('customer.appointments.show',$a) }}">{{ \App\Support\Jalali::formatFa($a->appointment_date) }}</a></td><td>{{ $a->doctor?->user?->full_name }}</td><td>{{ $a->pet?->name ?? '—' }}</td><td><x-status-badge :status="$a->status"/></td></tr>@endforeach</table></div>{{ $appointments->links() }}@endif</div>
<div class="card"><h2>پرونده پزشکی حیواناتم</h2>
@forelse($records as $r)<div style="padding:10px 0;border-bottom:1px solid var(--line)"><div class="meta">{{ $r->recorded_at ? \App\Support\Jalali::formatFa($r->recorded_at) : '' }} · {{ $r->pet?->name }} · دکتر {{ $r->doctor?->user?->full_name }}</div>
@if($r->diagnosis)<div><strong>تشخیص:</strong> {{ $r->diagnosis }}</div>@endif
@if($r->treatment)<div><strong>درمان:</strong> {{ $r->treatment }}</div>@endif</div>
@empty<div class="empty">پرونده پزشکی‌ای ثبت نشده است.</div>@endforelse</div>
@endsection
