@extends('layouts.app')
@section('title','حیوانات')
@section('content')
<div class="page-head"><div><h1>حیوانات</h1></div><a class="btn" href="{{ route('admin.pets.create') }}">حیوان جدید</a></div>
<div class="card"><form class="searchbar" method="GET"><input name="q" value="{{ $q }}" placeholder="جستجو: نام حیوان یا مشتری"><button class="btn secondary" type="submit">جستجو</button></form>
<div class="table-wrap"><table><tr><th>نام</th><th>نوع / نژاد</th><th>مشتری</th><th>جنسیت</th><th>وضعیت</th><th></th></tr>
@forelse($pets as $p)<tr><td><a href="{{ route('admin.pets.show',$p) }}"><strong>{{ $p->name }}</strong></a></td><td>{{ $p->type?->name_fa ?? '—' }} {{ $p->breed ? '· '.$p->breed : '' }}</td><td>{{ $p->customer?->full_name }}</td><td>{{ $p->genderFa() }}</td><td>{{ $p->is_archived ? 'بایگانی‌شده' : 'فعال' }}</td><td><a class="btn secondary small" href="{{ route('admin.pets.show',$p) }}">پرونده</a></td></tr>
@empty<tr><td colspan="6"><div class="empty">حیوانی یافت نشد.</div></td></tr>@endforelse</table></div>{{ $pets->links() }}</div>
@endsection
