# Master Task List

Task plans. Every item has an individual task and test-design file; two tasks are owner-approved OUT_OF_SCOPE for v1.

| Task ID | Task | Requirements | Status |
|---|---|---|---|
| P00-T001 | Inventory and baseline requirements | NFR/cross-cutting | NOT_STARTED |
| P00-T002 | Resolve critical operating assumptions | NFR/cross-cutting | NOT_STARTED |
| P00-T003 | Assess hosting and deployment constraints | NFR/cross-cutting | NOT_STARTED |
| P00-T004 | Create risk register and success measures | NFR/cross-cutting | NOT_STARTED |
| P00-T005 | Approve discovery baseline | NFR/cross-cutting | NOT_STARTED |
| P01-T001 | Produce product requirements baseline | NFR/cross-cutting | NOT_STARTED |
| P01-T002 | Select deployment-compatible technology baseline | NFR/cross-cutting | NOT_STARTED |
| P01-T003 | Define modular monolith boundaries | NFR/cross-cutting | NOT_STARTED |
| P01-T004 | Define authentication and authorization model | NFR/cross-cutting | NOT_STARTED |
| P01-T005 | Record architecture decisions and threat model | NFR/cross-cutting | NOT_STARTED |
| P02-T001 | Model identity, roles and permissions | NFR/cross-cutting | NOT_STARTED |
| P02-T002 | Model customers, pets and ownership | NFR/cross-cutting | NOT_STARTED |
| P02-T003 | Model clinical records and visits | NFR/cross-cutting | NOT_STARTED |
| P02-T004 | Model availability, appointments and recurrence | NFR/cross-cutting | NOT_STARTED |
| P02-T005 | Model settings, audit, files and backups | NFR/cross-cutting | NOT_STARTED |
| P02-T006 | Define constraints, indexes and migrations | NFR/cross-cutting | NOT_STARTED |
| P03-T001 | Define Persian RTL design tokens and typography | NFR/cross-cutting | NOT_STARTED |
| P03-T002 | Define shared component and state library | NFR/cross-cutting | NOT_STARTED |
| P03-T003 | Create admin sitemap and workflows | NFR/cross-cutting | NOT_STARTED |
| P03-T004 | Create doctor sitemap and workflows | NFR/cross-cutting | NOT_STARTED |
| P03-T005 | Create customer sitemap and workflows | NFR/cross-cutting | NOT_STARTED |
| P03-T006 | Specify page-level acceptance and accessibility | NFR/cross-cutting | NOT_STARTED |
| P04-T001 | Prove minimum hosting runtime assumptions | NFR/cross-cutting | NOT_STARTED |
| P04-T002 | Create application skeleton and environment configuration | NFR/cross-cutting | NOT_STARTED |
| P04-T003 | Establish migrations, seed policy and test harness | NFR/cross-cutting | NOT_STARTED |
| P04-T004 | Build production asset pipeline for prebuilt assets | NFR/cross-cutting | NOT_STARTED |
| P04-T005 | Prototype clean cPanel installation path | NFR/cross-cutting | NOT_STARTED |
| P05-T001 | Implement private-by-default routing | NFR/cross-cutting | NOT_STARTED |
| P05-T002 | Implement secure login, logout and session lifecycle | NFR/cross-cutting | NOT_STARTED |
| P05-T003 | Implement role and permission enforcement | NFR/cross-cutting | NOT_STARTED |
| P05-T004 | Implement account recovery and login throttling | NFR/cross-cutting | NOT_STARTED |
| P05-T005 | Verify cross-role and record ownership isolation | NFR/cross-cutting | NOT_STARTED |
| P05-T006 | Implement customer registration requests and administrator approval | FR-001, NFR-SEC | NOT_STARTED |
| P05-T007 | Implement phone/SMS OTP authentication adapter | NFR-SEC | BLOCKED (SMS provider TBD) |
| P05-T008 | Enforce administrator IP allowlist with lockout recovery | NFR-SEC | NOT_STARTED |
| P06-T001 | Implement typed settings registry and access controls | FR-008, FR-009 | NOT_STARTED |
| P06-T002 | Implement clinic profile and timezone configuration | FR-008, FR-009 | NOT_STARTED |
| P06-T003 | Implement branding and white-label assets | FR-008, FR-009 | NOT_STARTED |
| P06-T004 | Implement settings change audit trail | FR-008, FR-009 | NOT_STARTED |
| P06-T005 | Verify settings behavior and cache invalidation | FR-008, FR-009 | NOT_STARTED |
| P07-T001 | Create customer records and unique internal identifiers | FR-001, FR-007 | NOT_STARTED |
| P07-T002 | Build customer search, filters and pagination | FR-001, FR-007 | NOT_STARTED |
| P07-T003 | Build customer profile and related-record view | FR-001, FR-007 | NOT_STARTED |
| P07-T004 | Implement customer archive and change history | FR-001, FR-007 | NOT_STARTED |
| P07-T005 | Implement doctor assignment history | FR-001, FR-007 | NOT_STARTED |
| P08-T001 | Implement configurable pet types and breeds | FR-002, FR-023, FR-025 | NOT_STARTED |
| P08-T002 | Create pet profile and ownership enforcement | FR-002, FR-023, FR-025 | NOT_STARTED |
| P08-T003 | Implement pet image upload and private document access | FR-002, FR-023, FR-025 | NOT_STARTED |
| P08-T004 | Implement unvisited-pet cap and visit-derived status | FR-002, FR-023, FR-025 | NOT_STARTED |
| P08-T005 | Implement pet identity, insurance and expiry tracking | FR-002, FR-023, FR-025 | NOT_STARTED |
| P08-T006 | Build pet profile and medical timeline shell | FR-002, FR-023, FR-025 | NOT_STARTED |
| P09-T001 | Create doctor accounts and professional profiles | FR-006 | NOT_STARTED |
| P09-T002 | Implement doctor assignment and authorized caseload | FR-006 | NOT_STARTED |
| P09-T003 | Implement doctor availability preferences | FR-006 | NOT_STARTED |
| P09-T004 | Build doctor directory and status administration | FR-006 | NOT_STARTED |
| P10-T001 | Implement clinic weekly schedules and split shifts | FR-010, FR-011, FR-012, FR-019, FR-020 | NOT_STARTED |
| P10-T002 | Implement doctor schedules and clinic-bound validation | FR-010, FR-011, FR-012, FR-019, FR-020 | NOT_STARTED |
| P10-T003 | Implement holidays, leave and calendar exceptions | FR-010, FR-011, FR-012, FR-019, FR-020 | NOT_STARTED |
| P10-T004 | Implement timezone-safe Gregorian storage and Jalali display | FR-010, FR-011, FR-012, FR-019, FR-020 | NOT_STARTED |
| P10-T005 | Implement availability engine | FR-010, FR-011, FR-012, FR-019, FR-020 | NOT_STARTED |
| P10-T006 | Build doctor/admin calendar views | FR-010, FR-011, FR-012, FR-019, FR-020 | NOT_STARTED |
| P11-T001 | Define appointment state machine and transition rules | FR-013, FR-014, FR-015, FR-016, FR-017, FR-018 | NOT_STARTED |
| P11-T002 | Implement slot conflict domain service | FR-013, FR-014, FR-015, FR-016, FR-017, FR-018 | NOT_STARTED |
| P11-T003 | Implement transactional booking and concurrency control | FR-013, FR-014, FR-015, FR-016, FR-017, FR-018 | NOT_STARTED |
| P11-T004 | Implement booking limits and lead-time rules | FR-013, FR-014, FR-015, FR-016, FR-017, FR-018 | NOT_STARTED |
| P11-T005 | Implement customer and staff appointment creation | FR-013, FR-014, FR-015, FR-016, FR-017, FR-018 | NOT_STARTED |
| P11-T006 | Implement confirmation, rejection, cancellation and no-show | FR-013, FR-014, FR-015, FR-016, FR-017, FR-018 | NOT_STARTED |
| P11-T007 | Implement recurrence generation and exception handling | FR-013, FR-014, FR-015, FR-016, FR-017, FR-018 | NOT_STARTED |
| P11-T008 | Implement pending expiry policy; defer appointment notifications | FR-013, FR-014, FR-015, FR-016, FR-017, FR-018 | NOT_STARTED |
| P12-T001 | Implement immutable visit completion event | FR-003 | NOT_STARTED |
| P12-T002 | Implement medical record entries and clinical history | FR-003 | NOT_STARTED |
| P12-T003 | Implement diagnoses, allergies and vaccination records | FR-003 | NOT_STARTED |
| P12-T004 | Implement recommendations and follow-up dates | FR-003 | NOT_STARTED |
| P12-T005 | Implement secure medical document attachment | FR-003 | NOT_STARTED |
| P12-T006 | Verify clinical auditability and non-destructive edits | FR-003 | NOT_STARTED |
| P13-T001 | Build doctor dashboard and today queue | NFR/cross-cutting | NOT_STARTED |
| P13-T002 | Build appointment detail and workflow actions | NFR/cross-cutting | NOT_STARTED |
| P13-T003 | Build doctor medical encounter workflow | NFR/cross-cutting | NOT_STARTED |
| P13-T004 | Build doctor schedule and performance views | NFR/cross-cutting | NOT_STARTED |
| P14-T001 | Build customer dashboard | FR-021, FR-022, FR-024 | NOT_STARTED |
| P14-T002 | Build owned-pet cards and visited/unvisited distinction | FR-021, FR-022, FR-024 | NOT_STARTED |
| P14-T003 | Build add-pet modal and validation flow | FR-021, FR-022, FR-024 | NOT_STARTED |
| P14-T004 | Build booking discovery and appointment management | FR-021, FR-022, FR-024 | NOT_STARTED |
| P14-T005 | Build customer medical history and documents view | FR-021, FR-022, FR-024 | NOT_STARTED |
| P15-T001 | Define dashboard metric formulas and sources | FR-004 | NOT_STARTED |
| P15-T002 | Build KPI cards and date filters | FR-004 | NOT_STARTED |
| P15-T003 | Build visit trends and operational charts | FR-004 | NOT_STARTED |
| P15-T004 | Build clinic-wide calendar and doctor comparison | FR-004 | NOT_STARTED |
| P16-T001 | Implement structured activity and audit event model | FR-005 | NOT_STARTED |
| P16-T002 | Implement authentication and system event logging | FR-005 | NOT_STARTED |
| P16-T003 | Build filtered activity explorer | FR-005 | NOT_STARTED |
| P16-T004 | Implement retention, archive and access controls | FR-005 | NOT_STARTED |
| P17-T001 | Define report catalog, formulas and permissions | FR-026 | NOT_STARTED |
| P17-T002 | Implement paginated searchable report queries | FR-026 | NOT_STARTED |
| P17-T003 | Implement UTF-8 Persian-safe CSV export | FR-026 | NOT_STARTED |
| P17-T004 | Implement printable/PDF report output evaluation | FR-026 | OUT_OF_SCOPE (v1) |
| P17-T005 | Build report dashboard visualizations | FR-026 | NOT_STARTED |
| P18-T001 | Implement backup configuration and run records | FR-027 | NOT_STARTED |
| P18-T002 | Implement consistent database backup and integrity verification | FR-027 | NOT_STARTED |
| P18-T003 | Implement encrypted file/database backup bundle | FR-027 | NOT_STARTED |
| P18-T004 | Implement retention and safe local cleanup | FR-027 | NOT_STARTED |
| P18-T005 | Implement cPanel Cron-compatible scheduler | FR-027 | NOT_STARTED |
| P18-T006 | Implement optional Telegram/Bale delivery adapter | FR-027 | OUT_OF_SCOPE (v1) |
| P18-T007 | Implement restore workflow and disaster-recovery test | FR-027 | NOT_STARTED |
| P19-T001 | Execute authorization and privacy regression suite | NFR/cross-cutting | NOT_STARTED |
| P19-T002 | Execute booking concurrency, boundary and recurrence suite | NFR/cross-cutting | NOT_STARTED |
| P19-T003 | Execute Jalali, timezone and year-boundary suite | NFR/cross-cutting | NOT_STARTED |
| P19-T004 | Execute responsive, accessibility and browser QA | NFR/cross-cutting | NOT_STARTED |
| P19-T005 | Run performance, database and security review | NFR/cross-cutting | NOT_STARTED |
| P19-T006 | Run full regression and resolve release blockers | NFR/cross-cutting | NOT_STARTED |
| P20-T001 | Implement guarded web installer preflight | NFR/cross-cutting | NOT_STARTED |
| P20-T002 | Implement safe database setup and administrator bootstrap | NFR/cross-cutting | NOT_STARTED |
| P20-T003 | Lock installer and verify clean-install lifecycle | NFR/cross-cutting | NOT_STARTED |
| P20-T004 | Build production package and file manifest | NFR/cross-cutting | NOT_STARTED |
| P20-T005 | Verify installation and restore on target-like clean environment | NFR/cross-cutting | NOT_STARTED |
| P20-T006 | Prepare release docs and readiness report | NFR/cross-cutting | NOT_STARTED |

Total atomic task IDs planned: 116; 114 in scope for v1 (P05-T007 BLOCKED until SMS provider selection) and 2 OUT_OF_SCOPE by owner decision. Not a completion count.
