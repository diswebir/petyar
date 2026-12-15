# Proposed Project Structure

```text
app/ (framework modular domain/application/infrastructure)
config/ bootstrap/ database/migrations/ resources/views+assets/
public/ (entry point and compiled public assets only)
storage/ (private uploads, logs, backups; outside public root if host permits)
tests/ (unit, integration, feature, concurrency, installer)
docs/ (planning and operations; not public production content)
dist/ (generated release artifact; ignore unless release policy specifies)
```
Exact paths adapt to approved framework. Never package `.env`, private files, logs, tests, source maps or development-only tooling into public root.
