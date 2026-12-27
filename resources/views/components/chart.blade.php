@props(['config' => [], 'height' => 240])
<div class="chart-box" style="min-height:{{ $height }}px">
@if(empty($config))<x-empty-state title="داده‌ای برای نمودار وجود ندارد" />
@else<canvas data-chart="{{ e(json_encode($config, JSON_UNESCAPED_UNICODE)) }}" aria-label="نمودار"></canvas>@endif
</div>
