@props(['status'])
@php($labels = \App\Models\Appointment::STATUS_LABELS)
<span class="badge {{ $status }}">{{ $labels[$status] ?? $status }}</span>
