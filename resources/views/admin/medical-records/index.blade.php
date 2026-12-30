@extends('layouts.app')
@section('title','پرونده‌های پزشکی')
@section('content')
<div class="page-head"><div><h1>پرونده‌های پزشکی</h1><div class="hint">رکوردها فقط‌افزودنی‌اند و قابل ویرایش/حذف نیستند.</div></div></div>
<div class="card"><form class="searchbar" method="GET"><input name="q" value="{{ $q }}" placeholder="جستجو بر اساس نام حیوان"><button class="btn secondary" type="submit">جستجو</button></form>
<div class="table-wrap"><table><tr><th>تاریخ ثبت</th><th>حیوان</th><th>مشتری</th><th>پزشک</th><th>تشخیص</th><th></th></tr>
@forelse($records as $r)<tr><td>{{ $r->recorded_at ? \App\Support\Jalali::formatFa($r->recorded_at) : '—' }}</td><td>{{ $r->pet?->name }}</td><td>{{ $r->pet?->customer?->full_name }}</td><td>{{ $r->doctor?->user?->full_name }}</td><td>{{ \Illuminate\Support\Str::limit($r->diagnosis ?? $r->chief_complaint ?? '—', 60) }}</td><td><a class="btn secondary small" href="{{ route('admin.medical.show',$r) }}">مشاهده</a></td></tr>
@empty<tr><td colspan="6"><div class="empty">رکوردی یافت نشد.</div></td></tr>@endforelse</table></div>{{ $records->links() }}</div>
@endsection
