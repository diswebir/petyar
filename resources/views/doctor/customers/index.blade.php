@extends('layouts.app')
@section('title','مشتریان من')
@section('content')
<div class="page-head"><div><h1>مشتریان من</h1><div class="hint">فقط مشتریانی که با شما نوبت داشته‌اند یا به شما اختصاص یافته‌اند.</div></div></div>
<div class="card"><form class="searchbar" method="GET"><input name="q" value="{{ $q }}" placeholder="جستجو: نام یا موبایل"><button class="btn secondary" type="submit">جستجو</button></form>
<div class="table-wrap"><table><tr><th>مشتری</th><th>موبایل</th><th>کد مشتری</th><th></th></tr>
@forelse($customers as $c)<tr><td><a href="{{ route('doctor.customers.show',$c) }}">{{ $c->full_name }}</a></td><td>{{ \App\Support\Fa::digits($c->user?->mobile) }}</td><td>{{ \App\Support\Fa::digits($c->customer_code) }}</td><td><a class="btn secondary small" href="{{ route('doctor.customers.show',$c) }}">مشاهده</a></td></tr>
@empty<tr><td colspan="4"><div class="empty">مشتری‌ای یافت نشد.</div></td></tr>@endforelse</table></div>{{ $customers->links() }}</div>
@endsection
