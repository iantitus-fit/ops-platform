---
phase: 10-walk-tests-and-the-gate
verified: 2026-12-14T21:30:00Z
status: passed
score: 4/4 must-haves verified
covered_files:
  - ".planning/phases/10-walk-tests-and-the-gate/10-01-PLAN.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-01-SUMMARY.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-02-PLAN.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-02-SUMMARY.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-03-PLAN.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-03-SUMMARY.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-04-PLAN.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-04-SUMMARY.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-05-PLAN.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-05-SUMMARY.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-06-PLAN.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-06-SUMMARY.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-07-PLAN.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-07-SUMMARY.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-08-PLAN.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-08-SUMMARY.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-09-PLAN.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-09-SUMMARY.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-10-PLAN.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-10-SUMMARY.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-11-PLAN.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-11-SUMMARY.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-12-PLAN.md"
  - ".planning/phases/10-walk-tests-and-the-gate/10-12-SUMMARY.md"
  - "app/Icm/Changelog.php"
  - "app/Icm/FolderSync.php"
  - "app/Icm/WalkFileChecks.php"
  - "app/Icm/Walks/ScratchWorld.php"
  - "app/Icm/Walks/WalkCheck.php"
  - "app/Icm/Walks/WalkGate.php"
  - "app/Icm/Walks/WalkGateResult.php"
  - "app/Icm/Walks/WalkRunner.php"
  - "app/Icm/Walks/WalkStep.php"
  - "app/Icm/Walks/WalkWorldReader.php"
  - "config/gate.php"
  - "examples/example-hvac/tests/dana.md"
  - "tests/Feature/Icm/WalkFileTest.php"
  - "tests/Feature/Icm/WalkGateTest.php"
  - "tests/Feature/Walks/DanaEndToEndTest.php"
  - "tests/Feature/Walks/ScratchWorldTest.php"
  - "tests/Feature/Walks/WalkStepsTest.php"
covered_digest: "v3:sha256:1670d70770d25a497afcbf177159dd52f5469de1d04559ff35ff074661445e28"
behavior_unverified: 0
overrides_applied: 0
coincidental_reliance_items: []
re_verification:
  previous_status: passed
  previous_score: 4/4
  gaps_closed: []
  gaps_remaining: []
  regressions: []
---

# Phase 10: Walk Tests and the Gate Verification Report

**Phase Goal:** No folder change goes live until scripted customers have walked through it, and "Dana end to end" shows a customer going from first text to a booked appointment.
**Verified:** 2026-12-14T21:30:00Z
**Status:** passed
**Re-verification:** Yes. The 2026-12-10 report went stale when three review fixes changed covered source (27d86b9 WR-04, d8c741c WR-03, fb9b95a WR-01). I read those diffs, re-checked the truths they touch, and regenerated the fingerprint with the four changed source files in the covered set.

The goal is achieved. All four roadmap success criteria hold after the fixes. Nothing failed. The five human checks from the first report were completed in UAT on 2026-12-14 (see below), and the fixes create nothing new that only a human can check. Two new review warnings (WR-05, WR-06) are recorded as open in the review disposition. I weighed them and they sit outside the goal (see Anti-Patterns).

## Goal Achievement

### Observable Truths

