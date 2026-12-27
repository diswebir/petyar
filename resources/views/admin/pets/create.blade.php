@extends('layouts.app')
@section('title','حیوان جدید')
@section('content')
<div class="page-head"><div><h1>ثبت حیوان جدید</h1></div></div>
<div class="card"><form method="POST" action="{{ route('admin.pets.store') }}">@csrf@include('admin.pets._form')
<div class="actions"><button class="btn" type="submit">ثبت حیوان</button><a class="btn secondary" href="{{ route('admin.pets.index') }}">انصراف</a></div></form></div>
@endsection
