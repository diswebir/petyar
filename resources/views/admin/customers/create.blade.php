@extends('layouts.app')
@section('title','مشتری جدید')
@section('content')
<div class="page-head"><div><h1>ثبت مشتری جدید</h1><div class="hint">با ثبت مشتری، حساب ورود او نیز ساخته می‌شود.</div></div></div>
<div class="card"><form method="POST" action="{{ route('admin.customers.store') }}">@csrf
@include('admin.customers._form', ['customer' => new \App\Models\Customer()])
<div class="actions"><button class="btn" type="submit">ثبت مشتری</button><a class="btn secondary" href="{{ route('admin.customers.index') }}">انصراف</a></div>
</form></div>
@endsection
