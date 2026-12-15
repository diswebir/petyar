# Backup Module

Approved baseline: daily schedule via cPanel Cron; retain 7 copies; include database and private uploaded files; store locally outside public root; no Telegram/Bale delivery; require safe restore confirmation; restrict backup download to senior admin. Cron is reported available but must be exercised in staging. Exact storage capacity and PHP time/memory limits must be profiled.

Backup encryption/recovery key must be designed so key is never in archive/log/repository. A successful archive is not recovery: verify manifest/checksum and restore to isolated environment. Retention cleanup must never remove the latest valid copy. Owner-approved baseline retains operational logs 12 months and sensitive audit 24 months then archives; clinical record archive duration needs local legal review. Test corruption, full disk, interrupted run, encryption and restore.
