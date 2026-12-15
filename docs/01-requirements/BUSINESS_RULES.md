# Business Rules — Owner-aligned baseline

1. One clinic per installation; no cross-tenant functionality in v1.
2. Customer accounts may be invited directly by admin or request public registration; public requests remain inactive until admin approval.
3. Mobile/SMS authentication selected; SMS provider not chosen, so OTP integration cannot be completed yet.
4. Admin panel access is IP-restricted; actual allowlist values are configured privately at deployment, never committed. Document recovery path to prevent permanent lockout.
5. Active doctors can read clinic medical history; only doctor responsible for the visit/appointment may write the encounter.
6. Medical corrections append a linked correction event; preserve the original entry and its author/time. Customer may edit base pet details and view only released summary; one primary owner per pet. Transfer is audited.
7. A pet becomes Visited only after a valid visit is completed; appointment/confirmation alone is insufficient.
8. Maximum unvisited pets per customer defaults to 3; count and create in one transaction.
9. Availability is the intersection of clinic and doctor schedules minus holidays/leaves/exceptions and active occupied intervals, subject to limits/current time.
10. Appointment duration and post-visit buffer are snapshots; buffer is included after the visit in occupancy. Later configuration does not shift existing appointments.
11. Pending bookings reserve capacity for 30 minutes by default (configurable), then expire and release atomically.
12. Customer cancellation permitted until 24 hours before appointment. Later cancellation becomes a manager review request. No deposit or fee in v1.
13. Initial configurable booking limits: 1/day, 3/week, 3 active; minimum lead time 24h; future horizon 90 days. Admin may override only with audit event.
14. Recurrence uses Jalali calendar and clinic timezone; if day 30/31 does not exist, use last day of month; holiday occurrence is skipped. Every occurrence is validated independently and idempotently.
15. Appointment transitions follow role-checked state machine; actor/time/from/to/reason logged. Capacity release only via valid transaction.
16. Daily local backup, 7 retained copies, database + private files, Cron required; no Telegram/Bale. Backup download restricted to senior admin, restore requires renewed confirmation.
17. Operational logs retained 12 months; sensitive audit logs 24 months then archived. Medical records kept according to clinic/legal archive policy; local legal review required before release.
18. Default locale Persian, timezone Asia/Tehran, pet weight kg, CSV reporting. Import, Excel, PDF, routine appointment notifications and retail/financial operations out of v1 scope.
19. Exports apply same backend access scope as page. Logs redact passwords/tokens and unnecessary medical details.
20. Hard-delete of medical, appointment-event, audit and backup history is not allowed in ordinary UI; use archive/correction.
