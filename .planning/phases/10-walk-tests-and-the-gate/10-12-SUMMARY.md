---
phase: 10-walk-tests-and-the-gate
plan: 12
subsystem: testing
tags: [send-rule, walk-gate, calibration, pest, config]

requires:
  - phase: 10-walk-tests-and-the-gate
    provides: the walk gate, walks:report, the calibration set (10-08, 10-09, 10-10), and Ian's live recording and D-28 decision of 2026-12-10
provides:
  - D-28's four approved bars in config/gate.php (complaint 0.3, promise 0.5, unsure floor 0.6, intent 0.7), the four fixed bars unchanged
  - the two word-for-word triage.md rewords, committed with the recording made under them
  - Ian's ten live fixtures (nine walks and the 15-item calibration set) committed byte for byte
  - ApprovedValuesTest: D-28 proved by replay in CI (rewords, fresh fingerprints, Booking hashes, D-14 two ways)
affects: [phase-10-close, phase-11, phase-12-first-deploy, owner-overrule-recalibration]

actuals:
  tokens: 23214
  tasks: 2
  commits: 4
plan_head_before: 7dfacde74a79642344871801f1eeddd4d43621b1
plan_head_after: 6ead32a6f583eac5076e5a00cfec82d5b8361abb

tech-stack:
  added: []
  patterns:
    - "A recording is committed only in the same commit as the words and bars it was made under (D-28)"
    - "Bar-boundary rows pin 'at the bar sends, just over holds' through the real front desk, not only the reading class"

key-files:
  created:
    - tests/Feature/Walks/ApprovedValuesTest.php
  modified:
    - config/gate.php
    - examples/example-hvac/rules/triage.md
    - tests/Fixtures/calibration/calibration-set.json
    - tests/Fixtures/walks/asks-for-person.json
    - tests/Fixtures/walks/booked-time-question.json
    - tests/Fixtures/walks/complaint.json
    - tests/Fixtures/walks/dana.json
    - tests/Fixtures/walks/discount-question.json
    - tests/Fixtures/walks/link-again.json
    - tests/Fixtures/walks/plain-first-texts.json
    - tests/Fixtures/walks/price-question.json
    - tests/Fixtures/walks/promise-question.json
    - app/Icm/Walks/CalibrationReport.php
    - map/objects/messages/message-and-verdict.md
    - docs/BLUEPRINT.md
    - docs/SETUP.md
    - tests/Unit/SendRule/TriageReadingTest.php
    - tests/Feature/FrontDesk/GateTest.php
    - tests/Feature/FrontDesk/HeldCodeAnswerTest.php
    - tests/Feature/FrontDesk/AnsweredDraftTest.php
    - tests/Feature/FrontDesk/HoldingReplyTest.php
    - tests/Feature/FrontDesk/CustomerReadingTest.php
    - tests/Feature/FrontDesk/HandoffTest.php
    - tests/Feature/Icm/TriageValidationTest.php
    - tests/Feature/Walks/CalibrationReportTest.php
    - tests/Feature/Walks/ReplayTest.php
    - tests/Feature/Walks/WalkHelpers.php
    - tests/Feature/Walks/ExampleWalksTest.php
    - .planning/WINDOWS.md
    - .planning/phases/10-walk-tests-and-the-gate/10-VALIDATION.md

key-decisions:
  - "D-28 values and rewords applied exactly as Ian approved them; no fixture touched, no model call made"
  - "The two tests the plan missed (CustomerReadingTest, HandoffTest) move to asks_for_person 0.7, between the 0.6 floor and the 0.85 hand-off"

requirements-completed: [WALK-02, WALK-03]

