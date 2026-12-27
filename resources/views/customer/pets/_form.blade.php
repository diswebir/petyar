<div class="grid grid-2">
<div class="field"><label>نام حیوان *</label><input name="name" value="{{ old('name', $pet->name ?? '') }}" required>@error('name')<div class="err">{{ $message }}</div>@enderror</div>
<div class="field"><label>نوع</label><select name="pet_type_id"><option value="">—</option>@foreach($types as $t)<option value="{{ $t->id }}" {{ (string)old('pet_type_id', $pet->pet_type_id ?? '')===(string)$t->id?'selected':'' }}>{{ $t->name_fa }}</option>@endforeach</select></div>
</div>
<div class="grid grid-3">
<div class="field"><label>نژاد</label><input name="breed" value="{{ old('breed', $pet->breed ?? '') }}"></div>
<div class="field"><label>جنسیت</label><select name="gender"><option value="">نامشخص</option><option value="male" {{ old('gender', $pet->gender ?? '')==='male'?'selected':'' }}>نر</option><option value="female" {{ old('gender', $pet->gender ?? '')==='female'?'selected':'' }}>ماده</option><option value="unknown" {{ old('gender', $pet->gender ?? '')==='unknown'?'selected':'' }}>نامشخص</option></select></div>
<div class="field"><label>تاریخ تولد</label><input type="date" name="birth_date" value="{{ old('birth_date', isset($pet->birth_date) && $pet->birth_date ? $pet->birth_date->format('Y-m-d') : '') }}"></div>
</div>
<div class="field"><label>رنگ</label><input name="color" value="{{ old('color', $pet->color ?? '') }}"></div>
<div class="field"><label>توضیحات درباره حیوان</label><textarea name="description" rows="3">{{ old('description', $pet->description ?? '') }}</textarea></div>
