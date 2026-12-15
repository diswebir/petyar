# Web Installer Design

1 Welcome/version; 2 environment/extensions/permissions check; 3 DB credentials and connection test; 4 safe schema install with existing DB non-destructive guard; 5 owner-chosen admin credentials; 6 clinic/timezone config; 7 DB/storage/account verification; 8 lock installer and redirect login.

Controls: HTTPS, CSRF, one-time nonce, rate limit, safe failure/resume, no arbitrary SQL/file input, credentials never logged, installer state outside public root where possible. Test clean/repeated/interrupted install and verify no public access after lock. cPanel behavior unverified.