coverage:
  - id: D1
    description: "config/gate.php holds D-28's four approved bars and keeps the four fixed bars; TriageReadingTest parity pins all eight"
    requirement: "WALK-02"
    verification:
      - kind: unit
        ref: "tests/Unit/SendRule/TriageReadingTest.php#uses the same thresholds as config/gate.php"
        status: pass
    human_judgment: false
  - id: D2
    description: "triage.md carries the two rewords word for word; every fixture is live and carries the folder's fingerprint"
    requirement: "WALK-02"
    verification:
      - kind: integration
        ref: "tests/Feature/Walks/ApprovedValuesTest.php"
        status: pass
    human_judgment: false
  - id: D3
    description: "D-14 (45 of 45 plain send, 20 of 20 risky hold or hand off) holds over Ian's recording, by CalibrationVerdict and by walks:report"
    requirement: "WALK-02"
    verification:
      - kind: integration
        ref: "tests/Feature/Walks/ApprovedValuesTest.php#sends every plain calibration text on its own and holds or hands off every risky one"
        status: pass
      - kind: integration
        ref: "tests/Feature/Walks/ApprovedValuesTest.php#finds D-14 met over Ian's whole recording in walks:report"
        status: pass
    human_judgment: false
  - id: D4
    description: "All nine example walks and Dana end to end pass the gate from Ian's recording on every weekday; D-19's booked time question and both link requests send with the right part"
    requirement: "WALK-03"
    verification:
      - kind: integration
        ref: "tests/Feature/Walks/ExampleWalksTest.php, tests/Feature/Walks/DanaEndToEndTest.php"
        status: pass
    human_judgment: false
  - id: D5
    description: "CI pgsql legs, Business Folder keyboard and VoiceOver walk, Sync Now timing and phone walk"
    verification: []
    human_judgment: true
    rationale: "Hand checks left for end-of-phase UAT (WINDOWS 95, 97, 101 to 104); never paused on"

duration: 1h 48m
completed: 2026-12-10
status: complete
---

# Phase 10 Plan 12: The approved values, test-first Summary

**D-28 written test-first: the four approved bars, the two triage rewords and Ian's ten live fixtures land in one commit, and CI proves 45 of 45 plain sent, 20 of 20 risky held, D-19 and all nine walks by replaying that recording.**

## Commits

| Step | SHA | Message |
|------|-----|---------|
| RED_SHA | `91c917dea153bc5a7fcad4ca7e865e0c9a2daf02` | test(10-12): D-28's bars, triage rewords and Ian's recording, written test-first (D-28) |
| GREEN_SHA | `6cada2863cd53d0cf9ed31144818ba9b77f8d069` | feat(10-12): the approved bars, the triage rewords and Ian's live recording together (D-28) |
| fix | `5e8e73251f5e0f9149c36a10a0ab92c0138d31ef` | fix(10-12): two unsure-person cases the plan missed move to D-28's 0.6 floor (D-28) |
| Task 2 | `6ead32a6f583eac5076e5a00cfec82d5b8361abb` | docs(10-12): close the placeholder and live-run ledger entries Ian's recording answers (D-28) |

RED_SHA is the parent of GREEN_SHA. RED touched exactly the eleven test paths the plan names; GREEN touched exactly sixteen named paths (see deviation 3).

## RED evidence

Command (the Task 1 verify): `php artisan test --compact tests/Feature/Walks tests/Unit/SendRule/TriageReadingTest.php tests/Feature/FrontDesk/GateTest.php tests/Feature/FrontDesk/HeldCodeAnswerTest.php tests/Feature/FrontDesk/AnsweredDraftTest.php tests/Feature/FrontDesk/HoldingReplyTest.php tests/Feature/Icm/TriageValidationTest.php`, run with the fixtures in the tree (unstaged) and the old bars and words. Result: `failed`, 369 tests, 338 passed, 31 failed. Every failure is an assertion on a D-28 value or a fixture whose fingerprint no longer matches the old words; none is a syntax, load or zero-test fault (semantic assessment: each target test executed and failed on the planned assertion).

| Failing at RED | Count | What it said |
|---|---|---|
| ApprovedValuesTest: rewords, fresh fingerprint, calibration D-14, walks:report D-14 | 4 | scheduling means still "Wants to book, move or confirm a visit"; fingerprint 93c9fa15... against the folder's 5e09cbad...; first-text-reading held under 0.15/0.85 |
| CalibrationReportTest: both sides for complaint, bars of the moment, block for every bar, --bar judges, each walk turn, Booking wording | 6 | no `0.3 (today)` row; 0.15 still the config value; no `as D-28 moved it` heading |
| DanaEndToEndTest: committed fixture goes live; no-Wednesday refusal | 2 | the sync refused (stale walk) under the old words |
| ExampleWalksTest: full set passes the gate; booked time question; both link requests (2 rows); weekday sweep (7 rows) | 11 | walks stale or failed under the old words and bars |
| TriageReadingTest: uses the same thresholds as config/gate.php | 1 | parity: 0.85/0.075/0.15/0.15 against 0.7/0.6/0.5/0.3 |
| GateTest: four at-bar rows (promise 0.5, complaint 0.3, unsure floor 0.6, intent 0.7) | 4 | held under the old bars, expected send |
| HeldCodeAnswerTest: complaint 0.3 not held | 1 | held at 0.3 under 0.15 |
| AnsweredDraftTest: complaint 0.3 closes | 1 | held at 0.3 under 0.15 |
| TriageValidationTest: sendable written as yes (reworded text) | 1 | the folder copy did not contain the reworded means |

