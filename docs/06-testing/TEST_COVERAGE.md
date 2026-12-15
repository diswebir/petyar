# Test Coverage — پوشش تست و ردیابی

## 1. خلاصه پوشش طراحی‌شده

- کل تسک‌های اتمیک: **190**
- کل تست‌های طراحی‌شده: **240**
- هر FR حداقل دارای تسک و تست مرتبط است (نگاه کنید به `docs/01-requirements/REQUIREMENTS_TRACEABILITY.md`).

## 2. پوشش هر نیازمندی (FR → تست‌ها)

| FR | تست‌های کلیدی |
|---|---|
| FR-001 | TEST-CUST-001..007 |
| FR-002 | TEST-PET-003، TEST-PET-004، TEST-PET-007..010، TEST-PET-013 |
| FR-003 | TEST-MED-001..010 |
| FR-004 | TEST-DASH-001..006 |
| FR-005 | TEST-LOG-001..009 |
| FR-006 | TEST-DOCTOR-001..005 |
| FR-007 | TEST-DOCTOR-004، TEST-DOCTOR-006، TEST-PERM-001 |
| FR-008 | TEST-SET-001..005 |
| FR-009 | TEST-WL-001..003 |
| FR-010 | TEST-SCHED-001..005، TEST-SCHED-010 |
| FR-011 | TEST-SCHED-006..009، TEST-SCHED-011..013 |
| FR-012 | TEST-AVAIL-001..007، TEST-BOOKING-002، TEST-BOOKING-005 |
| FR-013 | TEST-BOOKING-001، TEST-BOOKING-004، TEST-BOOKING-006..009 |
| FR-014 | TEST-BOOKING-007..009، TEST-BOOKING-012، TEST-BOOKING-017..021 |
| FR-015 | TEST-BOOKING-010، TEST-BOOKING-013، TEST-BOOKING-022..025، TEST-LOG-001B |
| FR-016 | TEST-BOOKING-011، TEST-BOOKING-022..025 |
| FR-017 | TEST-RECUR-001..005 |
| FR-018 | TEST-BOOKING-014، TEST-BOOKING-019..021، TEST-BOOKING-016 |
| FR-019 | TEST-CAL-001..011 |
| FR-020 | TEST-CALENDAR-001..005، TEST-UI-002..004 |
| FR-021 | TEST-CP-001 |
| FR-022 | TEST-CP-002..004 |
| FR-023 | TEST-PET-001، TEST-PET-002، TEST-PET-011، TEST-PET-012، TEST-PET-014، TEST-CP-002..004 |
| FR-024 | TEST-PET-005، TEST-PET-006، TEST-PET-015..017 |
| FR-025 | TEST-INS-001..002، TEST-PET-013 |
| FR-026 | TEST-RPT-001..009 |
| FR-027 | TEST-BACKUP-000..008، TEST-RESTORE-001..002، TEST-NOTIFY-001..003 |

## 3. پوشش تست‌های اجباری Master Prompt

| تست اجباری | تعریف‌شده در | وضعیت فعلی |
|---|---|---|
| TEST-BOOKING-001 | P11-T006 | NOT_RUN (در PLAN) |
| TEST-BOOKING-002 | P11-T003 | NOT_RUN (وابسته به Q-21) |
| TEST-PET-001 | P08-T009، P14-T004 | NOT_RUN |
| TEST-PET-002 | P08-T010، P12-T005 | NOT_RUN |
| TEST-CALENDAR-001 | P10-T001 | NOT_RUN |
| TEST-AUTH-001 | P05-T002 | NOT_RUN |
| TEST-INSTALL-001 | P20-T006 | NOT_RUN |
| TEST-RESTORE-001 | P18-T005 | NOT_RUN |

## 4. پوشش وضعیت‌های منفی/مرزی
- Negative tests برای Validation/Authorization/Concurrency در هر فاز تعریف شده‌اند.
- حالت‌های مرزی تاریخ شمسی، سقف‌ها، تداخل و گذارهای نامعتبر وضعیت پوشش داده شده‌اند.

## 5. رویه اعتبارسنجی Traceability

پیش از IMPLEMENT، اسکریپت `docs/06-testing/verify_traceability.py` ممکن است برای بررسی خودکار موارد زیر استفاده شود:
1. همه تسک‌ها شناسه پیوسته دارند و همه وابستگی‌ها موجودند.
2. همه تست‌های ارجاع‌شده در مستندات در فایل‌های `tests/` تعریف شده‌اند.
3. هر FR حداقل یک تسک و یک تست دارد.
4. هیچ جدول/نیازمندی بدون پوشش نیست.

> این اسکریپت در پایان PLAN ساخته و اجرا شد: `python3 docs/06-testing/verify_traceability.py` → tasks=190، tests=240، FR coverage=27/27، errors=0. در IMPLEMENT نیز پس از هر تغییر در تسک‌ها/تست‌ها باید دوباره اجرا شود.
