# Test Strategy

Layers: unit domain rules/state/calendar/formulas; DB integration/constraints/transactions; feature auth and workflows; concurrency against actual selected DB engine with separate connections; browser E2E across three roles; security IDOR/download/export/upload/secret-redaction; release clean-install/upgrade/backup/restore.

TDD requires executable test before behavior and baseline RED, followed by GREEN/refactor/regression. Record exact environment, command, outcome and evidence. Markdown scenario is not executable evidence. Synthetic data only. No PHI in development.

Gates: no critical security, booking, data-loss or restore failure at release. Migrations fresh/upgrade; cPanel test separately labelled actual vs simulation.
