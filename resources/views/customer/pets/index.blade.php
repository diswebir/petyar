@extends('layouts.app')
@section('title','حیوانات من')
@section('content')
<div class="page-head"><div><h1>حیوانات من</h1></div><a class="btn" href="{{ route('customer.pets.create') }}">افزودن حیوان</a></div>
@if($pets->isEmpty())<div class="card"><div class="empty">هنوز حیوانی ثبت نکرده‌اید. <a href="{{ route('customer.pets.create') }}">حیوانم را اضافه کن</a></div></div>@endif
<div class="grid grid-3">
@foreach($pets as $p)<div class="stat"><div style="font-size:20px;font-weight:800">{{ $p->name }}</div>
<div class="meta">{{ $p->type?->name_fa ?? '' }} {{ $p->breed }} · {{ $p->genderFa() }}</div>
<div class="actions" style="margin-top:12px"><a class="btn secondary small" href="{{ route('customer.pets.show',$p) }}">مشاهده و پرونده</a><a class="btn small" href="{{ route('customer.appointments.create') }}">رزرو نوبت</a></div></div>@endforeach
</div>
@endsection
