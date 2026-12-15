# Technology Stack (owner-aligned proposal; staging gate remains)

| Layer | Proposal | Gate |
|---|---|---|
| Hosting | cPanel shared hosting | Owner reports PHP 8.2+ and Cron; other required features available, but record actual limits/settings in staging. |
| Backend | PHP 8.2+ with a supported Laravel release compatible with chosen PHP/DB | PHP minimum is now 8.2; exact framework release/dependencies are pinned only after composer compatibility review and staging proof. |
| DB | MySQL 8.x, InnoDB | Owner selected MySQL 8.x/InnoDB; record actual minor version and test transactional locking on host. |
| UI | Blade/server-rendered + progressively enhanced modular JS | No Node runtime on production host. |
| CSS/JS | Prebuilt/minified local assets | Build before ZIP; no production CDN dependency. |
| Calendar | Backend-authoritative availability; RTL/Jalali UI adapter | Client calendar never makes booking decision. |
| Jalali | Maintained licensed conversion library, pinned during implementation | Test leap years, short months, date-only and timezone boundaries. |
| Fonts/icons | Locally packaged Vazirmatn and licensed icon set | Verify license and include notices. |
| Tests | PHPUnit/framework-compatible; browser E2E outside production | Concurrency against real MySQL 8 engine. |
| Scheduler | cPanel Cron | Owner reports Cron can be enabled; copy/paste schedule is verified in staging. |
| PDF | Not in v1 | Persian PDF/Excel/import are currently out of scope; CSV is the approved report export. |
| Installer | Guarded web installer | Must be tested with File Manager/no SSH on target-like staging and actual cPanel before VERIFIED claim. |
| SMS | Adapter for phone OTP / one-time reset | Provider not selected; implementation of this integration remains BLOCKED. Do not store provider credentials in repo. |

## Known deployment facts
Single-clinic installation; PHP 8.2+ selectable; MySQL 8.x/InnoDB; cPanel Cron and required features reported available. Owner selected availability of Document Root, HTTPS, remaining cPanel features and staging, but exact limit values must be recorded during preflight. Real cPanel verification remains NOT_RUN.

## Compatibility and supply-chain gates
Record exact PHP, extensions, MySQL minor version, memory/time/upload/storage limits, document root, HTTPS and Cron in staging. Pin dependency versions/licenses; package runtime dependencies and compiled assets; no production runtime package downloads. Verify clean install and DB locking before release.
