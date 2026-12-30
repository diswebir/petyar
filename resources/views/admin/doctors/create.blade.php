@extends('layouts.app')
@section('title','پزشک جدید')
@section('content')
<div class="page-head"><div><h1>ثبت پزشک جدید</h1></div></div>
<div class="card"><form method="POST" action="{{ route('admin.doctors.store') }}">@csrf@include('admin.doctors._form', ['doctor' => new \App\Models\Doctor()])
<div class="actions"><button class="btn" type="submit">ثبت پزشک</button><a class="btn secondary" href="{{ route('admin.doctors.index') }}">انصراف</a></div></form></div>
@endsection
