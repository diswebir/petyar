@props(['message' => '', 'type' => 'success'])
<div data-toast-root {{ $attributes->merge(['class' => 'toast', 'role' => 'status', 'aria-live' => 'polite']) }}>{{ $message ?: $slot }}</div>
