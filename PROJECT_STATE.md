# Project State

## Information
- Project: Petyar Veterinary Clinic & Pet Shop
- Version: planning baseline 1.0 (not product release)
- Last updated: 2026-12-15 UTC
- Mode: PLAN
- Branch: `arena/3f70b207-petyar` (active)
- Plan status: owner answers incorporated; plan baseline complete; no implementation authorization
- Architecture: PHP modular monolith, conditional on staging verification

## Progress
- Phases planned: 21 (P00–P20)
- Atomic task IDs planned: 116; in-scope v1 tasks: 114 (one SMS task BLOCKED pending provider); OUT_OF_SCOPE v1: 2; implementation tasks completed: 0
- Planning progress: baseline and owner Q&A recorded
- Implementation progress: 0%
- Current task: maintain PLAN; wait for an explicit future MODE=IMPLEMENT request

## Owner decisions recorded
Single-clinic installation; no sales/inventory/POS/payments in v1; cPanel with PHP 8.2+, MySQL 8.x/InnoDB, Cron and required hosting features available; public customer signup as an approval request plus direct admin invitations; phone/SMS login (provider TBD); admin-only IP restriction; active doctors can view clinic history but only treating doctor writes encounter; append-only medical corrections; Pending holds 30 minutes; cancellation up to 24h and late request to manager; no deposit/penalty; booking limits daily=1, weekly=3, active=3, lead=24h, horizon=90 days, configurable; Jalali recurrence, short-month day rolls to last day, holiday skipped; unvisited cap=3; local daily backup, 7 copies, DB+private files, Cron, no messenger; Persian/Asia-Tehran/kg/CSV; retention baseline operational logs 12mo, sensitive audit 24mo, medical records per archive/legal policy.

Full record: `docs/00-overview/OWNER_DECISIONS.md`.

## Tests
- Executable tests: 0; executed: 0; passed: 0; failed: 0.
- Task-level scenario templates: 348; requirement-specific planned scenarios: 41; 7 are NOT_APPLICABLE for approved scope exclusions; 382 in-scope design scenarios remain, all design-only.

## Remaining technical dependencies
- Choose SMS provider; until then SMS authentication/reset integration is BLOCKED.
- During staging, record exact PHP/MySQL versions, extensions, limits, document-root/HTTPS/Cron/storage behavior; no actual cPanel verification yet.
- Add admin IP allowlist safely at deployment (do not commit real IPs); verify lockout recovery.
- Obtain local legal/privacy review of retention policy before release.

## Repository reality
Documentation/planning only. No product code, executable test suite, installer, cPanel verification, backup restore test or ZIP release exists. The owner asked to complete PLAN only; do not start implementation.

## Next action
Remain in PLAN. If the owner later explicitly authorizes implementation, resume with approved P04/P05 prerequisites and keep SMS-dependent work blocked until the provider is selected.
