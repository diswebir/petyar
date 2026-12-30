@props(['label' => '', 'value' => '', 'hint' => null])
<div {{ $attributes->merge(['class' => 'stat kpi-card']) }}><div class="num">{{ $value }}</div><div class="lbl">{{ $label }}</div>@if($hint)<div class="meta">{{ $hint }}</div>@endif{{ $slot }}</div>
