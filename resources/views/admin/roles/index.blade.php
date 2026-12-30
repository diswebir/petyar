@extends('layouts.app')
@section('title','نقش‌ها و مجوزها')
@section('content')
<div class="page-head"><div><h1>نقش‌ها و ماتریس مجوزها</h1><div class="hint">مجوزهای نقش «مدیر سیستم» (مشاهده/ویرایش/پیکربندی نقش‌ها) قفل هستند و قابل حذف نیستند. نقش سیستمی حذف نمی‌شود.</div></div></div>

<div class="card">
<h2>ساخت نقش سفارشی</h2>
<form method="POST" action="{{ route('admin.roles.store') }}">
@csrf
<div class="grid cols-3">
<x-form.input name="name_fa" label="نام نقش (فارسی)" :error="$errors->first('name_fa')" required />
<x-form.input name="slug" label="شناسه انگلیسی نقش" hint="مانند: receptionist" dir="ltr" :error="$errors->first('slug')" required />
<x-form.input name="description" label="توضیح (اختیاری)" />
</div>
<button class="btn" type="submit">ساخت نقش</button>
</form>
</div>

@foreach($roles as $role)
<div class="card">
<div class="actions" style="justify-content:space-between">
<strong>{{ $role->name_fa }} <span class="meta" dir="ltr">({{ $role->slug }})</span></strong>
<span class="meta">{{ \App\Support\Fa::digits($role->users_count) }} کاربر</span>
@if($role->is_system)<span class="badge">نقش سیستمی</span>@endif
</div>
<form method="POST" action="{{ route('admin.roles.update', $role) }}" style="margin-top:12px">
@csrf @method('PUT')
<div class="grid cols-2">
<x-form.input name="name_fa" label="نام نقش" :value="$role->name_fa" required />
<x-form.input name="description" label="توضیح (اختیاری)" :value="$role->description" />
</div>
<fieldset style="border:1px solid var(--line);border-radius:10px;padding:12px;margin:10px 0">
<legend style="padding:0 6px;font-weight:700">مجوزهای نقش</legend>
@foreach($permissions as $module => $perms)
<div style="margin-bottom:8px"><strong class="meta">{{ $module }}</strong>
<div style="display:flex;flex-wrap:wrap;gap:6px 14px;margin-top:4px">
@foreach($perms as $perm)
@php($locked = $role->slug === 'admin' && in_array($perm->slug, ['roles.view','roles.edit','roles.configure'], true))
<label style="display:flex;gap:6px;align-items:center;font-weight:500;cursor:pointer">
<input type="checkbox" name="permissions[]" value="{{ $perm->id }}" @checked($role->permissions->contains('id', $perm->id)) @disabled($locked)>
{{ $perm->name_fa }} <span class="meta" dir="ltr">{{ $perm->slug }}</span>@if($locked) 🔒@endif
</label>
@endforeach
</div></div>
@endforeach
</fieldset>
<div class="actions">
<button class="btn small" type="submit">ذخیره تغییرات نقش</button>
@if(!$role->is_system)
<button class="btn danger small" type="submit" form="delete-role-{{ $role->id }}">حذف نقش</button>
@endif
</div>
</form>
@if(!$role->is_system)
<form id="delete-role-{{ $role->id }}" method="POST" action="{{ route('admin.roles.destroy', $role) }}" data-confirm="این نقش حذف شود؟">@csrf @method('DELETE')</form>
@endif
</div>
@endforeach
@endsection
