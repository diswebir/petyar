@props(['name', 'label' => null, 'error' => null, 'options' => [], 'selected' => null, 'placeholder' => 'انتخاب کنید…'])
<x-form.field :label="$label" :for="$name" :error="$error">
<select id="{{ $name }}" name="{{ $name }}" {{ $attributes }}><option value="">{{ $placeholder }}</option>
@foreach($options as $k => $v)<option value="{{ $k }}" {{ (string) $selected === (string) $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach
</select></x-form.field>
