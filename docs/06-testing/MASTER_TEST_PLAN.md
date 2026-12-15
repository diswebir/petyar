# Master Test Plan

| Area | Required coverage | Gate |
|---|---|---|
| Auth/registration | anonymous, role mismatch, IDOR, admin invite, public pending request/approval, OTP, IP allowlist/proxy spoofing, reset link | zero unauthorized success; pending signup denied; SMS tests await provider |
| Pets | validation, cap, visit-derived state, upload privacy | no cap bypass/data leak |
| Medical | append/correct, author, completion, file scope | preserve history |
| Scheduling | split shift, leave, holiday, edges, timezone | exact slots |
| Booking | conflict, adjacency, break, concurrency, state, limits, expiry, recurrence | one winner, consistent DB |
| Calendar | Jalali leap/year boundary and local time | exact round trip |
| Reports | metric formula/date filter/scope/CSV injection/UTF-8 | matches source and permission |
| Logs | secret/PHI redaction and retention | no sensitive leakage |
| Backup | corruption, encryption, retention, interrupted/full-disk failure, restore | local archive remains safe; isolated restore verified |
| Installer | clean/existing DB/interruption/re-run/lock/missing extension | no SSH/destructive overwrite |
| UX | RTL, keyboard, responsive, loading/empty/error/denied | primary flow usable |

Task cases are in paired task test docs; none run.

Detailed FR acceptance scenarios: `REQUIREMENT_TEST_CATALOG.md` (all NOT_RUN).
