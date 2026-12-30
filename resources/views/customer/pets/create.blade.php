@extends('layouts.app')
@section('title','افزودن حیوان')
@section('content')
<div class="page-head"><div><h1>افزودن حیوان جدید</h1></div></div>
<div class="card"><form method="POST" action="{{ route('customer.pets.store') }}">@csrf@include('customer.pets._form')
<div class="actions"><button class="btn" type="submit">ثبت حیوان</button><a class="btn secondary" href="{{ route('customer.pets.index') }}">انصراف</a></div></form></div>
@endsection
