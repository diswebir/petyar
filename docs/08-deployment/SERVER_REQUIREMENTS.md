# Server Requirements — owner-reported capabilities, not yet verified

## Owner-reported
- Shared cPanel hosting.
- PHP choices include 7.4–8.5; owner selected PHP 8.2+ as available/usable for this project.
- MySQL 8.x with InnoDB selected.
- cPanel Cron available.
- Owner selected that Document Root/public-private storage capability, HTTPS, remaining hosting features and staging are available.

These are stakeholder-provided answers, not independently measured runtime evidence. Record exact values during preflight and staging verification.

| Item | Reported/target | Evidence status |
|---|---|---|
| PHP | 8.2+ selectable | Owner-reported; exact active version NOT_VERIFIED |
| Required PHP extensions | Framework/dependency dependent | Not inventoried |
| DB engine | MySQL 8.x / InnoDB | Owner-reported; exact minor version NOT_VERIFIED |
| Document root/private storage | Capability reported available | Actual path/permissions NOT_VERIFIED |
| Cron | Available | Schedule invocation NOT_VERIFIED |
| Memory/time/upload limits | Not provided | NOT_VERIFIED |
| HTTPS | Capability reported available | Certificate/domain NOT_VERIFIED |
| Private storage/backup capacity | Not provided | NOT_VERIFIED |
| Staging | Capability reported available | Environment details NOT_VERIFIED |

Do not claim cPanel compatibility VERIFIED until a clean installation, real login, Cron execution, upload/download protection and backup/restore have been exercised on target cPanel. Exact provider limits need not block the plan, but they gate release proof and backup sizing.
