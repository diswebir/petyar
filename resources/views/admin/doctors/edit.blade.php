@extends('layouts.app')
@section('title','ویرایش پزشک')
@section('content')
<div class="page-head"><div><h1>ویرایش {{ $doctor->user?->full_name }}</h1></div></div>
<div class="card"><form method="POST" action="{{ route('admin.doctors.update',$doctor) }}">@csrf @method('PUT')@include('admin.doctors._form')
<div class="actions"><button class="btn" type="submit">ذخیره تغییرات</button><a class="btn secondary" href="{{ route('admin.doctors.show',$doctor) }}">بازگشت</a></div></form></div>
@endsection
