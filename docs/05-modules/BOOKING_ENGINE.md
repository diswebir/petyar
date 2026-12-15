# Booking Engine

One authoritative backend availability/booking service; occupied interval includes buffer; transaction/locking; state machine, limits, recurrence and collision tests.

Status: planning specification only; map to FR and task documents.

Required tests: full occupied interval edges; simultaneous collision; adjacency; rollback; limits; legal/illegal transition; recurrence exception; settings snapshot stability. Client validation is never authoritative.
