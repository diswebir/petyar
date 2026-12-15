# Requirement Test Catalog — Design Only

Status of every case: **NOT_RUN**. These are executable-test specifications to implement after stack approval, not evidence of a pass. Synthetic data only.

| Test ID | Related FR | Given / When / Then (acceptance scenario) |
|---|---|---|
| TC-FR01-01 | FR-001 | Given two customers and an unauthenticated actor, when customer search is requested directly, then no private result is returned. |
| TC-FR01-02 | FR-001 | Given an existing customer with pets/appointments, when archived, then history remains queryable to authorized admin and no cascading deletes occur. |
| TC-FR02-01 | FR-002 | Given customer A's pet, when customer B substitutes its ID in read/edit, then access is denied and no row changes. |
| TC-FR02-02 | FR-002 | Given breed belongs to another type, when submitted, then backend rejects it. |
| TC-FR03-01 | FR-003 | Given existing medical entries, when a new visit entry is added, then prior entry, author and timestamp remain unchanged. |
| TC-FR03-02 | FR-003 | Given a correction, when saved, then it links to original and audit identifies correcting actor; original is retained. |
| TC-FR04-01 | FR-004 | Given one appointment and zero completed visits, when dashboard metrics load, then booking count is one and completed visit count is zero. |
| TC-FR04-02 | FR-004 | Given each supported date filter, when KPI query runs, then records at inclusive/exclusive boundaries follow documented timezone rules. |
| TC-FR05-01 | FR-005 | Given login failure and clinical-note update, when logs are inspected, then no password, token or full note appears. |
| TC-FR05-02 | FR-005 | Given filters for actor/module/date/target, when applied together, then only matching authorized events are returned. |
| TC-FR06-01 | FR-006 | Given inactive doctor with future appointment, when deactivated, then historical data remains and future-booking policy is applied without silent deletion. |
| TC-FR07-01 | FR-007 | Given customer reassigned from doctor A to B, when assignments are viewed, then effective history, actor and time are retained and B access follows policy. |
| TC-FR08-01 | FR-008 | Given a malformed setting value or insufficient role, when saved, then server rejects it and existing value remains. |
| TC-FR09-01 | FR-009 | Given new logo/name/color settings, when each role panel renders, then consistent branding appears and private asset paths are not public. |
| TC-FR10-01 | FR-010 | Given two clinic intervals that overlap or end before start, when saved, then validation rejects them; valid split shifts are preserved. |
| TC-FR11-01 | FR-011 | Given doctor hours beyond clinic hours, when saved, then reject or require explicit exception according to approved policy. |
| TC-FR12-01 | FR-012 | Given clinic/doctor hours, leave, holiday, active appointment and break, when availability is calculated, then only exact valid slots are returned server-side. |
| TC-FR13-01 | FR-013 | Given one free 10:00 slot and two parallel requests for it, when both transact against the target DB, then exactly one active booking commits; loser receives SLOT_TAKEN and DB remains consistent. |
| TC-FR13-02 | FR-013 | Given a 10:00–10:30 visit with a 10-minute post-visit buffer, when a request begins at 10:30, then it is rejected; 10:40 may pass if all other constraints hold. |
| TC-FR14-01 | FR-014 | Given customer A attempts to book customer B's pet, when submitted by valid customer login, then server rejects with no appointment row. |
| TC-FR15-01 | FR-015 | Given each legal and illegal transition, when requested by roles allowed/disallowed, then only legal authorized transitions persist with from/to/actor event. |
| TC-FR16-01 | FR-016 | Given a cancellable booking and cancellation reason, when authorized doctor cancels, then reason is recorded and capacity releases once; a repeated cancel is idempotent/rejected. |
| TC-FR17-01 | FR-017 | Given recurring dates intersect holidays and a conflicting slot, when series is generated, then each occurrence follows chosen holiday policy and conflict is not silently booked. |
| TC-FR17-02 | FR-017 | Given edit-one vs edit-future vs cancel-series, when applied, then only specified occurrences change and past history remains. |
| TC-FR18-01 | FR-018 | Given customer at daily/weekly/active limit and each status category, when a new booking is attempted, then backend inclusion policy is enforced. |
| TC-FR18-02 | FR-018 | Given appointment inside minimum lead time or beyond horizon, when requested directly, then server rejects even if UI was bypassed. |
| TC-FR19-01 | FR-019 | Given doctor-scoped role and another doctor's appointment, when calendar details are requested by guessed ID, then unauthorized patient data is not returned. |
| TC-FR20-01 | FR-020 | Given Jalali dates at Esfand/Nowruz and leap-year boundaries, when converted to Gregorian storage and back, then same intended local date displays. |
| TC-FR20-02 | FR-020 | Given birthday date-only, when stored/retrieved across timezone conversion, then calendar day never shifts. |
| TC-FR21-01 | FR-021 | Given customer A/B with different pets and upcoming visits, when A dashboard loads, then only A's counts/events appear. |
| TC-FR22-01 | FR-022 | Given visited and unvisited pets, when cards render, then status is conveyed with text and icon, not color alone. |
| TC-FR23-01 | FR-023 | Given limit 3 and three unvisited pets, when fourth is submitted, then server rejects; after a completed visit, one new pet may be added. |
| TC-FR23-02 | FR-023 | Given pet with confirmed booking but no completed visit, when status is derived, then it remains unvisited. |
| TC-FR24-01 | FR-024 | Given duplicate submit while request is loading or malicious client bypass, when submitted, then no duplicate pet is created and cap remains enforced. |
| TC-FR25-01 | FR-025 | Given expired/near-expiry insurance and unauthorized file ID, when report/download requested, then report classifies correctly and unauthorized download fails. |
| TC-FR26-01 | FR-026 | Given Persian names and formula-leading CSV cell, when authorized export runs, then UTF-8 content is readable and spreadsheet formula injection is neutralized. |
| TC-FR26-02 | FR-026 | Given restricted doctor/customer, when report or CSV export endpoint is called directly, then same scope as authorized UI is enforced. |
| TC-FR27-01 | FR-027 | Given backup completed and checksum verified, when archive is restored to isolated clean DB/filesystem, then data and files validate. |
| TC-FR27-02 | FR-027 | NOT_APPLICABLE for v1 (Telegram/Bale excluded): future release must verify delivery failure leaves valid local backup and leaks no secrets. |
| TC-INSTALL-01 | NFR-DEPLOY | Given a clean compatible cPanel-like environment with no SSH, when File Manager upload/extract and browser installer steps run, then app installs and admin can log in. |
| TC-INSTALL-02 | NFR-SEC | Given successful install, when installer URL is revisited unauthenticated, then it is locked and existing DB is not overwritten. |

## Mandatory interpretation
Concurrency tests must use separate connections/processes and target DB engine. `NOT_RUN` remains until real execution. PDF is excluded from v1; any later approval requires Persian shaping/RTL/font verification before claiming support.
