# P09 — Phase Dependencies

## فازهای پیش‌نیاز

- [P05](../P05-authentication/PHASE_OVERVIEW.md) — احراز هویت و مجوزدهی
- [P07](../P07-customers/PHASE_OVERVIEW.md) — مدیریت مشتریان

## وابستگی‌های تسکی درون فاز و بین فازها

| Task | Depends On |
|---|---|
| P09-T001 | P07-T004 |
| P09-T002 | P09-T001, P05-T003 |
| P09-T003 | P09-T002 |
| P09-T004 | P09-T003 |

## قواعد ترتیب اجرا

- هیچ تسکی پیش از COMPLETED شدن وابستگی‌هایش شروع نمی‌شود.
- اگر وابستگی مسدود (BLOCKED) است، تسک وابسته نیز BLOCKED می‌شود و علت ثبت می‌گردد.
- شروع فاز بعدی فقط با تکمیل Exit Criteria این فاز و ثبت `PHASE_COMPLETION_REPORT.md` مجاز است.