| # | Truth (ROADMAP success criterion) | Status | Evidence |
|---|-----------------------------------|--------|----------|
| 1 | Walk-test files in `tests/` are validated by the sync; a broken one is refused in plain words naming file and field; valid ones are compiled into the candidate | VERIFIED | Unchanged since the first report: `Validator::validate()` calls `WalkFileChecks`, `FolderSync::compile()` indexes `walk_test`. WR-04 closed the one hole in this path. `WalkStep::waitMinutes()` (WalkStep.php:33-51) strips leading zeros, returns `PHP_INT_MAX` for a digit string over 18 characters or a value over `intdiv(PHP_INT_MAX, minutesPerUnit)`, and so never produces a float. I ran `waitMinutes("99999999999999999999 days")` and got `int(9223372036854775807)`, which `waitProblem()` refuses with the "14 days or less (you wrote ...)" line. Before the fix this raised a TypeError. `"2 hours"` gives 120 and `"0 days"` gives 0. `WalkFileTest` has refusal rows for 15 days and for day, hour and minute counts past the integer range. |
| 2 | Every sync runs each scripted customer against the candidate; after a breaking change the sync fails, names the test and the check, keeps the previous version live, writes the attempt to `changelog.md` and shows it on the Business Folder page | VERIFIED | Gate wiring is unchanged (`FolderSync::sync()` -> `walks()` -> `rejectedByWalks()` -> `Changelog::record()`; the page prints `$lastSync['errors']`). The WR-01 fix tightens it. `WalkRunner::play()` now asks `WalkWorldReader::frontDeskFailedSince($before)` after each step (WalkRunner.php:155). In a replay it throws, so `WalkGate`'s `catch (Throwable)` ends the walk as Errored and the live version stays live. In a recording it notes a recording failure, so `walks:record` stores nothing. `alertsBesideFrontDeskFailures()` stops a `front_desk_failed` alert from satisfying `owner alerted` in both `turn()` and `world()`. So a front desk crash can no longer make a walk pass. The new `WalkGateTest` case (a walk whose only check is `owner alerted` over a reply that cannot be read) and the `WalksRecordCommandTest` case pass. UAT on 2026-12-14 saw a real rejected sync on the page, with both walk lines read by VoiceOver. |
| 3 | When validation and every walk test pass, the candidate goes live as before | VERIFIED | Unchanged path. The nine shipped walks and Dana still pass from the unchanged 2026-12-10 recordings after the WR-01 reader change (`ExampleWalksTest` and `DanaEndToEndTest` pass), so the new failure check does not trip on a healthy walk. UAT on 2026-12-14: Sync Now on the example folder with all nine walks ended Live as v4 in about 5 seconds. |
| 4 | "Dana end to end" passes as a walk test and as a feature test: first text, intake answers, time picked, booked, owner alerted, card and records updated, reminder queued | VERIFIED | `examples/example-hvac/tests/dana.md` is unchanged. Booking, `BookingSend`, card and `records/today.md` reads in `WalkWorldReader::world()` are unchanged apart from `ownerAlertedInWalk`, which now excludes front-desk-failure alerts. Dana's `owner alerted` check is therefore met by a real alert and still passes. `DanaEndToEndTest` passes in my run. |

**Score:** 4/4 truths verified (0 behavior-unverified). Both behavior-dependent invariants (a rejection keeps the live version live; a front desk crash ends the walk as an error and never as a pass) have behavioral tests that pass.

### Deferred Items

| # | Item | Addressed In | Evidence |
|---|------|--------------|----------|
| 1 | Inherited `#dc2626` fails dark-mode contrast on refusal lines, walk lines included | Phase 11 | ROADMAP.md line 455 records it as a Phase 11 must-fix for three views and seven uses |
| 2 | WR-02: tape keyed by script position while the script hash covers only customer texts | Next re-record | 10-REVIEW-DISPOSITION.md: Ian 2026-12-14, fails safe; either fix invalidates the 2026-12-10 recordings |

### Required Artifacts

