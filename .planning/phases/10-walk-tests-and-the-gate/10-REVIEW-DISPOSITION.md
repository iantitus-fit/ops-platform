---
phase: 10
review: 10-REVIEW.md
titles: json
findings:
  - id: WR-05
    severity: warning
    disposition: deferred
    title: "Each restore closure is still all-or-nothing inside, and the new test hides it"
  - id: WR-06
    severity: warning
    disposition: deferred
    title: "`replay()` and `record()` let a failing `close()` mask the real outcome"
  - id: WR-01
    severity: warning
    disposition: fixed
    title: "A front desk crash inside a walk is swallowed, so a walk can pass or record on a partial run"
  - id: WR-02
    severity: warning
    disposition: deferred
    title: "Recording turns are keyed by script position, but the script hash ignores everything except customer texts"
  - id: WR-03
    severity: warning
    disposition: fixed
    title: "`ScratchWorld::close()` is not exception-safe, so one failing restore leaves the app on the scratch connection"
  - id: WR-04
    severity: warning
    disposition: fixed
    title: "An absurdly large `wait` crashes the sync with a TypeError instead of a plain refusal"
  - id: IN-01
    severity: info
    disposition: deferred
    title: "Stale plan references in docblocks"
  - id: IN-02
    severity: info
    disposition: deferred
    title: "`WalkGate::run()` takes a `$live` argument it never uses"
  - id: IN-03
    severity: info
    disposition: deferred
    title: "`candidateForWalks()` repeats the load, validate, room-drop and compile steps of `sync()`"
  - id: IN-04
    severity: info
    disposition: deferred
    title: "`CaptureDispatchInbound` copies the parent's guard and claim"
open: 0
total: 10
recorded: 2026-12-14T20:51:06.011Z
---

# Phase 10: Code Review Disposition

| Finding | Severity | Disposition | Source |
|---------|----------|-------------|--------|
| WR-05 | warning | deferred | Ian 2026-12-14: fires only when a ScratchWorld restore itself throws; cannot let a bad change go live; matters in long-lived processes (queue worker), so fix before the Phase 12 first deploy |
| WR-06 | warning | deferred | Ian 2026-12-14: fires only when a ScratchWorld restore itself throws; cannot let a bad change go live; matters in long-lived processes (queue worker), so fix before the Phase 12 first deploy |
| WR-01 | warning | fixed | fb9b95a (not in the current review) |
| WR-02 | warning | deferred | Ian 2026-12-14: fails safe; either fix invalidates the 2026-12-10 recordings; take it with the next re-record (Booking wording pass or a reschedule walk) (not in the current review) |
| WR-03 | warning | fixed | d8c741c (not in the current review) |
| WR-04 | warning | fixed | 27d86b9 (not in the current review) |
| IN-01 | info | deferred | Ian 2026-12-14: minor cleanup, next time the file is touched (not in the current review) |
| IN-02 | info | deferred | Ian 2026-12-14: minor cleanup, next time the file is touched (not in the current review) |
| IN-03 | info | deferred | Ian 2026-12-14: minor cleanup, next time the file is touched (not in the current review) |
| IN-04 | info | deferred | Ian 2026-12-14: minor cleanup, next time the file is touched (not in the current review) |

Dispositions: `open` (recorded, not yet triaged), `fixed`, `skipped`, `deferred`.
Set `deferred` by hand and put the reason in the Source cell; both are preserved. A `|` in the reason is kept as prose and escaped on the next run.
Re-running the gate keeps every row it can. A row the current review no longer reports is kept and its Source cell flagged, so a finding does not leave this record silently. ONE exception: when a finding id is REUSED by a different finding, the earlier decision cannot keep a row — the id is taken — and it is dropped. A RECORDED decision (anything but `open`) is named on the console when that happens; a row still at `open` is replaced silently, because `open` records no decision to lose.
