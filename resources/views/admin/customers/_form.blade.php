<div class="grid grid-2">
  <div class="field"><label>نام *</label><input name="first_name" value="{{ old('first_name', $customer->first_name ?? '') }}" required>@error('first_name')<div class="err">{{ $message }}</div>@enderror</div>
  <div class="field"><label>نام خانوادگی *</label><input name="last_name" value="{{ old('last_name', $customer->last_name ?? '') }}" required>@error('last_name')<div class="err">{{ $message }}</div>@enderror</div>
</div>
<div class="grid grid-2">
  <div class="field"><label>شماره موبایل (شناسه ورود) *</label><input name="mobile" dir="ltr" style="text-align:left" value="{{ old('mobile', $customer->user->mobile ?? '') }}" required placeholder="09123456789">@error('mobile')<div class="err">{{ $message }}</div>@enderror</div>
  <div class="field"><label>تلفن دوم</label><input name="phone_secondary" dir="ltr" style="text-align:left" value="{{ old('phone_secondary', $customer->phone_secondary ?? '') }}"></div>
</div>
<div class="grid grid-2">
  <div class="field"><label>نام کاربری (اختیاری)</label><input name="username" dir="ltr" style="text-align:left" value="{{ old('username', $customer->user->username ?? '') }}">@error('username')<div class="err">{{ $message }}</div>@enderror</div>
  <div class="field"><label>ایمیل (اختیاری)</label><input name="email" type="email" dir="ltr" style="text-align:left" value="{{ old('email', $customer->user->email ?? '') }}">@error('email')<div class="err">{{ $message }}</div>@enderror</div>
</div>
<div class="grid grid-2">
  <div class="field"><label>کد ملی (اختیاری)</label><input name="national_code" dir="ltr" style="text-align:left" maxlength="15" value="{{ old('national_code', $customer->national_code ?? '') }}"></div>
  <div class="field"><label>پزشک اختصاصی</label><select name="preferred_doctor_id"><option value="">— بدون پزشک اختصاصی —</option>@foreach($doctors as $d)<option value="{{ $d->id }}" {{ (string) old('preferred_doctor_id', $customer->preferred_doctor_id ?? '') === (string) $d->id ? 'selected' : '' }}>{{ $d->user?->full_name }}{{ $d->specialty_fa ? ' · '.$d->specialty_fa : '' }}</option>@endforeach</select></div>
</div>
@if(empty($customer->id))
<div class="field"><label>رمز عبور اولیه حساب مشتری *</label><input type="password" name="password" required autocomplete="new-password">@error('password')<div class="err">{{ $message }}</div>@enderror<div class="meta">مشتری در اولین ورود مجبور به تغییر رمز خواهد شد.</div></div>
@else
<div class="field"><label>رمز عبور جدید (خالی = بدون تغییر)</label><input type="password" name="password" autocomplete="new-password">@error('password')<div class="err">{{ $message }}</div>@enderror</div>
@endif
<div class="field"><label>نشانی</label><textarea name="address" rows="2">{{ old('address', $customer->address ?? '') }}</textarea></div>
<div class="field"><label>یادداشت مدیریتی (خصوصی، پزشک و مشتری نمی‌بینند)</label><textarea name="notes" rows="3">{{ old('notes', $customer->notes ?? '') }}</textarea></div>
