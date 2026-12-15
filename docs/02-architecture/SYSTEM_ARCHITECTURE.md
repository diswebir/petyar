# System Architecture (proposed)

## Choice
Modular monolith: one deployable PHP application plus relational DB. Shared hosting often cannot guarantee worker/queue services; microservices add operational burden without product value. Use explicit module/domain boundaries.

```text
Browser (fa-IR/RTL) -> HTTPS/web server (public entry only)
 -> Authentication + Policy/Ownership -> thin controllers
 -> Application services / Domain modules -> transactions/repositories
 -> MySQL/MariaDB InnoDB
 -> private storage and policy-checked download
cPanel Cron -> idempotent scheduled command/endpoint (if available)
```

## Layers
Presentation; application use cases; domain rules (state machine, availability, visit semantics); infrastructure (DB, file store, calendar, integrations, logs).

## Modules
Identity/access; clinic/settings; customers/assignments; pets; doctors; clinical; scheduling; booking; reporting; audit/monitoring; files; backup/integrations. Contracts in MODULE_ARCHITECTURE.md.

## Booking critical path
Validate user/ownership → begin DB transaction/acquire deterministic resource/date lock (implementation depends on exact engine/version) → re-read hours/exceptions and overlaps → include duration+break → enforce limits → create appointment with snapshots and integrity safeguard → commit. Map conflict to safe response. Concurrency test on actual selected DB, not mock only.

## Security/reliability
Public root only entry and built assets. Owner reports document-root/private path and HTTPS capabilities available; verify actual configuration in staging. Private storage outside document root; all downloads policy-checked. Public registration creates pending request until admin approval. Admin routes require private IP allowlist. SMS login waits for provider selection. Installer one-time lock. Logs redacted. Scheduled tasks idempotent/locked. Daily local DB+private-file backup retains seven copies; no external messaging.

## Deferred/rejected
Microservices, mandatory SPA/API, Redis and persistent worker are unjustified for cPanel constraint. Visit-triggered pseudo-cron is not a reliable scheduled job.

## Pending
SMS provider; exact staged PHP/MySQL minor versions/extensions/limits; verified document-root and private-storage configuration; DB locking strategy proven under concurrent load; legal retention approval. Retail/finance, appointment notifications, PDF/Excel/import and Telegram/Bale are out of v1 scope. See ADRs and OPEN_QUESTIONS.
