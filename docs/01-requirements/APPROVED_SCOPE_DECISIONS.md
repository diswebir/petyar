# Approved Scope Decisions / Deviations from Master Requirements

The original requirement catalog remains intact for traceability. The owner answered clarifications and selected these v1 scope cuts; excluded items are not considered missing implementation for v1, but should remain visible for a possible later release.

| ID | Original capability | Owner-approved v1 treatment | Affected requirement/tasks |
|---|---|---|---|
| SD-01 | Pet-shop sales, stock, POS, payments, accounting | Excluded from v1; one-clinic clinical management only | PROJECT_SCOPE; no dedicated tasks |
| SD-02 | Excel/PDF, import | Excluded from v1; CSV export only | FR-026; P17-T004 is OUT_OF_SCOPE |
| SD-03 | Appointment notifications by email/SMS | Excluded from v1; SMS is needed only for login/one-time reset, provider TBD | FR-008/FR-014/FR-027; P11-T008 remains for pending expiry, notification sub-scope is excluded |
| SD-04 | Telegram/Bale backup delivery | Not wanted; local backup only | FR-027; P18-T006 OUT_OF_SCOPE |
| SD-05 | Multi-clinic / multi-tenant SaaS | One clinic per install | Architecture and data model |
| SD-06 | Public customer self-registration | Public registration request is allowed but account remains inactive until manager approval; direct manager invitations also supported | Authentication / customer provisioning |
| SD-07 | General doctor read vs medical write | Active doctors can view clinic-wide medical history; encounter write is limited to treating doctor/appointment | Permission matrix / medical module |

## Test applicability
- PDF, Excel, import and Telegram/Bale delivery test cases are `NOT_APPLICABLE` for v1; preserve them only as future-release candidates.
- CSV export, backup encryption/integrity/local retention/restore and SMS authentication remain in scope.
- The SMS provider is not chosen; SMS-dependent tasks cannot be marked complete until the provider exists.

## Governance
Any reinstatement of an excluded feature requires owner approval, revised task/test scope and a new release target. Do not silently implement excluded scope.
