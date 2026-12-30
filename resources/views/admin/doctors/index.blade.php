@extends('layouts.app')
@section('title','پزشکان')
@section('content')
<div class="page-head"><div><h1>پزشکان</h1></div><a class="btn" href="{{ route('admin.doctors.create') }}">پزشک جدید</a></div>
<div class="card"><div class="table-wrap"><table><tr><th>پزشک</th><th>تخصص</th><th>موبایل</th><th>نوبت‌ها</th><th>وضعیت</th><th></th></tr>
@forelse($doctors as $d)<tr><td><a href="{{ route('admin.doctors.show',$d) }}"><strong>{{ $d->user?->full_name }}</strong></a></td><td>{{ $d->specialty_fa ?: '—' }}</td><td>{{ \App\Support\Fa::digits($d->user?->mobile) }}</td><td>{{ \App\Support\Fa::digits($d->appointments_count) }}</td><td>{{ $d->is_active && $d->user?->is_active ? 'فعال' : 'غیرفعال' }}</td><td><a class="btn secondary small" href="{{ route('admin.doctors.show',$d) }}">مشاهده</a></td></tr>
@empty<tr><td colspan="6"><div class="empty">پزشکی ثبت نشده است.</div></td></tr>@endforelse</table></div>{{ $doctors->links() }}</div>
@endsection
