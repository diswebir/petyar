<div class="dropdown" {{ $attributes }}>
<button type="button" class="btn secondary small" data-dropdown-btn aria-haspopup="menu">{{ $trigger ?? 'گزینه‌ها' }}</button>
<div class="dropdown-menu" role="menu" hidden>{{ $slot }}</div></div>
