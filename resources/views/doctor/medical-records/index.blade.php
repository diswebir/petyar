@extends('layouts.app')
@section('title','پرونده‌های من')
@section('content')
<div class="page-head"><div><h1>پرونده‌های پزشکی من</h1></div><a class="btn" href="{{ route('doctor.medical.create') }}">ویزیت جدید</a></div>
<div class="card"><div class="table-wrap"><table><tr><th>تاریخ</th><th>حیوان</th><th>مشتری</th><th>تشخیص</th><th></th></tr>
@forelse($records as $r)<tr><td>{{ $r->recorded_at ? \App\Support\Jalali::formatFa($r->recorded_at) : '—' }}</td><td>{{ $r->pet?->name }}</td><td>{{ $r->pet?->customer?->full_name }}</td><td>{{ \Illuminate\Support\Str::limit($r->diagnosis ?? '—', 60) }}</td><td><a class="btn secondary small" href="{{ route('doctor.medical.show',$r) }}">مشاهده</a></td></tr>
@empty<tr><td colspan="5"><div class="empty">رکوردی ثبت نکرده‌اید.</div></td></tr>@endforelse</table></div>{{ $records->links() }}</div>
@endsection
