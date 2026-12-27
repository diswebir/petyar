@extends('layouts.app')
@section('title','مشتریان')
@section('content')
<div class="page-head"><div><h1>مشتریان</h1></div><a class="btn" href="{{ route('admin.customers.create') }}">مشتری جدید</a></div>
<div class="card">
<form class="searchbar" method="GET"><input name="q" value="{{ $q }}" placeholder="جستجو: نام، کد مشتری یا موبایل"><button class="btn secondary" type="submit">جستجو</button></form>
<div class="table-wrap"><table><tr><th>کد مشتری</th><th>نام</th><th>موبایل</th><th>پزشک اختصاصی</th><th>حیوانات</th><th></th></tr>
@forelse($customers as $c)<tr><td>{{ \App\Support\Fa::digits($c->customer_code) }}</td><td><a href="{{ route('admin.customers.show',$c) }}">{{ $c->full_name }}</a></td><td>{{ \App\Support\Fa::digits($c->user?->mobile) }}</td><td>{{ $c->preferredDoctor?->user?->full_name ?? '—' }}</td><td>{{ \App\Support\Fa::digits($c->pets_count ?? $c->pets->count()) }}</td><td><a class="btn secondary small" href="{{ route('admin.customers.show',$c) }}">پرونده</a></td></tr>
@empty<tr><td colspan="6"><div class="empty">مشتری‌ای یافت نشد.</div></td></tr>@endforelse
</table></div>{{ $customers->links() }}
</div>
@endsection
