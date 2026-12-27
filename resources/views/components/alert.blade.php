@props(['type' => 'info', 'dismissible' => true])
<div {{ $attributes->merge(['class' => 'alert ' . $type, 'role' => 'alert']) }}>@if($dismissible)<button type="button" class="close" onclick="this.parentElement.remove()" aria-label="بستن">×</button>@endif{{ $slot }}</div>
