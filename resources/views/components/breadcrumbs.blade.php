@props(['items' => []])
<nav class="breadcrumbs" aria-label="مسیر صفحه">@foreach($items as $i => $item)
@if($i > 0) ‹ @endif
@if(!empty($item['url']))<a href="{{ $item['url'] }}">{{ $item['label'] }}</a>@else<span>{{ $item['label'] ?? $item }}</span>@endif
@endforeach</nav>
