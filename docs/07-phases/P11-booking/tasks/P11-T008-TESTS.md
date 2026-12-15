# Test Design — P11-T008

Related task: Implement pending expiry policy; defer appointment notifications. Requirements: FR-013, FR-014, FR-015, FR-016, FR-017, FR-018. Status: NOT_RUN (design only).

## P11-T008-TEST-01 — valid behavior
- Given valid synthetic data, actor and configuration.
- When the primary task action is performed.
- Then expected state is created/returned exactly once and visible only to authorized scope.
- Expected DB: consistent state with required attribution. Expected UI: Persian RTL success/loading behavior. Actual: PENDING.

## P11-T008-TEST-02 — invalid/unauthorized behavior
- Given invalid input or actor without permission/ownership.
- When request is submitted directly to server.
- Then reject safely; no protected data or mutation. Actual: PENDING.

## P11-T008-TEST-03 — boundary/failure behavior
- Given boundary condition, duplicate request or dependency failure relevant to the task.
- When action runs.
- Then documented business rule holds; no partial/corrupt state or false success. Actual: PENDING.

## Execution
Implement executable tests in `tests/` after stack approval. Record command, engine/environment, actual result and evidence. This Markdown specification is not an executable test.


### Owner scope note
Routine appointment notifications are OUT_OF_SCOPE for v1; only the pending-expiry behavior is tested.
