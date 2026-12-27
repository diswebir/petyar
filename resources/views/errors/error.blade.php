@extends('layouts.guest')
@section('title','خطا')
@section('content')
<h1>خطا {{ \App\Support\Fa::digits($status ?? 500) }}</h1>
<p class="sub">{{ $userMessage ?? 'مشکلی پیش آمد.' }}</p>
@if(!empty($correlationId))<p class="meta">کد پیگیری: <span dir="ltr">{{ $correlationId }}</span></p>@endif
<a class="btn" href="/">بازگشت</a>
@endsection
