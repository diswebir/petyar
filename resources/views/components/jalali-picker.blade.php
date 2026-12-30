@props(['name', 'value' => '', 'label' => 'تاریخ'])
<div class="field" data-jalali-picker>
<label>{{ $label }}</label>
<input type="text" data-jalali-text dir="ltr" style="text-align:left" placeholder="1405/09/24" value="">
<input type="date" name="{{ $name }}" data-jalali-hidden value="{{ $value }}" {{ $attributes }}>
<div class="meta" data-jalali-display></div>
</div>
