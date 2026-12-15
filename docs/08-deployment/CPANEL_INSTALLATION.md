# cPanel Installation (planned)

Final end-user guide must be based on tested target. Expected no-SSH flow: create DB/user in cPanel; upload ZIP with File Manager; extract; configure public/private paths; run preflight installer over HTTPS; enter DB/admin/clinic details; install schema; lock installer; enable TLS; configure Cron if supported; verify login and backup. Never expose `.env`, logs, backups or uploads via public URL. Exact permissions/paths await host test.