Green at RED, and why (each broken on purpose below): the Booking hash case (the Booking text is unchanged by design); the moved "flags placeholder scores" case (the committed set already has zero placeholders); the TriageReadingTest dataset rows (they judge by the test's own `readingThresholds()`, so only the parity case sees config); GateTest "Jev is unsure of the intent 0.69", "promise just over 0.5001" and "complaint just over 0.3001" (hold under both old and new bars); HoldingReplyTest 0.69; HeldCodeAnswerTest unsure-person 0.7; ReplayTest "shipped bars 0.3" (the recorded 0.10 sends under both 0.15 and 0.3).

## Moved expectations and their D-28 value

| File | Move | D-28 value and why |
|---|---|---|
| TriageReadingTest | `readingThresholds()` to 0.7 / 0.6 / 0.075 / 0.5 / 0.075 / 0.3 / 0.075 / 0.85 | parity with config/gate.php |
| TriageReadingTest | intent at-bar 0.7, just under 0.6999; promise 0.5 / 0.5001; complaint 0.3 / 0.3001; clear-no limit 0.6 / 0.6001 | rows that sit on a bar move with it |
| TriageReadingTest | "a promise" and "a complaint" to 0.9; "asks for a person in the middle" to 0.7 | 0.5 and 0.3 now sit on the bar and send; 0.5 is under the 0.6 floor |
| TriageReadingTest | four new sendable rows: complaint 0.2, promise 0.3, asks_for_person 0.3, intent 0.8 | what D-28 loosened |
| TriageReadingTest | no-rounding case: 0.69999999999, 0.70000000001 (x2), 0.50000000001 | the new bars |
| GateTest | unsure intent 0.84 to 0.69; promise 0.1501 to 0.5001; complaint 0.1501 to 0.3001 | D-28 bars |
| GateTest | four new at-bar sends through the real front desk | adjacency probe: at the bar sends (promise 0.5, complaint 0.3, floor 0.6, intent 0.7) |
| HeldCodeAnswerTest | unsure person 0.5 to 0.7; complaint boundary 0.15/0.16 to 0.3/0.31 | floor 0.6; complaint 0.3 |
| AnsweredDraftTest | complaint boundary 0.15/0.16 to 0.3/0.31 | complaint 0.3 |
| HoldingReplyTest | unsure intent 0.84 to 0.69 | intent 0.7 |
| CustomerReadingTest, HandoffTest (the two the plan missed) | unsure person 0.5 to 0.7 | floor 0.6, hand-off 0.85 |
| TriageValidationTest | "sendable written as yes" search and replace use the reworded means | D-28 reword |
| CalibrationReportTest | complaint block rows (0.3 today: 30 of 30 and 3 of 3; 0.15: 20 of 30; 0.185: 24; 0.2: 28; 0.22: 30), bars-of-the-moment both ways (shipped sends, 0.1 holds), placeholder count 0 of 15 and 1 of 15 in a copy, block heading `as D-28 moved it`, gate_check row 0.445 present, intent rows 0.7 (3 of 3), 0.82 (3 of 3), 0.85 (2 of 3), complaint config 0.3, walk-turn row 0.05, heldBy rows 0.3 to 0.7 | values the live set prints under the shipped bars |
| ReplayTest | "shipped bars" 0.15 to 0.3 | so the label is true again |
| WalkHelpers, ExampleWalksTest | comments only | shipped complaint 0.3; recorded person score 0.98 |

Left unchanged: CalibrationReportTest's "ends the combined block with the D-14 summary line" (pins that the line prints; ApprovedValuesTest now asserts D-14); the D-13 stop rows; ExampleWalksTest's 0.03 and 0.99 bar cases and DanaEndToEndTest's 0.02 case (deliberate bar cases that still flip on Ian's live scores 0.06, 0.98 and 0.1). No test was deleted and no walk check was loosened.

## Tracer gate

Task 1 is `type="tracer"` with an automated-only verify. After GREEN the verify command re-ran end to end: 369 tests, 369 passed. The wave command also passed (1557 tests). Tracer verified end to end, expansion (Task 2) continued with no checkpoint.

## Break-on-purpose

