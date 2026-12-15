# Product Acceptance Criteria (Draft)

- AC01: private route/data unavailable without auth; allowlisted login/assets/guarded installer only.
- AC02: every read/write/download/export applies backend role and ownership policy.
- AC03: conflicting parallel active booking requests produce at most one committed winner; full occupancy interval checked.
- AC04: configuration changes do not silently alter existing appointment snapshots.
- AC05: completed visit alone sets visited; unvisited cap transactional.
- AC06: Jalali/Gregorian/timezone round-trip preserves intended local date.
- AC07: medical correction preserves author/time/history.
- AC08: reports separate booking and completed visits with published formulas.
- AC09: logs have no secret or unnecessary clinical text.
- AC10: backup integrity and isolated restore evidenced.
- AC11: installer cannot be reused after successful install; existing data never overwritten without explicit safe process.
- AC12: RTL responsive primary flows and loading/empty/error/access-denied states checked.
- AC13: actual cPanel VERIFIED only after actual cPanel installation test.
- AC14: unrun/blocked tests and limitations explicitly reported.
