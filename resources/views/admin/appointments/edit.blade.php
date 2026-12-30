@extends('layouts.app')
@section('title','تغییر وضعیت نوبت')
@section('content')
<div class="page-head"><div><h1>تغییر وضعیت نوبت</h1></div></div>
<div class="card"><form method="POST" action="{{ route('admin.appointments.update',$appointment) }}">@csrf @method('PUT')
<div class="field"><label>وضعیت جدید</label><select name="status">@foreach($statuses as $k=>$v)<option value="{{ $k }}" {{ $appointment->status===$k?'selected':'' }}>{{ $v }}</option>@endforeach</select></div>
<div class="actions"><button class="btn" type="submit">ذخیره</button><a class="btn secondary" href="{{ route('admin.appointments.show',$appointment) }}">بازگشت</a></div></form></div>
@endsection
