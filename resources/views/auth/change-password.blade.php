@extends('layouts.app')
@section('title','تغییر رمز عبور')
@section('content')
<div class="page-head"><div><h1>تغییر رمز عبور</h1><div class="hint">رمز جدید باید حداقل ۸ حرف و شامل حرف و عدد باشد.</div></div></div>
<div class="card" style="max-width:520px">
<form method="POST" action="/change-password">
  @csrf
  <div class="field"><label>رمز عبور فعلی</label><input type="password" name="current_password" required></div>
  <div class="field"><label>رمز عبور جدید</label><input type="password" name="password" required></div>
  <div class="field"><label>تکرار رمز عبور جدید</label><input type="password" name="password_confirmation" required></div>
  <button class="btn" type="submit">ذخیره رمز جدید</button>
</form>
</div>
@endsection
