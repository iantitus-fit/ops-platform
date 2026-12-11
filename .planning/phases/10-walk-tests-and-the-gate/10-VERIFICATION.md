---
phase: 10-walk-tests-and-the-gate
verified: 2026-12-10T19:00:00Z
status: human_needed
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
  - "app/Icm/Walks/WalkWorldReader.php"
  - "config/gate.php"
  - "examples/example-hvac/tests/dana.md"
  - "tests/Feature/Icm/WalkFileTest.php"
  - "tests/Feature/Icm/WalkGateTest.php"
  - "tests/Feature/Walks/DanaEndToEndTest.php"
covered_digest: "v3:sha256:c38c00b5704b57420ab6a81a6a6f15275e7c82fe270f6279627002c2d8a7f6bd"
behavior_unverified: 0
overrides_applied: 0
coincidental_reliance_items: []
human_verification:
  - test: "WINDOWS 101 and 94: keyboard-only and VoiceOver walk of the Business Folder page over a rejected sync that shows a failed walk line and an unrecorded line"
    expected: "Each walk line is read in order under Last sync, focus order is unchanged, no new tab stop, each line is announced as plain text"
    why_human: "Automated axe checks catch only part of WCAG; the project rule requires a real keyboard and screen reader walk at UAT"
  - test: "WINDOWS 102: press Sync Now on the example folder with the shipped nine-walk set and time the gate"
    expected: "Filament's loading state shows, no request timeout, the page ends on Live or the plain walk lines"
    why_human: "Timing on real hardware; tests replay in-memory and cannot show wall-clock or browser behavior"
  - test: "WINDOWS 103: phone walk of the Business Folder page with walk lines showing"
    expected: "No sideways scroll on a real phone; looks-only findings go to .planning/todos/pending/2026-10-17-phone-design-pass.md"
    why_human: "Real device layout cannot be checked from code"
  - test: "WINDOWS 95, 97, 104 (also 89, 90, 92 still open in the ledger): after Ian pushes the phase branch, both CI legs (sqlite and pgsql) are green with the browser tests included"
    expected: "DanaEndToEndTest, ExampleWalksTest, ReplyCapTest, ScratchWorldTest, WalkGateTest, the walk_recordings migration and BusinessFolderWalkLinesBrowserTest pass on Postgres as well as sqlite"
    why_human: "Postgres is not available locally; the walk world is in-memory SQLite while the live connection is Postgres, so the connection swap across two engines is only exercised in CI"
  - test: "Wording ruling on the error-stop owner line (10-UI-REVIEW gating finding 2, app/Icm/Walks/WalkGateResult.php:76): 'tests/x.md: this walk stopped with an error before it finished. v3 stays live.'"
    expected: "Ian decides whether the line should name a next step like the unrecorded and needs-a-new-recording lines, or stay as written"
    why_human: "Wording gates a phase under CLAUDE.md; the UI-SPEC did not specify this line, so it is a decision, not a defect an agent can settle"
---

# Phase 10: Walk Tests and the Gate Verification Report

**Phase Goal:** No folder change goes live until scripted customers have walked through it, and "Dana end to end" shows a customer going from first text to a booked appointment.
**Verified:** 2026-12-10T19:00:00Z
**Status:** human_needed
**Re-verification:** No, initial verification

The goal is achieved in the code. All four roadmap success criteria are verified by reading the implementation and running the named tests. Nothing failed. The status is `human_needed` only because the live hand checks Ian reserved for end-of-phase UAT, one wording ruling, and four open code-review warnings remain. Per Ian's standing instruction no agent ran them.

## Goal Achievement

### Observable Truths

