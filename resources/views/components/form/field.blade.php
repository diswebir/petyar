@props(['label' => '', 'for' => null, 'hint' => null, 'error' => null, 'required' => false])
<div class="field">
@if($label)<label @if($for) for="{{ $for }}" @endif>{{ $label }}@if($required) * @endif</label>@endif
{{ $slot }}
@if($hint)<div class="meta">{{ $hint }}</div>@endif
@if($error)<div class="err" role="alert">{{ $error }}</div>@endif
</div>
