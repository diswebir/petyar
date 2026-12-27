@extends('layouts.app')
@section('title','رکورد پزشکی')
@section('content')
<div class="page-head"><div><h1>رکورد پزشکی {{ $medicalRecord->pet?->name }}</h1></div></div>
<div class="card"><dl class="dl">
<dt>تاریخ و ساعت ثبت</dt><dd>{{ $medicalRecord->recorded_at ? \App\Support\Jalali::formatFa($medicalRecord->recorded_at,'Y/m/d') . ' · ' . \App\Support\Fa::time($medicalRecord->recorded_at->format('H:i')) : '—' }}</dd>
<dt>حیوان</dt><dd><a href="{{ route('admin.pets.show',$medicalRecord->pet) }}">{{ $medicalRecord->pet?->name }}</a> · مشتری: {{ $medicalRecord->pet?->customer?->full_name }}</dd>
<dt>پزشک</dt><dd>{{ $medicalRecord->doctor?->user?->full_name }}</dd>
<dt>علائم / علت مراجعه</dt><dd>{{ $medicalRecord->chief_complaint ?: '—' }}</dd>
<dt>تشخیص</dt><dd>{{ $medicalRecord->diagnosis ?: '—' }}</dd>
<dt>درمان / نسخه</dt><dd>{{ $medicalRecord->treatment ?: '—' }}</dd>
<dt>یادداشت پزشک</dt><dd>{{ $medicalRecord->notes ?: '—' }}</dd>
</dl></div>
@endsection