| # | Truth (ROADMAP success criterion) | Status | Evidence |
|---|-----------------------------------|--------|----------|
| 1 | Walk-test files in `tests/` (persona, channel, script, expect) are validated by the sync; a broken one is refused in plain words naming file and field; valid ones are compiled into the candidate | VERIFIED | `walk_test` is in `Loader::TYPED` (Loader.php:24). `Validator::validate()` calls `(new WalkFileChecks)->errors($files)` (Validator.php:125); `WalkFileChecks` is 293 lines of per-field messages such as "{label} wait must be a number of minutes, hours or days such as 2 hours (you wrote ...)". `FolderSync::compile()` indexes `walk_test` paths into `compiled['index']['walk_test']` and `compiled['files']`. `WalkFileTest.php` asserts the compiled index, the refusal line text and that lines hold no `!` or em dash. I ran it: passed. |
| 2 | Every sync runs each scripted customer against the candidate; after a breaking change the sync fails, names the test and the check in plain words, keeps the previous version live, writes the attempt to `changelog.md` and shows it on the Business Folder page | VERIFIED | `FolderSync::sync()` calls `$this->walks(...)` after validation and before the activation transaction; `$walks->refused()` returns `rejectedByWalks()`, which stores a Rejected `IcmVersion` with `errors` set to the owner lines, never touches the Active row, and calls `recorded()`, which calls `Changelog::record()`. `Changelog::entry()` writes `Rejected` plus the lines plus "{label} stays live". The page's Last sync section prints `$lastSync['errors']`. `WalkGateTest` "refuses a price the folder no longer has and keeps the live version live" and "refuses a time the candidate no longer offers" assert the exact line ("tests/price.md, turn 1: the reply did not carry the price sentence for AC repair. v? stays live."), the live version id unchanged and the changelog entry. `BusinessFolderPageTest` asserts the line on the page and the notification. Passed. |
| 3 | When validation and every walk test pass, the candidate goes live as before | VERIFIED | `FolderSync::sync()` reaches the same `DB::transaction` supersede-and-create path when `$walks->refused()` is false. `WalkGateTest` "activates a candidate whose walks pass (criterion 3)"; `ExampleWalksTest` and `DanaEndToEndTest` "replays Dana's committed fixture and goes live". A candidate with no walk files opens no world and activates as before. The unchanged-fingerprint case returns before the gate, correct because the live version already passed. |
| 4 | "Dana end to end" passes: a scripted customer texts in, answers the intake questions, picks a time and is booked, with owner alerted, card and records updated and a reminder queued; passes as a walk test and as a feature test | VERIFIED | `examples/example-hvac/tests/dana.md` scripts three texts, a `books` step and a `wait`, with checks `booked`, `owner alerted`, `reminder queued`, `card updated`, `records updated`. `WalkRunner::customerBooks()` books through the persona's real booking link with `BookAppointment::fromLink()` after `Availability::offers()`. `WalkCheck::evaluate()` and `WalkWorldReader::world()` read real state: booked appointments, an unsent `BookingSend` with lead above 0, the customer card file text, and `records/today.md` text, not flags. Feature test: `DanaEndToEndTest` "Dana goes from her first text to a booked visit". Walk test: "Dana passes at the gate after walks:record" and "replays Dana's committed fixture and goes live". `tests/Fixtures/walks/dana.json` is `source: live` with the folder's fingerprint, not a placeholder. Break case: "refuses Dana when the folder has no Wednesday opening". 63 of 63 passed in my run. |

**Score:** 4/4 truths verified (0 present, behavior-unverified).

Behavior-dependent truths (state transition: reject keeps the live version; scratch world isolation) have behavioral tests that pass, so none is left at PRESENT_BEHAVIOR_UNVERIFIED.

### Deferred Items

| # | Item | Addressed In | Evidence |
|---|------|--------------|----------|
| 1 | Inherited `#dc2626` fails dark-mode contrast on refusal lines, walk lines included | Phase 11 | ROADMAP.md line 455 records the must-fix for the three views and seven uses; 10-10 exempted contrast in the axe check by design |

### Required Artifacts

| Artifact | Expected | Status | Details |
|----------|----------|--------|---------|
| `app/Icm/WalkFileChecks.php` | Field-level validation in plain words | VERIFIED | 293 lines, wired from `Validator.php:125` |
| `app/Icm/Walks/WalkGate.php` | Replays every walk, fails closed | VERIFIED | Wired from `FolderSync::walks()`; catches Throwable into an Errored entry |
| `app/Icm/Walks/WalkGateResult.php` | Owner, Ian and stale lines | VERIFIED | Used by `FolderSync::rejectedByWalks()` |
| `app/Icm/Walks/WalkRunner.php` | Plays a walk through the real front desk path in a scratch world | VERIFIED | Real `RecordInbound`, `ProcessInbound`, `BookAppointment`; only the model and Jev come from the tape |
| `app/Icm/Walks/WalkWorldReader.php` | Reads outcomes from the world | VERIFIED | Real queries and file reads; Level 4 FLOWING |
| `app/Icm/Walks/ScratchWorld.php` | Walk's own database, clock and records folder | VERIFIED (see WR-03) | Restores on close; exception safety is a recorded warning |
| `app/Icm/Changelog.php` | Appends rejected attempts | VERIFIED | Rejected entry carries Ian lines, stale notes and live bullet |
| `examples/example-hvac/tests/*.md` | Nine example walks including Dana | VERIFIED | 9 files plus README |
| `tests/Fixtures/walks/*.json` and calibration set | Recordings made live by Ian | VERIFIED | Nine at `source: live`, fingerprint 5e09cbad, matching the folder |
| `config/gate.php` | D-28 approved bars | VERIFIED | Pinned by `TriageReadingTest` parity and `ApprovedValuesTest` |

