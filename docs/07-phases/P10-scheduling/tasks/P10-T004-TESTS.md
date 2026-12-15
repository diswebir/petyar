# Test Design — P10-T004

Related task: Implement timezone-safe Gregorian storage and Jalali display. Requirements: FR-010, FR-011, FR-012, FR-019, FR-020. Status: NOT_RUN (design only).

## P10-T004-TEST-01 — valid behavior
- Given valid synthetic data, actor and configuration.
- When the primary task action is performed.
- Then expected state is created/returned exactly once and visible only to authorized scope.
- Expected DB: consistent state with required attribution. Expected UI: Persian RTL success/loading behavior. Actual: PENDING.

## P10-T004-TEST-02 — invalid/unauthorized behavior
- Given invalid input or actor without permission/ownership.
- When request is submitted directly to server.
- Then reject safely; no protected data or mutation. Actual: PENDING.

## P10-T004-TEST-03 — boundary/failure behavior
- Given boundary condition, duplicate request or dependency failure relevant to the task.
- When action runs.
- Then documented business rule holds; no partial/corrupt state or false success. Actual: PENDING.

## Execution
Implement executable tests in `tests/` after stack approval. Record command, engine/environment, actual result and evidence. This Markdown specification is not an executable test.
