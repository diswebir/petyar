# PRD (Draft)

## Vision
سامانه خصوصی و قابل نگهداری برای اداره کلینیک دامپزشکی/پت‌شاپ فارسی‌زبان، با پرونده پزشکی معتبر، زمان‌بندی درست و رزرو قابل اتکا.

## Personas
مدیر عملیات/تنظیمات؛ پزشک ثبت‌کننده ویزیت؛ مشتری مدیریت‌کننده حیوان و نوبت خود.

## اصول
Private by default؛ backend authorization؛ مالکیت؛ تاریخچه append-only؛ no double booking؛ Jalali-first presentation/Gregorian persistence؛ RTL responsive؛ shared-host deployability؛ هیچ ادعای تست بدون evidence.

## جریان‌های اصلی
1. مدیر پزشک، hours، holidays و تنظیمات را تعریف کند.
2. مشتری با دعوت مدیر وارد شود یا درخواست ثبت‌نام عمومی بفرستد؛ تا تأیید مدیر دسترسی پنل ندارد. ورود موبایل/SMS در انتظار انتخاب provider است.
3. مشتری حیوان را ثبت/ویرایش کند؛ سقف unvisited اعمال شود.
4. مشتری slot از backend بگیرد و رزرو اتمیک انجام دهد.
5. پزشک همه سوابق کلینیک را ببیند اما encounter را فقط برای ویزیت مسئول خود ثبت کند؛ اصلاح پزشکی append-only است.
6. تکمیل ویزیت وضعیت visited را تغییر دهد؛ مدیر گزارش، activity و سلامت backup را بررسی کند.

## Scope و نیازمندی‌ها
محدوده در `../00-overview/PROJECT_SCOPE.md`; FR-001..027 در FUNCTIONAL_REQUIREMENTS.md; تصمیم‌ها در OPEN_QUESTIONS.md.

## Success
`../00-overview/PROJECT_GOALS.md`. SLO/ظرفیت پس از مشخصات هاست.
