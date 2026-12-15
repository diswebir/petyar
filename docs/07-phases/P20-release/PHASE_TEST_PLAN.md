# طرح تست فاز `P20` — نصب‌کننده تحت وب و انتشار نهایی (Installer & Production Release)

**شناسه فاز:** `P20` | **کل تست‌ها:** `30` | **وضعیت:** `NOT_RUN`

## ۱. تفکیک تست‌ها بر اساس نوع

| نوع تست | تعداد |
|---|---|
| `Acceptance` | `5` |
| `Database` | `1` |
| `End-to-End` | `1` |
| `Feature` | `6` |
| `Installation` | `4` |
| `Integration` | `1` |
| `Restore` | `3` |
| `Security` | `7` |
| `Unit` | `1` |
| `Validation` | `1` |
| **مجموع** | **`30`** |

## ۲. تست‌های اجباری مرجع (بخش ۲۳ `MASTER_PROMPT.md`)

- **`TEST-INSTALL-001`** در [`P20-T007`](./tests/P20-T007-TESTS.md): نصب محصول بدون ابزار خط فرمان روی محیط پاک سازگار cPanel

## ۳. فهرست فایل‌های تست فاز

| فایل تست | تسک | کل | Passed | Failed | Not Run | Blocked |
|---|---|---|---|---|---|---|
| [`P20-T001-TESTS.md`](./tests/P20-T001-TESTS.md) | `P20-T001` | `3` | `0` | `0` | `3` | `0` |
| [`P20-T002-TESTS.md`](./tests/P20-T002-TESTS.md) | `P20-T002` | `3` | `0` | `0` | `3` | `0` |
| [`P20-T003-TESTS.md`](./tests/P20-T003-TESTS.md) | `P20-T003` | `3` | `0` | `0` | `3` | `0` |
| [`P20-T004-TESTS.md`](./tests/P20-T004-TESTS.md) | `P20-T004` | `3` | `0` | `0` | `3` | `0` |
| [`P20-T005-TESTS.md`](./tests/P20-T005-TESTS.md) | `P20-T005` | `3` | `0` | `0` | `3` | `0` |
| [`P20-T006-TESTS.md`](./tests/P20-T006-TESTS.md) | `P20-T006` | `3` | `0` | `0` | `3` | `0` |
| [`P20-T007-TESTS.md`](./tests/P20-T007-TESTS.md) | `P20-T007` | `3` | `0` | `0` | `3` | `0` |
| [`P20-T008-TESTS.md`](./tests/P20-T008-TESTS.md) | `P20-T008` | `3` | `0` | `0` | `3` | `0` |
| [`P20-T009-TESTS.md`](./tests/P20-T009-TESTS.md) | `P20-T009` | `3` | `0` | `0` | `3` | `0` |
| [`P20-T010-TESTS.md`](./tests/P20-T010-TESTS.md) | `P20-T010` | `3` | `0` | `0` | `3` | `0` |

## ۴. قوانین اجرا

- هر تسک باید با چرخه `RED → GREEN → REFACTOR → VERIFY` پیاده‌سازی شود. هیچ تستی بدون اجرای واقعی و ثبت شواهد نباید `PASSED` ثبت شود.
- در پایان فاز، مجموعه تست‌های بازگشتی مرتبط در `docs/06-testing/REGRESSION_TESTS.md` نیز باید اجرا شوند.
