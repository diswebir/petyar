@props(['ownerType' => null, 'ownerId' => null, 'category' => 'medical'])
<form method="POST" action="{{ route('files.store') }}" enctype="multipart/form-data">
@csrf
<input type="hidden" name="owner_type" value="{{ $ownerType }}">
<input type="hidden" name="owner_id" value="{{ $ownerId }}">
<input type="hidden" name="category" value="{{ $category }}">
<x-form.file name="file" label="بارگذاری مدرک خصوصی" accept=".pdf,.jpg,.jpeg,.png,.webp,.txt,.csv,.docx,.xlsx" />
<button class="btn" type="submit">بارگذاری امن</button>
</form>
