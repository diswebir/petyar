# P18 — Phase Dependencies

## فازهای پیش‌نیاز

- [P06](../P06-settings/PHASE_OVERVIEW.md) — تنظیمات مرکزی و برندینگ
- [P16](../P16-monitoring/PHASE_OVERVIEW.md) — مانیتورینگ و ممیزی

## وابستگی‌های تسکی درون فاز و بین فازها

| Task | Depends On |
|---|---|
| P18-T001 | P06-T001, P16-T001 |
| P18-T002 | P18-T001 |
| P18-T003 | P18-T001, P11-T005 |
| P18-T004 | P18-T003 |

## قواعد ترتیب اجرا

- هیچ تسکی پیش از COMPLETED شدن وابستگی‌هایش شروع نمی‌شود.
- اگر وابستگی مسدود (BLOCKED) است، تسک وابسته نیز BLOCKED می‌شود و علت ثبت می‌گردد.
- شروع فاز بعدی فقط با تکمیل Exit Criteria این فاز و ثبت `PHASE_COMPLETION_REPORT.md` مجاز است.
