<div class="card" id="documents">
<h2>📁 مدارک خصوصی حیوان</h2>
<p class="hint">فایل‌ها در فضای خصوصی سرور نگه‌داری می‌شوند و فقط با لینک امن دانلود می‌شوند. عکس/شناسنامه/بیمه نیز از همین بخش بارگذاری می‌شود.</p>
@include('files.upload-form', ['ownerType' => 'pet', 'ownerId' => $pet->id, 'category' => 'passport'])
@if($pet->relationsLoaded('files') && $pet->files->isNotEmpty())
<div class="grid cols-3" style="margin-top:14px">
@foreach($pet->files as $f)
<div class="card" style="margin:0">
<div style="font-weight:700;overflow-wrap:anywhere">{{ $f->original_name }}</div>
<div class="meta">{{ $f->extension }} · {{ \App\Support\Fa::digits($f->size_bytes) }} بایت · {{ $f->created_at ? \App\Support\Jalali::formatFa($f->created_at, 'Y/m/d') : '' }}</div>
<a class="btn secondary small" href="{{ $f->downloadUrl() }}">دانلود امن</a>
</div>
@endforeach
</div>
@endif
</div>
