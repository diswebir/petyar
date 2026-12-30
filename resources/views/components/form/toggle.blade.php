@props(['name', 'checked' => false, 'label' => '', 'switch' => true])
<label style="display:flex;gap:10px;align-items:center;font-weight:500;cursor:pointer">
<input type="checkbox" name="{{ $name }}" value="1" class="{{ $switch ? 'switch' : '' }}" role="{{ $switch ? 'switch' : null }}" aria-checked="{{ $checked ? 'true' : 'false' }}" @checked($checked) {{ $attributes }}> {{ $label ?: $slot }}</label>
