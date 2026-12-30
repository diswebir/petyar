@extends('layouts.app')
@section('title','رکورد پزشکی')
@section('content')
<div class="page-head"><div><h1>رکورد پزشکی {{ $medicalRecord->pet?->name }}</h1></div></div>
<div class="card"><dl class="dl">
<dt>تاریخ ثبت</dt><dd>{{ $medicalRecord->recorded_at ? \App\Support\Jalali::formatFa($medicalRecord->recorded_at) . ' · ' . \App\Support\Fa::time($medicalRecord->recorded_at->format('H:i')) : '—' }}</dd>
<dt>حیوان / مشتری</dt><dd>{{ $medicalRecord->pet?->name }} · {{ $medicalRecord->pet?->customer?->full_name }}</dd>
<dt>علائم</dt><dd>{{ $medicalRecord->chief_complaint ?: '—' }}</dd>
<dt>تشخیص</dt><dd>{{ $medicalRecord->diagnosis ?: '—' }}</dd>
<dt>درمان</dt><dd>{{ $medicalRecord->treatment ?: '—' }}</dd>
<dt>یادداشت</dt><dd>{{ $medicalRecord->notes ?: '—' }}</dd>
</dl></div>
@endsection
