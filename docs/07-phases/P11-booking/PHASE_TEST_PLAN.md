# طرح تست فاز `P11` — موتور رزرواسیون ضد تداخل (Booking Engine)

**شناسه فاز:** `P11` | **کل تست‌ها:** `42` | **وضعیت:** `NOT_RUN`

## ۱. تفکیک تست‌ها بر اساس نوع

| نوع تست | تعداد |
|---|---|
| `Concurrency` | `3` |
| `Database` | `3` |
| `Date Conversion` | `1` |
| `Feature` | `10` |
| `Integration` | `18` |
| `Permission` | `3` |
| `Unit` | `2` |
| `Validation` | `2` |
| **مجموع** | **`42`** |

## ۲. تست‌های اجباری مرجع (بخش ۲۳ `MASTER_PROMPT.md`)

- **`TEST-BOOKING-002`** در [`P11-T003`](./tests/P11-T003-TESTS.md): بررسی زمان استراحت بین دو ویزیت (30+10 دقیقه)
- **`TEST-BOOKING-001`** در [`P11-T004`](./tests/P11-T004-TESTS.md): جلوگیری از رزرو هم‌زمان یک زمان (Double Booking)

## ۳. فهرست فایل‌های تست فاز

| فایل تست | تسک | کل | Passed | Failed | Not Run | Blocked |
|---|---|---|---|---|---|---|
| [`P11-T001-TESTS.md`](./tests/P11-T001-TESTS.md) | `P11-T001` | `3` | `0` | `0` | `3` | `0` |
| [`P11-T002-TESTS.md`](./tests/P11-T002-TESTS.md) | `P11-T002` | `3` | `0` | `0` | `3` | `0` |
| [`P11-T003-TESTS.md`](./tests/P11-T003-TESTS.md) | `P11-T003` | `3` | `0` | `0` | `3` | `0` |
| [`P11-T004-TESTS.md`](./tests/P11-T004-TESTS.md) | `P11-T004` | `3` | `0` | `0` | `3` | `0` |
| [`P11-T005-TESTS.md`](./tests/P11-T005-TESTS.md) | `P11-T005` | `3` | `0` | `0` | `3` | `0` |
| [`P11-T006-TESTS.md`](./tests/P11-T006-TESTS.md) | `P11-T006` | `3` | `0` | `0` | `3` | `0` |
| [`P11-T007-TESTS.md`](./tests/P11-T007-TESTS.md) | `P11-T007` | `3` | `0` | `0` | `3` | `0` |
| [`P11-T008-TESTS.md`](./tests/P11-T008-TESTS.md) | `P11-T008` | `3` | `0` | `0` | `3` | `0` |
| [`P11-T009-TESTS.md`](./tests/P11-T009-TESTS.md) | `P11-T009` | `3` | `0` | `0` | `3` | `0` |
| [`P11-T010-TESTS.md`](./tests/P11-T010-TESTS.md) | `P11-T010` | `3` | `0` | `0` | `3` | `0` |
| [`P11-T011-TESTS.md`](./tests/P11-T011-TESTS.md) | `P11-T011` | `3` | `0` | `0` | `3` | `0` |
| [`P11-T012-TESTS.md`](./tests/P11-T012-TESTS.md) | `P11-T012` | `3` | `0` | `0` | `3` | `0` |
| [`P11-T013-TESTS.md`](./tests/P11-T013-TESTS.md) | `P11-T013` | `3` | `0` | `0` | `3` | `0` |
| [`P11-T014-TESTS.md`](./tests/P11-T014-TESTS.md) | `P11-T014` | `3` | `0` | `0` | `3` | `0` |

## ۴. قوانین اجرا

- هر تسک باید با چرخه `RED → GREEN → REFACTOR → VERIFY` پیاده‌سازی شود. هیچ تستی بدون اجرای واقعی و ثبت شواهد نباید `PASSED` ثبت شود.
- در پایان فاز، مجموعه تست‌های بازگشتی مرتبط در `docs/06-testing/REGRESSION_TESTS.md` نیز باید اجرا شوند.