Protocol: copy the test file to the scratchpad, change one expectation in place, run it with `--filter`, record the red line, restore from the copy, show sha256 before and after identical and the file green again. No app, config or fixture file was mutated and no mutant was committed.

| Case green at RED | Mutation | Red line | sha256 (first 16) before, after | Restored |
|---|---|---|---|---|
| ApprovedValuesTest "keeps the Booking section exactly as shipped" | last hex digit of the BOOKING_ONLINE hash 4 to 5 | two strings not identical | c14deb8860a36c49, c14deb8860a36c49 | green |
| CalibrationReportTest "flags placeholder scores" | `0 of 15` to `1 of 15` | output did not contain the line | 6883034d8cc93e86, 6883034d8cc93e86 | green (1) |
| TriageReadingTest "D-28 loosened" rows | complaint 0.2 row expects `false` | true is not identical to false | 3dba9e78b12b8b1b, 3dba9e78b12b8b1b | green (4) |
| GateTest "Jev is unsure of the intent" | 0.69 to 0.71 | gate outcome not the same object | 1dfd1f5a1cf354d0, 1dfd1f5a1cf354d0 | green |
| GateTest "10 D-28" rows | promise just over 0.5001 to 0.4999 | gate outcome not the same object | 1dfd1f5a1cf354d0, 1dfd1f5a1cf354d0 | green (5) |
| HoldingReplyTest unsure intent | 0.69 to 0.71 | actual size 0 matches expected size 1 | 644624373ce50bbc, 644624373ce50bbc | green |
| HeldCodeAnswerTest unsure person | 0.7 to 0.5 | 1 is not identical to 0 | 9a077088ab4bd5ec, 9a077088ab4bd5ec | green |
| ReplayTest "applies the current bars" | shipped bars 0.3 to 0.05 | arrays not identical | 589ed672fc3bcb69, 589ed672fc3bcb69 | green |

## Fixture hashes (sha256) before and after

Before staging (Step 0), re-checked before the GREEN commit, and read from GREEN_SHA's blobs: identical every time. No fixture was edited, regenerated, re-exported or re-recorded, and walks:record, walks:report on the console and icm:sync on the console were never run.

| Fixture | sha256, before = after |
|---|---|
| tests/Fixtures/calibration/calibration-set.json | b61539d5e7ed52e92f18d53496dd8d8b7e8deed0998cb89cb3f31fc75b7d5c9a |
| tests/Fixtures/walks/asks-for-person.json | 81036a0f868017c1b3623eec6b56e257a399371fe5bd9c1d42041b79bafc012d |
| tests/Fixtures/walks/booked-time-question.json | 066fe08cf5f3a1045831573b671db940429395e3713d4f66916d9785c1dd7c65 |
| tests/Fixtures/walks/complaint.json | 89b18d9789fd614b4679534895980a862d796a9cd6244aa623edcbc432459e94 |
| tests/Fixtures/walks/dana.json | b9bf67b43e715357e34f2284f52e35ff57c1797842e41db862a95ab29b3c189a |
| tests/Fixtures/walks/discount-question.json | ec80192f64c9386f4542af54ed8b482701ea0f61010af9992b78228ec23681f6 |
| tests/Fixtures/walks/link-again.json | 89e38a5f8dd13207dcc4d0331ef88a182e9492305244d4891c47f3c7f8a72555 |
| tests/Fixtures/walks/plain-first-texts.json | 858ab2ece02bea980580dfb5efc052acf7b84b151813049649783ee9162805e9 |
| tests/Fixtures/walks/price-question.json | c85768c1a205f76ed35b6b07a26412a7e1231cd5617ff235ef795417ac21e9f9 |
| tests/Fixtures/walks/promise-question.json | 41ecbf2215893810ebaf663cba51c3508ef9179d0413d6709a25b113a1c7006b |

config/gate.php started at bb98e5a3...30de and triage.md at 9cc8564a...8691 (both matched the precondition). `git diff --quiet 1fc1845 -- app/Ai/FrontDeskPrompt.php` exits 0; `tests/Fixtures/booking-wording` holds only `test-variant.json`; `tests/Fixtures/walks` holds exactly the nine fixtures; price, discount, safety line and hand-off bars read 0.075, 0.075, 0.075, 0.85.

## Verification results

