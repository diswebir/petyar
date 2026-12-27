@props(['id' => 'confirmModal', 'title' => 'آیا مطمئن هستید؟', 'text' => 'این عملیات قابل بازگشت نیست.', 'confirmText' => 'بله، ادامه'])
<div class="modal-backdrop" id="{{ $id }}" data-overlay hidden>
<div class="modal-box" role="dialog" aria-modal="true" aria-label="{{ $title }}">
<div class="modal-head"><strong>{{ $title }}</strong><button type="button" class="btn secondary small" data-overlay-close>×</button></div>
<div class="modal-body"><p>{{ $text }}</p><div class="actions"><button type="button" class="btn danger" id="{{ $id }}Ok">{{ $confirmText }}</button><button type="button" class="btn secondary" data-overlay-close>انصراف</button></div></div></div></div>
