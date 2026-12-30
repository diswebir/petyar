@extends('layouts.app')
@section('title','امنیت حساب')
@section('content')
<div class="page-head"><div><h1>امنیت حساب</h1><div class="hint">رمز عبور را تغییر دهید؛ نشست‌های دیگر شما بلافاصله باطل می‌شوند.</div></div></div>
<div class="card" style="max-width:560px">
<form method="POST" action="{{ route('account.security.update') }}">
  @csrf
  <x-form.input type="password" name="current_password" label="رمز عبور فعلی" :error="$errors->first('current_password')" required />
  <x-form.input type="password" name="password" label="رمز عبور جدید" hint="حداقل ۸ حرف و شامل حرف و عدد؛ باید با رمز فعلی متفاوت باشد." :error="$errors->first('password')" required />
  <x-form.input type="password" name="password_confirmation" label="تکرار رمز عبور جدید" required />
  <button class="btn" type="submit">ذخیره رمز جدید</button>
</form>
</div>
@endsection