| Artifact | Expected | Status | Details |
|----------|----------|--------|---------|
| `app/Icm/WalkFileChecks.php` | Field-level validation in plain words | VERIFIED | Wired from `Validator.php:125`; now reaches a plain refusal for an oversized wait |
| `app/Icm/Walks/WalkStep.php` | Wait parsing that cannot overflow | VERIFIED | `MAX_SAFE_DIGITS` guard plus `intdiv` check; reproduced at the edge |
| `app/Icm/Walks/WalkGate.php` | Replays every walk, fails closed | VERIFIED | Catches Throwable into an Errored entry, which now includes a front desk crash |
| `app/Icm/Walks/WalkGateResult.php` | Owner, Ian and stale lines | VERIFIED | Error-stop line stays as written (Ian's ruling, 2026-12-14) |
| `app/Icm/Walks/WalkRunner.php` | Plays a walk through the real front desk path in a scratch world | VERIFIED | `play()` takes `recording:` and checks for a front desk failure after each step |
| `app/Icm/Walks/WalkWorldReader.php` | Reads outcomes from the world | VERIFIED | Real queries; `frontDeskFailedSince()` and `alertsBesideFrontDeskFailures()` read `OwnerAlert` by `AlertReason::FrontDeskFailed` |
| `app/Icm/Walks/ScratchWorld.php` | Walk's own database, clock and records folder | VERIFIED | `close()` runs every restore and rethrows the first failure; `open()` reports a close failure and rethrows the opening failure. Remaining inner-closure gap is WR-05, below |
| `app/Icm/Changelog.php`, `app/Icm/FolderSync.php` | Rejected attempt recorded; gate before activation | VERIFIED | Unchanged |
| `examples/example-hvac/tests/*.md`, `tests/Fixtures/walks/*.json` | Nine walks and recordings at `source: live` | VERIFIED | Unchanged; still replay green |
| `config/gate.php` | D-28 approved bars | VERIFIED | Unchanged |

### Key Link Verification

| From | To | Via | Status | Details |
|------|----|----|--------|---------|
| `Validator::validate` | `WalkFileChecks` | direct call | WIRED | Validator.php:125 |
| `FolderSync::sync` | `WalkGate::run` | `walks()` before activation | WIRED | Refused result returns before any version is created or superseded |
| `FolderSync::rejectedByWalks` | `Changelog::record` | `recorded()` | WIRED | Unchanged |
| `WalkRunner::play` | `WalkWorldReader::frontDeskFailedSince` | per-step call, after the exhausted-tape check | WIRED | New in fb9b95a. Replay throws; recording notes a failure |
| `WalkWorldReader::turn` and `world` | `alertsBesideFrontDeskFailures` | builder base for the owner-alert read | WIRED | A crash alert no longer counts as the owner being alerted |
| `ScratchWorld::open` | `ScratchWorld::close` | try/catch around the back-out | WIRED | Original failure is the one rethrown |
| `WalkRunner::customerBooks` | `BookAppointment::fromLink` | real booking link and `Availability::offers` | WIRED | Unchanged |

### Data-Flow Trace (Level 4)

| Artifact | Data Variable | Source | Produces Real Data | Status |
|----------|---------------|--------|--------------------|--------|
| `WalkWorldReader::world` | `booked`, `reminderQueued`, `cardShowsVisit`, `todayListsVisit`, `ownerAlertedInWalk` | appointments, `BookingSend`, card and today.md reads, filtered `OwnerAlert` query | Yes | FLOWING |
| Business Folder Last sync | `$lastSync['errors']` | stored rejected `IcmVersion.errors` from `WalkGateResult::ownerLines` | Yes | FLOWING |

### Behavioral Spot-Checks

| Behavior | Command | Result | Status |
|----------|---------|--------|--------|
| Walk files, gate, Dana, scratch world, steps, example walks and record command | `php artisan test --compact` on `WalkGateTest`, `WalkFileTest`, `DanaEndToEndTest`, `ScratchWorldTest`, `WalkStepsTest`, `ExampleWalksTest`, `WalksRecordCommandTest` | 152 passed, 942 assertions | PASS |
| WR-04 edge | `php -r` calling `WalkStep::waitMinutes` | `99999999999999999999 days` gives `PHP_INT_MAX`; `2 hours` gives 120; `0 days` gives 0 | PASS |

Gates run earlier in this pass (2026-12-14), cited and not redone: full Pest suite 3735 passed, 28062 assertions; TDD review 11 plans, 0 RED/GREEN violations; `10-VALIDATION.md` validated, 0 gaps; `10-SECURITY.md` verified, 58 threats closed, 0 open; `10-UI-REVIEW.md` 18/24 with both gating findings settled.

### Probe Execution

No `scripts/*/tests/probe-*.sh` probes are declared. Step 7c skipped.

### Requirements Coverage

| Requirement | Source Plans | Description | Status | Evidence |
|-------------|--------------|-------------|--------|----------|
| WALK-01 | 10-02, 10-10 | Walk-test files validated with plain-words errors and compiled into the candidate | SATISFIED | Truth 1 |
| WALK-02 | 10-03, 10-04, 10-05, 10-06, 10-08, 10-09, 10-10, 10-11, 10-12 | Every sync walk-tests the candidate; activation only if all pass; otherwise previous stays live, message names test and check, attempt in changelog.md and on the page | SATISFIED | Truths 2 and 3 |
| WALK-03 | 10-01, 10-04, 10-07, 10-12 | "Dana end to end" passes as a walk test and as a feature test | SATISFIED | Truth 4 |

All three IDs appear in plan frontmatter and in REQUIREMENTS.md, and nothing else maps to Phase 10, so there are no orphaned requirements.

Bookkeeping for the orchestrator: REQUIREMENTS.md still shows WALK-01 and WALK-02 as unchecked `[ ]` (lines 59, 60) and "Pending" in the traceability table (lines 222, 223). WALK-03 is checked and "Complete". The ROADMAP.md Phase 10 line (38) is also still `[ ]`. Update these when the phase closes. The UAT closed WINDOWS 93, so the earlier note that it looked stale is settled.

### Anti-Patterns Found

| File | Line | Pattern | Severity | Impact |
|------|------|---------|----------|--------|
| (none) | | `TBD`, `FIXME`, `XXX` scan over `app/Icm/Walks`, `WalkFileChecks.php`, `Changelog.php`, `FolderSync.php`, `config/gate.php` | none | No debt markers |
| `app/Icm/Walks/ScratchWorld.php` | 215-222, 274-281 | WR-05 (open): the cache closure bundles three restores and the database closure bundles three more, so an early throw inside one leaves later parts unrestored (`queue.default` could stay `sync`). The new test's globals comparison leaves out `queue` and `cache` | Warning, outside the goal | Needs a restore call to throw, which no test or UAT run has seen. A walk that hits it still ends Errored and refuses activation, so it fails closed. The risk is a leaked `sync` queue in a long-lived worker after a rare restore fault. It is a hardening item, not a change to what goes live |
| `app/Icm/Walks/WalkRunner.php` | 61-68, 91-108 | WR-06 (open): a throwing `close()` in `finally` replaces the walk's real result or exception | Warning, outside the goal | Only on an error during cleanup. The worst case is a passing walk shown as Errored, or the wrong error text on an Errored walk. Both fail closed. Nothing bad goes live, and a walk that should fail cannot pass through this path |
| `app/Icm/Walks/WalkFingerprint.php`, `WalkRunner.php` | 27-30, 283 | WR-02 (deferred by Ian): tape keyed by script position, hash covers only customer texts | Info | Fails closed. Taken with the next re-record |
| `app/Icm/Walks/WalkGate.php`, `FolderSync.php`, `CaptureDispatchInbound.php`, docblocks | | IN-01 to IN-04 (deferred by Ian): stale docblock references, an unused `$live` argument, repeated load steps, a copied guard | Info | Cleanup, next time each file is touched |
| `resources/views/filament/pages/business-folder.blade.php` | 41, 54, 81 | Inherited `#dc2626` below 4.5:1 on the dark section background | Info (deferred) | Phase 11 must-fix, already scheduled |

WR-05 and WR-06 were weighed against every must-have and the goal. Neither one touches a success criterion. The goal is that no change goes live without passing its walks, and both defects can only turn a good result into a refusal, never a bad candidate into a live one. They are review items outside the goal. They still need Ian's triage before ship. WR-06 is a four-line fix; WR-05 splits two closures.

### Human Verification

All five items from the 2026-12-10 report are verified by UAT on 2026-12-14 (`10-UAT.md`, status complete, 5 of 5 passed, 0 issues):

1. Keyboard-only and VoiceOver walk of the Business Folder page (WINDOWS 101, 94): passed. Tab order identical before and after the refused sync, no stop on any walk line, VoiceOver read the status line and both walk lines in order.
2. Sync Now timing (WINDOWS 102): passed. About 5 seconds, no timeout, Filament's loading state showed, ended Live as v4.
3. Phone walk (WINDOWS 103): passed. Walk lines wrap, no sideways scroll. One looks-only finding was written to `.planning/todos/pending/2026-10-17-phone-design-pass.md`.
4. Both CI legs (WINDOWS 95, 97, 104; 89, 90, 92): passed. GitHub Actions run 48700970183, pest (sqlite) and pest (pgsql) both success.
5. Wording ruling on the error-stop owner line: passed. Ian ruled the line stays as written.

The three review fixes created nothing new that only a human can check. Each is covered by tests that run on both CI engines. The CI run predates the fixes (it ran on cd14648), so the next push will re-run the new `ScratchWorldTest` and `WalkGateTest` cases on Postgres. That is routine CI, not a UAT item.

### Gaps Summary

No gaps. Every must-have holds after the three review fixes, and the fixes strengthen the gate: a front desk crash can no longer pass a walk, an oversized `wait` is refused in plain words, and a failing restore no longer stops the others. Status is `passed`. Open items outside the goal: WR-05 and WR-06 in the review disposition for Ian's triage, and the REQUIREMENTS.md and ROADMAP.md checkbox updates at phase close.

---

_Verified: 2026-12-14T21:30:00Z_
_Verifier: Claude (gsd-verifier)_
