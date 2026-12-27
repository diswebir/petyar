@extends('layouts.app')
@section('title','ویرایش مشتری')
@section('content')
<div class="page-head"><div><h1>ویرایش مشتری: {{ $customer->full_name }}</h1></div></div>
<div class="card"><form method="POST" action="{{ route('admin.customers.update',$customer) }}">@csrf @method('PUT')
@include('admin.customers._form', ['customer' => $customer])
<div class="actions"><button class="btn" type="submit">ذخیره تغییرات</button><a class="btn secondary" href="{{ route('admin.customers.show',$customer) }}">بازگشت</a></div>
</form></div>
@endsection
