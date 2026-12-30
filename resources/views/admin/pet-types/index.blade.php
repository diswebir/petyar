@extends('layouts.app')
@section('title','انواع حیوان')
@section('content')
<div class="page-head"><div><h1>انواع حیوان</h1></div></div>
<div class="card"><h2>افزودن نوع جدید</h2><form method="POST" action="{{ route('admin.pet-types.store') }}" class="searchbar">@csrf<input name="name_fa" required placeholder="مثلاً: سگ، گربه، پرنده…"><button class="btn" type="submit">افزودن</button></form></div>
<div class="card"><div class="table-wrap"><table><tr><th>نام</th><th>تعداد حیوان</th><th>فعال</th><th>ذخیره</th></tr>
@foreach($types as $t)<tr><form method="POST" action="{{ route('admin.pet-types.update',$t) }}">@csrf @method('PUT')
<td><input name="name_fa" value="{{ $t->name_fa }}" required></td><td>{{ \App\Support\Fa::digits($t->pets_count) }}</td>
<td><input type="checkbox" name="is_active" value="1" style="width:auto" {{ $t->is_active ? 'checked' : '' }}></td>
<td><button class="btn secondary small" type="submit">ذخیره</button></td></form></tr>@endforeach</table></div></div>
@endsection
