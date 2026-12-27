@extends('layouts.app')
@section('title','تقویم من')
@section('content')
<div class="page-head"><div><h1>تقویم نوبت‌های من</h1><div class="hint">تاریخ انتخاب‌شده: {{ \App\Support\Jalali::formatFa($date) }}</div></div></div>
<div class="card"><form class="searchbar" method="GET"><input type="date" name="date" value="{{ $date }}" style="max-width:220px"><button class="btn secondary" type="submit">مشاهده روز</button><a class="btn secondary" href="{{ route('doctor.calendar') }}">امروز</a></form>
@if($appointments->isEmpty())<div class="empty">در این روز نوبتی ندارید.</div>@else
<div class="table-wrap"><table><tr><th>ساعت</th><th>مشتری</th><th>حیوان</th><th>علت مراجعه</th><th>وضعیت</th><th></th></tr>
@foreach($appointments as $a)<tr><td>{{ \App\Support\Fa::time($a->start_time) }} تا {{ \App\Support\Fa::time($a->end_time) }}</td><td>{{ $a->customer?->full_name }}</td><td>{{ $a->pet?->name ?? '—' }}</td><td>{{ $a->reason ?: '—' }}</td><td><x-status-badge :status="$a->status"/></td><td><a class="btn secondary small" href="{{ route('doctor.appointments.show',$a) }}">مشاهده</a></td></tr>@endforeach</table></div>@endif
<p class="meta">تقویم کامل ماهانه و شیفت‌ها در نسخه‌های بعدی تکمیل می‌شود؛ در MVP روزبه‌روز نمایش داده می‌شود.</p></div>
@endsection
