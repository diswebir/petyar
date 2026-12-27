@props(['id', 'title' => ''])
<div class="drawer" id="{{ $id }}" data-overlay hidden role="dialog" aria-label="{{ $title }}">
<div class="modal-head"><strong>{{ $title }}</strong><button type="button" class="btn secondary small" data-overlay-close aria-label="بستن">×</button></div>
{{ $slot }}</div>
