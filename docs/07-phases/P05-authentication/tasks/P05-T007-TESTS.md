# Test Design — P05-T007

Status: BLOCKED for provider integration; scenarios NOT_RUN. Related: NFR-SEC.

## P05-T007-TEST-01 — valid one-time code
Given an approved account and active code; when verified, then one authenticated session is created and code is consumed.
## P05-T007-TEST-02 — invalid, expired, replayed, throttled
Given invalid/expired/used code or excessive attempts; when verified, then no session is created and rate limit applies.
## P05-T007-TEST-03 — pending account/provider failure
Given pending registration or provider outage; when login is attempted, then access is denied safely and no OTP/secret is logged.

Use provider mock for unit/feature tests; real sandbox check remains BLOCKED until provider selection.
