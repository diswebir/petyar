# Test Design — P05-T008

Status: NOT_RUN. Related: NFR-SEC.

## P05-T008-TEST-01 — permitted and denied client
Given admin request from allowed vs unlisted IP; when route is requested, then only allowlisted IP can reach admin content.
## P05-T008-TEST-02 — spoofed proxy header
Given untrusted client supplies X-Forwarded-For; when admin route is requested, then access is based only on trusted proxy chain and spoofing fails.
## P05-T008-TEST-03 — scope and recovery
Given customer/doctor requests and an admin lockout recovery flow; when each is exercised, then non-admin routes are unaffected and recovery is authenticated/audited.

Test in staging with actual proxy/network configuration before production enablement.
