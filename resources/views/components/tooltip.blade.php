@props(['text' => ''])
<span class="tooltip" data-tip="{{ $text }}" tabindex="0" {{ $attributes }}>{{ $slot }}</span>
