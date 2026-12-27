@props(['tabs' => []])
<div data-tabs {{ $attributes }}>
<div class="tabs" role="tablist">@foreach($tabs as $i => $tab)<button type="button" class="tab-btn" role="tab" data-tab="{{ $tab['key'] ?? $i }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}">{{ $tab['label'] ?? $tab }}</button>@endforeach</div>
{{ $slot }}</div>
