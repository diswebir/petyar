@extends('layouts.guest')
@section('title','خطای داخلی')
@section('content')
<h1>⚠️ خطای داخلی سرور</h1>
<p class="sub">مشکلی در سامانه رخ داد. اگر خطا تکرار شد، کد پیگیری زیر را به پشتیبانی بدهید.</p>
<p class="meta">کد پیگیری: <span dir="ltr">{{ $correlationId ?? ('ERR-' . strtoupper(substr(md5(($exception->getMessage() ?? 'error') . ($exception->getFile() ?? '') . ($exception->getLine() ?? '')), 0, 8))) }}</span></p>
<a class="btn" href="/">بازگشت</a>
@endsection
