# Authentication & Authorization

## Approved baseline
- Private panel; no public product site.
- OTP by SMS on each phone login selected; provider and delivery credentials not selected. SMS-auth implementation is BLOCKED until provider selection.
- Manager can directly invite/create customer account.
- Public registration form creates a pending request; no panel access until admin approval.
- Self-service reset currently out of scope; an admin may issue an expiring one-time reset link/code. Admin never sees or sets user plaintext password.
- Separate MFA is not required in v1.
- Admin panel requires IP allowlist. Actual allowed IPs configured privately at deployment and never stored in repository; include a safe lockout recovery path.
- RBAC is backend-enforced and deny-by-default; customer ownership and doctor-specific action scope are separate from login.

## Pending integration
Choose SMS provider, OTP policy (every login vs initial number verification), availability/cost and credential custody. Until then, do not claim working SMS login; keep SMS-dependent task BLOCKED. Numeric host details are captured in staging preflight.
