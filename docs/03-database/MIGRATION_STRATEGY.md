# Migration Strategy

Versioned deterministic migrations; safe fresh install, repeat run, interrupted run, upgrade and rollback policy. Installer acquires lock and never drops existing data automatically. Back up before production migration; document non-reversible data changes. Seed only minimum system roles/catalogs, no forced demo customer/pet. Test upgrades and restore against isolated DB. Exact framework conventions depend on stack approval.
