# P06 — Phase Dependencies

## فازهای پیش‌نیاز

- [P04](../P04-foundation/PHASE_OVERVIEW.md) — پایه پروژه و اثبات نصب
- [P05](../P05-authentication/PHASE_OVERVIEW.md) — احراز هویت و مجوزدهی

## وابستگی‌های تسکی درون فاز و بین فازها

| Task | Depends On |
|---|---|
| P06-T001 | P04-T007, P05-T004 |
| P06-T002 | P06-T001 |
| P06-T003 | P06-T002 |
| P06-T004 | P06-T001 |

## قواعد ترتیب اجرا

- هیچ تسکی پیش از COMPLETED شدن وابستگی‌هایش شروع نمی‌شود.
- اگر وابستگی مسدود (BLOCKED) است، تسک وابسته نیز BLOCKED می‌شود و علت ثبت می‌گردد.
- شروع فاز بعدی فقط با تکمیل Exit Criteria این فاز و ثبت `PHASE_COMPLETION_REPORT.md` مجاز است.
