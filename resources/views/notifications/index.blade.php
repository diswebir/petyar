@extends('layouts.app')
@section('title','اعلان‌های من')
@section('content')
<div class="page-head"><div><h1>اعلان‌های من</h1><div class="hint">اعلان‌های جدید ابتدا نمایش داده می‌شوند.</div></div>
<form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button class="btn secondary" type="submit">خوانده‌شدن همه</button></form></div>
<div class="card">
@forelse($notifications as $n)
<div class="notification-item {{ $n->read_at ? '' : 'unread' }}">
<div class="actions" style="justify-content:space-between"><strong>{{ $n->title }}</strong><span class="meta">{{ $n->created_at ? \App\Support\Jalali::formatFa($n->created_at, 'Y/m/d') . ' · ' . \App\Support\Fa::time($n->created_at->format('H:i')) : '' }}</span></div>
@if($n->body)<div>{{ $n->body }}</div>@endif
<div class="actions" style="margin-top:8px">
@if($n->action_url)<a class="btn secondary small" href="{{ $n->action_url }}">مشاهده</a>@endif
@if(!$n->read_at)<form method="POST" action="{{ route('notifications.read', $n) }}">@csrf<button class="btn small" type="submit">خواندم</button></form>@else<span class="badge completed">خوانده‌شده</span>@endif
</div></div>
@empty<x-empty-state title="اعلان جدیدی ندارید" hint="نوبت‌ها و رویدادهای مهم اینجا نمایش داده می‌شوند." />
@endforelse
{{ $notifications->links() }}
</div>
@endsection
