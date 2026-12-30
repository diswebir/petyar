@extends('layouts.guest')
@section('title','دسترسی ممنوع')
@section('content')<h1>⛔ دسترسی مجاز نیست</h1><p class="sub">{{ isset($exception) && $exception->getMessage() ? $exception->getMessage() : 'شما به این بخش دسترسی ندارید.' }}</p><a class="btn" href="/">بازگشت</a>@endsection
