@extends('layouts.guest')
@section('title','ورود')
@section('content')
<h1>ورود به سامانه</h1>
<p class="sub">این سامانه خصوصی است و فقط با حساب کاربری کلینیک قابل دسترسی است.</p>
@if($errors->any())<div class="alert error">{{ $errors->first() }}</div>@endif
<form method="POST" action="/login">
  @csrf
  <div class="field">
    <label for="identifier">شماره موبایل یا نام کاربری</label>
    <input id="identifier" name="identifier" value="{{ old('identifier') }}" required autofocus autocomplete="username">
  </div>
  <div class="field">
    <label for="password">رمز عبور</label>
    <input id="password" type="password" name="password" required autocomplete="current-password">
  </div>
  <button class="btn" type="submit" style="width:100%;justify-content:center">ورود</button>
</form>
<p class="meta" style="margin-top:16px">حساب کاربری ندارید؟ ثبت‌نام آزاد در این سامانه وجود ندارد؛ با مدیر کلینیک تماس بگیرید.</p>
@endsection
