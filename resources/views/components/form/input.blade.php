@props(['name', 'type' => 'text', 'value' => '', 'label' => null, 'error' => null, 'hint' => null, 'required' => false, 'dir' => null])
@php($isLtr = $dir ?? (in_array($type, ['email','tel','number','time','date'], true) || str_contains($name, 'mobile') ? 'ltr' : null))
<x-form.field :label="$label" :for="$name" :error="$error" :hint="$hint" :required="$required">
@if($type === 'password')
<div style="position:relative"><input id="{{ $name }}" name="{{ $name }}" type="password" value="{{ $value }}" {{ $attributes }}>
<button type="button" class="btn secondary small" style="position:absolute;inset-inline-end:6px;top:6px" onclick="const i=document.getElementById('{{ $name }}');i.type=i.type==='password'?'text':'password'">نمایش</button></div>
@else<input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $value }}" @if($isLtr) dir="{{ $isLtr }}" style="text-align:left" @endif {{ $attributes }}>@endif
</x-form.field>
