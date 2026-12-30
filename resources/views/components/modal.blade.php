@props(['id', 'title' => '', 'size' => 'md'])
<div class="modal-backdrop" id="{{ $id }}" data-overlay hidden>
<div class="modal-box {{ $size }}" role="dialog" aria-modal="true" aria-label="{{ $title }}">
<div class="modal-head"><strong>{{ $title }}</strong><button type="button" class="btn secondary small" data-overlay-close aria-label="بستن">×</button></div>
<div class="modal-body">{{ $slot }}</div></div></div>
