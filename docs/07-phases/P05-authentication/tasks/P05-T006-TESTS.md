# Test Design — P05-T006

Status: NOT_RUN. Related: FR-001, NFR-SEC.

## P05-T006-TEST-01 — pending signup is blocked
Given a public customer registration request; when it is submitted, then the request is pending and login/private routes are denied.

## P05-T006-TEST-02 — admin approval and rejection
Given a pending request; when authorized admin approves/rejects, then status and audit event persist; non-admin direct request is denied.

## P05-T006-TEST-03 — duplicate/replay
Given a pending/approved normalized phone; when duplicate or replayed form is submitted, then no duplicate active account is created and response does not reveal account-sensitive details.

Executable tests must be added after stack approval; these scenarios are design only.
