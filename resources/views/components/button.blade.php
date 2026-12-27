@props(['href' => null, 'type' => 'button', 'variant' => 'primary', 'size' => 'md', 'disabled' => false, 'loading' => false])
@php($cls = 'btn ' . ($variant === 'primary' ? '' : $variant) . ($size === 'sm' ? ' small' : ($size === 'lg' ? ' lg' : '')))
@if($href)<a href="{{ $href }}" {{ $attributes->merge(['class' => $cls]) }}>@if($loading)<span class="spinner"></span>@endif{{ $slot }}</a>
@else<button type="{{ $type }}" {{ $attributes->merge(['class' => $cls]) }} @disabled($disabled || $loading) @if($loading) aria-busy="true" @endif>@if($loading)<span class="spinner"></span>@endif{{ $slot }}</button>@endif
