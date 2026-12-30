<div class="field"><label>نام و نام خانوادگی *</label><input name="full_name" value="{{ old('full_name', $doctor->user->full_name ?? '') }}" required>@error('full_name')<div class="err">{{ $message }}</div>@enderror</div>
<div class="grid grid-2">
<div class="field"><label>شماره موبایل (شناسه ورود) *</label><input name="mobile" dir="ltr" style="text-align:left" value="{{ old('mobile', $doctor->user->mobile ?? '') }}" required>@error('mobile')<div class="err">{{ $message }}</div>@enderror</div>
<div class="field"><label>نام کاربری (اختیاری)</label><input name="username" dir="ltr" style="text-align:left" value="{{ old('username', $doctor->user->username ?? '') }}"></div>
</div>
<div class="grid grid-2">
<div class="field"><label>ایمیل (اختیاری)</label><input name="email" type="email" dir="ltr" style="text-align:left" value="{{ old('email', $doctor->user->email ?? '') }}"></div>
<div class="field"><label>کد نظام/مجوز (اختیاری)</label><input name="medical_code" value="{{ old('medical_code', $doctor->medical_code ?? '') }}"></div>
</div>
<div class="grid grid-2">
<div class="field"><label>تخصص</label><input name="specialty_fa" value="{{ old('specialty_fa', $doctor->specialty_fa ?? '') }}"></div>
<div class="field"><label>تلفن</label><input name="phone" dir="ltr" style="text-align:left" value="{{ old('phone', $doctor->phone ?? '') }}"></div>
</div>
<div class="field"><label>معرفی کوتاه</label><textarea name="bio" rows="3">{{ old('bio', $doctor->bio ?? '') }}</textarea></div>
@if(empty($doctor->id))
<div class="field"><label>رمز عبور اولیه *</label><input type="password" name="password" required autocomplete="new-password">@error('password')<div class="err">{{ $message }}</div>@enderror</div>
@else
<div class="field"><label>رمز عبور جدید (خالی = بدون تغییر)</label><input type="password" name="password" autocomplete="new-password"></div>
@endif
<label style="display:flex;gap:8px;align-items:center;font-weight:500"><input type="checkbox" name="is_active" value="1" style="width:auto" {{ old('is_active', $doctor->is_active ?? true) ? 'checked' : '' }}> حساب فعال باشد</label>
