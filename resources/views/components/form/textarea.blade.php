@props(['name', 'value' => '', 'label' => null, 'error' => null, 'rows' => 3, 'maxlength' => null])
<x-form.field :label="$label" :for="$name" :error="$error">
<textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @if($maxlength) maxlength="{{ $maxlength }}" @endif {{ $attributes }}>{{ $value }}</textarea>
</x-form.field>
