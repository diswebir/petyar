@props(['name' => 'file', 'label' => 'انتخاب فایل', 'accept' => '', 'hint' => 'PDF و تصاویر مجاز است؛ فایل روی سرور عمومی قرار نمی‌گیرد.'])
<div class="field"><label>{{ $label }}</label>
<div class="dropzone" data-dropzone tabindex="0">
<input type="file" name="{{ $name }}" hidden @if($accept) accept="{{ $accept }}" @endif {{ $attributes }}>
<div data-dropzone-name>{{ $hint }}</div>
<div class="meta">برای انتخاب، کلیک یا فایل را رها کنید</div></div></div>