### Key Link Verification

| From | To | Via | Status | Details |
|------|----|----|--------|---------|
| `Validator::validate` | `WalkFileChecks` | direct call | WIRED | Validator.php:125 |
| `FolderSync::sync` | `WalkGate::run` | `walks()` before activation transaction | WIRED | A refused result returns before any version is created or superseded |
| `FolderSync::rejectedByWalks` | `Changelog::record` | `recorded()` | WIRED | Ian lines and stale notes reach changelog.md; owner lines reach `errors` |
| Rejected version `errors` | Business Folder page | `$lastSync['errors']` loop in the blade view | WIRED | Page and notification tests assert the line |
| `WalkRunner::customerBooks` | `BookAppointment::fromLink` | real booking link and `Availability::offers` | WIRED | Dana breaks when Wednesday is closed |

### Data-Flow Trace (Level 4)

| Artifact | Data Variable | Source | Produces Real Data | Status |
|----------|---------------|--------|--------------------|--------|
| `WalkWorldReader::world` | `booked`, `reminderQueued`, `cardShowsVisit`, `todayListsVisit` | appointments, `BookingSend`, card and today.md file reads in the walk's world | Yes | FLOWING |
| Business Folder Last sync | `$lastSync['errors']` | stored rejected `IcmVersion.errors` set from `WalkGateResult::ownerLines` | Yes | FLOWING |

### Behavioral Spot-Checks

| Behavior | Command | Result | Status |
|----------|---------|--------|--------|
| Gate refuses and keeps live; walk files validate; Dana passes and breaks | `php artisan test --compact tests/Feature/Icm/WalkGateTest.php tests/Feature/Icm/WalkFileTest.php tests/Feature/Walks/DanaEndToEndTest.php` | 63 passed, 321 assertions | PASS |
| WR-04 reproduction | `php -r` calling `WalkStep::waitMinutes("99999999999999999999 days")` | TypeError: return value must be ?int, float returned | CONFIRMED (warning) |
| Full suite (orchestrator, same HEAD 3830ba5) | `php artisan test --compact` | 3726 passed, 28022 assertions | PASS (not re-run by me) |
| Map check (orchestrator) | `check_map.py` | RESULT: PASS | PASS (not re-run by me) |

No live model, Jev or Twilio was reached. `walks:record`, `walks:report` and `icm:sync` on the console were not run.

### Probe Execution

No `scripts/*/tests/probe-*.sh` probes are declared by the plans. Step 7c skipped.

### Requirements Coverage

| Requirement | Source Plans | Description | Status | Evidence |
|-------------|--------------|-------------|--------|----------|
| WALK-01 | 10-02, 10-10 | Walk-test files validated with plain-words errors and compiled into the candidate | SATISFIED | Truth 1 |
| WALK-02 | 10-03, 10-04, 10-05, 10-06, 10-08, 10-09, 10-10, 10-11, 10-12 | Every sync walk-tests the candidate; activation only if all pass; otherwise previous stays live, message names test and check, attempt in changelog.md and on the page | SATISFIED | Truths 2 and 3 |
| WALK-03 | 10-01, 10-04, 10-07, 10-12 | "Dana end to end" passes as a walk test and as a feature test | SATISFIED | Truth 4 |

All three phase requirement IDs appear in plan frontmatter and in REQUIREMENTS.md. No orphaned requirement maps to Phase 10.

Bookkeeping for the orchestrator: REQUIREMENTS.md still shows WALK-01 and WALK-02 as unchecked `[ ]` and "Pending" in the traceability table (lines 59, 60, 222, 223). WALK-03 is already checked and "Complete". Update them when the phase closes. WINDOWS.md entry 93 (walks:record never run live) is still `open` although Ian's live recording of 2026-12-10 answered it and entries 96, 98, 99 and 100 were closed; it looks stale.

### Anti-Patterns Found

