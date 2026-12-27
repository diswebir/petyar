@props(['title' => 'موردی یافت نشد', 'hint' => null])
<div class="empty" {{ $attributes }}><div style="font-size:15px;font-weight:700;color:var(--ink)">{{ $title }}</div>@if($hint)<div class="meta">{{ $hint }}</div>@endif{{ $slot }}</div>
