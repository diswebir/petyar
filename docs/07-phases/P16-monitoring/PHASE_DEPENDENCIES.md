# P16 — Phase Dependencies

## فازهای پیش‌نیاز

- [P05](../P05-authentication/PHASE_OVERVIEW.md) — احراز هویت و مجوزدهی
- [P11](../P11-booking/PHASE_OVERVIEW.md) — موتور رزرواسیون
- [P12](../P12-medical-records/PHASE_OVERVIEW.md) — پرونده پزشکی

## وابستگی‌های تسکی درون فاز و بین فازها

| Task | Depends On |
|---|---|
| P16-T001 | P06-T004, P11-T008, P12-T002 |
| P16-T002 | P16-T001 |
| P16-T003 | P16-T002 |

## قواعد ترتیب اجرا

- هیچ تسکی پیش از COMPLETED شدن وابستگی‌هایش شروع نمی‌شود.
- اگر وابستگی مسدود (BLOCKED) است، تسک وابسته نیز BLOCKED می‌شود و علت ثبت می‌گردد.
- شروع فاز بعدی فقط با تکمیل Exit Criteria این فاز و ثبت `PHASE_COMPLETION_REPORT.md` مجاز است.
