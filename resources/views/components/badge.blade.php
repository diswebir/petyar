@props(['color' => 'gray'])
<span {{ $attributes->merge(['class' => 'badge']) }}@if($color !== 'gray') style="background:{{ $color === 'green' ? '#dcfce7;color:#166534' : ($color === 'red' ? '#fee2e2;color:#991b1b' : ($color === 'amber' ? '#fef3c7;color:#92400e' : ($color === 'blue' ? '#dbeafe;color:#1e40af' : ''))) }}" @endif>{{ $slot }}</span>
