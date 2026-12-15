# P07 — Phase Dependencies

## فازهای پیش‌نیاز

- [P05](../P05-authentication/PHASE_OVERVIEW.md) — احراز هویت و مجوزدهی
- [P06](../P06-settings/PHASE_OVERVIEW.md) — تنظیمات مرکزی و برندینگ

## وابستگی‌های تسکی درون فاز و بین فازها

| Task | Depends On |
|---|---|
| P07-T001 | P06-T004 |
| P07-T002 | P07-T001 |
| P07-T003 | P07-T002 |
| P07-T004 | P07-T003 |

## قواعد ترتیب اجرا

- هیچ تسکی پیش از COMPLETED شدن وابستگی‌هایش شروع نمی‌شود.
- اگر وابستگی مسدود (BLOCKED) است، تسک وابسته نیز BLOCKED می‌شود و علت ثبت می‌گردد.
- شروع فاز بعدی فقط با تکمیل Exit Criteria این فاز و ثبت `PHASE_COMPLETION_REPORT.md` مجاز است.
