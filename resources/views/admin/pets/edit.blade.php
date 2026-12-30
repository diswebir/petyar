@extends('layouts.app')
@section('title','ویرایش حیوان')
@section('content')
<div class="page-head"><div><h1>ویرایش {{ $pet->name }}</h1></div></div>
<div class="card"><form method="POST" action="{{ route('admin.pets.update',$pet) }}">@csrf @method('PUT')@include('admin.pets._form')
<div class="actions"><button class="btn" type="submit">ذخیره تغییرات</button><a class="btn secondary" href="{{ route('admin.pets.show',$pet) }}">بازگشت</a></div></form></div>
@endsection