| File | Line | Pattern | Severity | Impact |
|------|------|---------|----------|--------|
| (none) | | `TBD`, `FIXME` and `XXX` scan over the app, config, database and resources files this phase touched | none | No debt markers. The `PLACEHOLDER` matches in `CalibrationItem` and `CalibrationSet` are a constant and a counter for a real feature, not stubs |
| `app/Icm/Walks/WalkStep.php` and `app/Icm/WalkFileChecks.php` | 28-39 and 184-191 | WR-04: a 20-digit `wait` value throws a TypeError out of validation (reproduced) | Warning | The sync dies with a stack trace instead of a plain refusal; nothing goes live, so it fails closed, but SC1's plain-words promise is not met for that one absurd input |
| `app/Icm/Walks/WalkRunner.php` and `app/Jobs/ProcessInbound.php` | 281-289 and 117-123 | WR-01: a front desk crash in a walk is swallowed by `ProcessInbound` and reads as an owner alert, so `owner alerted` can be satisfied by `front_desk_failed`, and `walks:record` can store a partial tape | Warning | A walk whose only check is `owner alerted` could pass on a crash. Shipped walks combine it with other checks, and Dana would fail on the missing booking link, so no shipped walk is fooled |
| `app/Icm/Walks/WalkFingerprint.php` and `WalkRunner.php` | 27-30 and 283 | WR-02: the tape is keyed by script position but the script hash covers only customer texts | Warning | Adding a `wait` or `books` item before a later `says` leaves the hash unchanged but shifts the tape key, so the walk needs a new recording. Fails closed; blocks an unrelated edit on Ian's manual step |
| `app/Icm/Walks/ScratchWorld.php` | 168-179 | WR-03: `close()` stops restoring if one restore throws | Warning | A long-lived process could keep the scratch connection after a restore fault; no failure observed |
| `app/Icm/Walks/WalkGateResult.php` | 76 | Error-stop owner line names no next step (UI-REVIEW gating finding 2) | Warning | Wording ruling for Ian, listed under human verification |
| `resources/views/filament/pages/business-folder.blade.php` | 41, 54, 81 | Inherited `#dc2626` below 4.5:1 on the dark section background | Info (deferred) | Known and already scheduled for Phase 11 |

The four review warnings WR-01 to WR-04 and the four info items are all at disposition `open` in 10-REVIEW-DISPOSITION.md. They do not fail any success criterion, and each defect fails closed, so I did not make them blockers. They need triage before ship, as do any wording changes.

### Human Verification Required

These are the live hand checks Ian reserved for end-of-phase UAT. No agent runs them.

**1. Keyboard and VoiceOver walk of the Business Folder page (WINDOWS 101, 94)**
**Test:** Trigger a rejected sync showing a failed walk line and an unrecorded line, then walk the page with the keyboard only and with VoiceOver.
**Expected:** Walk lines are read in order under Last sync, focus order is unchanged and no new tab stop appears.
**Why human:** Automated axe checks catch only part of WCAG.

**2. Sync Now timing with the shipped walk set (WINDOWS 102)**
**Test:** Press Sync Now on the example folder after Ian's recording and time the gate.
**Expected:** Filament's loading state shows and no timeout occurs.
**Why human:** Real hardware timing and browser behavior.

**3. Phone walk (WINDOWS 103)**
**Test:** Open the page with walk lines showing on a real phone.
**Expected:** No sideways scroll; looks-only findings go to `.planning/todos/pending/2026-10-17-phone-design-pass.md`.
**Why human:** Real device layout.

**4. Both CI legs after Ian pushes (WINDOWS 95, 97, 104; 89, 90 and 92 are also still open)**
**Test:** Push the phase branch and read the sqlite and pgsql CI results, browser tests included.
**Expected:** Both legs green, in particular DanaEndToEndTest, ExampleWalksTest, ReplyCapTest, ScratchWorldTest, WalkGateTest and the walk_recordings migration on Postgres.
**Why human:** Postgres is not available locally, and the walk world's in-memory SQLite beside a Postgres live connection is only exercised in CI.

**5. Wording ruling on the error-stop owner line**
**Test:** Read `WalkGateResult.php:76` and decide whether it should name a next step.
**Expected:** Ian rules the line final or asks for a closing clause in the style of the unrecorded and needs-a-new-recording lines.
**Why human:** The UI-SPEC did not specify it, and wording gates a phase under CLAUDE.md.

### Gaps Summary

No gaps. Every must-have is achieved in the code and exercised by passing tests. Nothing was classified FAILED or BLOCKER. The phase is held at `human_needed` by the five items above. Before ship, triage the four open code-review warnings, with WR-04 the only one reproducible by an owner-typed value and the only one that breaks a stated success-criterion promise, and then only on an absurd input. Every one of these defects fails closed: it refuses activation, never lets a bad candidate go live.

---

_Verified: 2026-12-10T19:00:00Z_
_Verifier: Claude (gsd-verifier)_
