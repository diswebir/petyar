@props(['pet'])
<div {{ $attributes->merge(['class' => 'pet-card ' . (!empty($pet->last_visited_at) || ($pet->appointments->contains(fn($a) => $a->status === 'completed') ?? false) ? 'visited' : 'unvisited')]) }}>
<div style="font-size:19px;font-weight:800">{{ $pet->name }}</div>
<div class="meta">{{ $pet->type?->name_fa }} {{ $pet->breed }} · {{ method_exists($pet, 'genderFa') ? $pet->genderFa() : '' }}</div>
{{ $slot }}</div>