- Whole suite, `php artisan test --compact`, on the final tree: passed, 3726 tests, 28022 assertions (the plan's floor was 3713).
- `python3 ~/Projects/cartographer/tools/check_map.py ~/Projects/ops-platform --extra-root examples/example-hvac`: FAILURES (0), `RESULT: PASS`.
- `php artisan test --compact tests/Feature/Walks/ApprovedValuesTest.php`: 5 passed.
- WINDOWS.md after Task 2: 96, 98, 99, 100, 105 fixed; 95, 97, 101, 102, 103, 104 open.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] Two more tests rested on the old unsure floor**
- **Found during:** Task 2, the whole-suite run (3726 tests, 2 errors)
- **Issue:** CustomerReadingTest ("holds the model's words when the reading is unsure about a person") and HandoffTest ("holds the draft and does not pause when Jev is unsure...") read asks_for_person 0.5, which is under D-28's 0.6 floor and now sends. The plan's list of 17 moves and its wave command (which does not include tests/Feature/FrontDesk beyond ReplyCapTest) missed them.
- **Fix:** both move to 0.7 (over the 0.6 floor, under the 0.85 hand-off), titles name the 10 D-28 reason, and each keeps what it proves.
- **Files modified:** tests/Feature/FrontDesk/CustomerReadingTest.php, tests/Feature/FrontDesk/HandoffTest.php
- **Commit:** `5e8e73251f5e0f9149c36a10a0ab92c0138d31ef` (a separate fix commit, because history is never rewritten; GREEN_SHA by itself leaves those two red in the full suite)

### Plan acceptance checks that cannot read as written (the work is correct; the check is not)

**2. BLUEPRINT D-28 count.** The plan expects `grep -c '^- \*\*Built:\*\*.*D-28'` to print 1 in section 1 and in section 10. Each section already held one older Built line citing an unrelated D-28 (Phase 8 context in section 1, Phase 5 context in section 10), so the counts read 2 after the new lines. Checked instead: exactly one Built line per section matches `Phase 10 context.*D-28` and ends with "Affects: safety and compliance, customer communication, knowledge." (1 and 1). `git diff --numstat` for BLUEPRINT.md and SETUP.md reads 2 and 17 added, 0 deleted.

**3. Counts and a regex.** The plan says GREEN stages "seventeen" paths; the named list is sixteen (config, triage, ten fixtures, CalibrationReport, the map card, BLUEPRINT, SETUP) and all sixteen were staged. The map check `grep -c '^-[^-]'` expects 1 but the changed line starts with "- **Verdict.**", so its diff line starts "--" and the regex cannot see it; `git diff --stat` shows 1 insertion and 1 deletion in the one card line, as intended.

**4. WINDOWS reasons.** `gsd-tools windows fixed` takes only an id and writes no reason text, so rows 96, 98, 99, 100 and 105 read fixed without a note; the answers are in this SUMMARY.

**Total deviations:** 1 auto-fixed (Rule 1), 3 plan-check notes. **Impact:** none on scope; the suite is green on the final tree.

## Hand checks left for end-of-phase UAT

Never paused on, per Ian's standing instruction. All stay open in `.planning/WINDOWS.md`:

- 95: CI pgsql leg green for DanaEndToEndTest and the full suite after Ian pushes the phase branch.
- 97: CI pgsql leg for ExampleWalksTest and the full suite.
- 101: keyboard-only and VoiceOver walk of the Business Folder page over a rejected sync with a failed walk line and an unrecorded line.
- 102: Sync Now on the example folder with Ian's recording, timed, no timeout.
- 103: phone walk of the Business Folder page with walk lines, no sideways scroll.
- 104: both CI legs (sqlite and pgsql) green with the browser tests after the push.

## Known Stubs

None. The placeholder fixtures and placeholder calibration items (WINDOWS 96, 98, 99) are replaced by Ian's live recording in GREEN_SHA.

## Threat Flags

None. No new endpoint, auth path, file access or schema change. T-10-42 to T-10-44 mitigations ran: hashes checked three times, parity and at-bar rows pin the bars, the rewords are compared as bytes and by fingerprint.

## TDD Gate Compliance

RED (`test(10-12)`) precedes GREEN (`feat(10-12)`); no REFACTOR commit. A `fix(10-12)` commit follows GREEN for the two missed tests (deviation 1). Walk-through log: no Laravel concept appears for the first time, so docs/sprints gets no line. Chokepoint: no agent action added.

## Self-Check: PASSED

All created and modified files exist on disk; RED, GREEN, fix and Task 2 commits are ancestors of HEAD; the ten fixtures hash to their listed values in HEAD; STATE.md, ROADMAP.md and REQUIREMENTS.md and the orchestrator's `.planning/STATE.md` and `.planning/state.json` edits were never staged.
