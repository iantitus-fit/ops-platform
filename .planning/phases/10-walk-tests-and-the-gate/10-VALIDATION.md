---
phase: "10"
slug: "walk-tests-and-the-gate"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
# audit-milestone §5.5 distinguishes NOT-VALIDATED (draft) from PARTIAL (validated + nyquist_compliant: false) (#2117)
status: validated
nyquist_compliant: true
wave_0_complete: true
created: "2026-11-21"
---

# Phase 10 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution. Source: `10-RESEARCH.md` § Validation Architecture.

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | Pest 5.3.1 on PHPUnit (`phpunit.xml`: sqlite `:memory:`, `QUEUE_CONNECTION=sync`, `CACHE_STORE=array`); Pest browser plugin with Playwright Chromium for the browser test |
| **Config file** | `phpunit.xml`; global setup `tests/Pest.php` (`->in('Feature')` beforeEach at :37-89) |
| **Quick run command** | `php artisan test --compact <path>` (the narrowest file the task touches) |
| **Full suite command** | `php artisan test --compact` |
| **Estimated runtime** | ~330 seconds locally (3347 tests at baseline); CI runs sqlite and pgsql legs |

---

## Sampling Rate

- **After every task commit:** the task's own test file(s), plus `php artisan test --compact tests/Unit/ArchitectureTest.php tests/Unit/AppointmentWritesTest.php` when a new class lands
- **After every plan wave:** `php artisan test --compact tests/Feature/Icm tests/Feature/Walks tests/Feature/Rooms tests/Feature/FrontDesk/ReplyCapTest.php tests/Unit` and `python3 ~/Projects/cartographer/tools/check_map.py ~/Projects/ops-platform --extra-root examples/example-hvac`
- **Before `/gsd-verify-work`:** full suite green on sqlite locally and on both CI legs
- **Max feedback latency:** 60 seconds for a task-level run

No task runs `walks:record` against a live provider, the live model or Jev. Every recording in tests is made with `FrontDeskAgent::fake()` and `FakeClassifier`.

---

## Per-Task Verification Map

Task IDs are filled by the planner; each row below is a requirement or decision that at least one task's `<automated>` verify must cover.

| Task ID | Plan | Wave | Requirement | Threat Ref | Secure Behavior | Test Type | Automated Command | File Exists | Status |
|---------|------|------|-------------|------------|-----------------|-----------|-------------------|-------------|--------|
| 10-01 | 10-01 | 2 | D-20 | — | booking_text does not count toward the reply cap; holding replies still count; life-safety still excluded; a paused conversation still refuses a booking text (D-21) | feature | `php artisan test --compact tests/Feature/FrontDesk/ReplyCapTest.php` | ✅ | ✅ green |
| 10-02 | 10-02 | 1 | WALK-01 | — | a valid walk file is typed, validated, compiled (two files both in `index.walk_test`); each broken field refused in plain words naming file and field; D-10 time without start refused | feature | `php artisan test --compact tests/Feature/Icm/WalkFileTest.php` | ✅ | ✅ green |
| 10-02 | 10-02 | 1 | WALK-01 | — | walk tests stay house-owned; T2/T3 fixtures edited only | feature/unit | `php artisan test --compact tests/Unit/Rooms/RoomRegistryTest.php tests/Feature/Rooms/RouterClaimTest.php tests/Feature/Rooms/RoomOwnershipTest.php` | ✅ | ✅ green |
| 10-03 | 10-03 | 2 | Isolation | — | a gate or record run sends no real text, writes no live row, alerts no owner, and restores DB, `icm.path`, test-now, bindings and channel driver | feature | `php artisan test --compact tests/Feature/Walks/ScratchWorldTest.php` | ✅ | ✅ green |
| 10-03 (10-12) | 10-03 | 2, 10 | D-02 | — | recorded RAW scores meet the CURRENT `config/gate.php` bars at gate time | feature | `php artisan test --compact tests/Feature/Walks/ReplayTest.php` | ✅ | ✅ green |
| 10-04 | 10-04 | 3 | D-04/D-05 | — | fingerprint stable, changes with prompt or triage questions; script hash changes only with customer turns | unit | `php artisan test --compact tests/Unit/Icm/WalkFingerprintTest.php` | ✅ | ✅ green |
| 10-03 | 10-03 | 2 | D-07 | — | frozen clock, default start, waits, previous test-now restored | feature | `php artisan test --compact tests/Feature/Walks/WalkClockTest.php` | ✅ | ✅ green |
| 10-02 (10-04) | 10-02 | 1, 3 | D-09/D-10 | — | each check phrase evaluates and fails in plain words | unit | `php artisan test --compact tests/Unit/Icm/WalkCheckTest.php` | ✅ | ✅ green |
| 10-05 (10-06, 10-07, 10-11) | 10-05 | 4-6 | WALK-02 | — | pass goes live as before; price and time failures refuse with previous version live; unrecorded owner/Ian forms; stale never refused and never shown to owner; first sync "Nothing is live yet." | feature | `php artisan test --compact tests/Feature/Icm/WalkGateTest.php` | ✅ | ✅ green |
| 10-06 (10-09) | 10-06 | 5, 8 | D-03 | — | `walks:record` (with fakes) stores replies and raw scores, sends nothing | feature | `php artisan test --compact tests/Feature/Walks/WalksRecordCommandTest.php` | ✅ | ✅ green |
| 10-07 (10-08) | 10-07 | 6, 7 | WALK-03 | — | Dana as a walk and as a feature test: appointment, owner alert, card, `records/today.md`, reminder queued | feature | `php artisan test --compact tests/Feature/Walks/DanaEndToEndTest.php` | ✅ | ✅ green |
| 10-08 (10-09, 10-12) | 10-08 | 7-10 | D-12 | — | every shipped example walk validates and runs green with scripted fakes, weekday-proof | feature | `php artisan test --compact tests/Feature/Walks/ExampleWalksTest.php` | ✅ | ✅ green |
| 10-09 (10-12) | 10-09 | 8, 10 | D-13/D-14 | — | the two-sided report shows both sides per candidate number and prints D-13's stop when no number separates | feature | `php artisan test --compact tests/Feature/Walks/CalibrationReportTest.php` | ✅ | ✅ green |
| 10-10 | 10-10 | 9 | Accessibility | — | walk lines read in order after the "Last sync" heading and status line, no new tab stop, no sideways scroll at 375, axe clean with contrast exempt (Phase 11 gap) | browser | `php artisan test --compact tests/Feature/Filament/BusinessFolderWalkLinesBrowserTest.php` | ✅ | ✅ green |
| 10-05 | 10-05 | 4 | Strings | — | no `!` or em dash in any gate-produced string | unit | `php artisan test --compact tests/Unit/Icm/WalkWordsTest.php` | ✅ | ✅ green |
| every plan | every | 1-10 | Map | — | cards citing changed files updated in the same commit | command | `python3 ~/Projects/cartographer/tools/check_map.py ~/Projects/ops-platform --extra-root examples/example-hvac` | ✅ | ✅ green |
| 10-12-01 | 10-12 | 10 | D-28 | T-10-42, T-10-43, T-10-44 | the approved bars, the two triage rewords and Ian's live recording land together; D-14 (45 of 45, 20 of 20) and D-19 hold by replay | feature | `php artisan test --compact tests/Feature/Walks tests/Unit/SendRule/TriageReadingTest.php tests/Feature/FrontDesk/GateTest.php tests/Feature/FrontDesk/HeldCodeAnswerTest.php tests/Feature/FrontDesk/AnsweredDraftTest.php tests/Feature/FrontDesk/HoldingReplyTest.php tests/Feature/Icm/TriageValidationTest.php` | ✅ | ✅ green |
| WR-01 (review) | 10-03, 10-04, 10-06 | — | WALK-02 | T-10-19, T-10-24 | a front desk crash inside a walk step (the `front_desk_failed` alert `ProcessInbound` makes) ends a replay as Errored, so the gate refuses with the previous version live; `walks:record` stores nothing for that walk; that alert never counts as owner alerted | feature | `php artisan test --compact tests/Feature/Icm/WalkGateTest.php tests/Feature/Walks/WalkStepsTest.php tests/Feature/Walks/WalksRecordCommandTest.php` | ✅ extend | ✅ green |
| WR-03 (review) | 10-03 | — | Isolation | T-10-10 | `ScratchWorld::close()` runs every restore when one throws and rethrows the first failure; a close that fails while `open()` backs out keeps the opening's own exception | feature | `php artisan test --compact tests/Feature/Walks/ScratchWorldTest.php` | ✅ extend | ✅ green |
| WR-04 (review) | 10-02 | — | WALK-01 | T-10-04 | a wait of more days, hours or minutes than an integer holds is refused with the plain "wait must be 14 days or less" line instead of a TypeError out of validation | feature | `php artisan test --compact tests/Feature/Icm/WalkFileTest.php` | ✅ extend | ✅ green |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

---

## Wave 0 Requirements

- [x] `tests/Pest.php`: strip `tests/` from the example-folder copy (:85-88), add `layExampleWalks()`, `minimalWalkFile()`, `seedRecording()`
- [x] `tests/Feature/Icm/WalkFileTest.php`, `tests/Feature/Icm/WalkGateTest.php`
- [x] `tests/Feature/Walks/`: `ScratchWorldTest`, `ReplayTest`, `WalksRecordCommandTest`, `WalkClockTest`, `DanaEndToEndTest`, `ExampleWalksTest`, `CalibrationReportTest`
- [x] `tests/Unit/Icm/`: `WalkFingerprintTest`, `WalkCheckTest`, `WalkWordsTest`
- [x] `tests/Feature/Filament/BusinessFolderWalkLinesBrowserTest.php`
- [x] `FakeClassifier` per-call sequence support
- [x] `database/factories/WalkRecordingFactory.php`

No new framework install.

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Ian's live recording and the bar / Booking wording decision | D-17 | Calls the live model and Jev; executors never run it | After execution: `walks:record` (and the calibration run) per client, read the two-sided report, approve bars and wording together; the follow-up plan writes them. Done: Ian ran it 2026-12-10 (D-28); plan 10-12 committed it |
| Keyboard-only and screen reader walk of the Business Folder page with walk lines | Accessibility | Automated checks catch only part of WCAG (CLAUDE.md) | UAT: VoiceOver over a rejected sync with a failed walk line and an unrecorded line. Done: Ian, UAT 2026-12-14 (10-UAT.md test 1), keyboard-only and VoiceOver passed |
| Sync Now finishes with the shipped example walk set inside the request | UI-SPEC loading backstop | Timing on real hardware | UAT: press Sync Now on the example folder after recording, note the time. Done: Ian, UAT 2026-12-14 (10-UAT.md test 2), about 5 seconds with the nine shipped walks, no timeout, ended Live |

---

## Validation Sign-Off

- [x] All tasks have `<automated>` verify or Wave 0 dependencies
- [x] Sampling continuity: no 3 consecutive tasks without automated verify
- [x] Wave 0 covers all MISSING references
- [x] No watch-mode flags
- [x] Feedback latency < 60s
- [x] `nyquist_compliant: true` set in frontmatter

**Approval:** validated 2026-12-10 (validate-phase audit after plan 10-12; full suite 3726 passed, check_map.py RESULT: PASS)

Re-validated 2026-12-14 by /gsd-validate-phase 10 after the code review fixes (WR-01 fb9b95a, WR-03 d8c741c, WR-04 27d86b9): each fix has its own row above, all in existing test files (WR-01's reader case is in `tests/Feature/Walks/WalkStepsTest.php`, which the 10-12-01 row's `tests/Feature/Walks` already runs). WR-02 and IN-01 to IN-04 are deferred by Ian (10-REVIEW-DISPOSITION.md) with no code change, so they add no row. Every mapped test file is green: 674 tests, 3277 assertions across 27 files, `tests/Unit/ArchitectureTest.php` and `tests/Unit/AppointmentWritesTest.php` included; the browser test 11 passed; check_map.py RESULT: PASS; full suite 3735 passed, 28062 assertions on SQLite. Both UAT rows under Manual-Only passed at UAT on 2026-12-14 (10-UAT.md, 5 of 5). No gaps, so no new test file.

## Validation Audit 2026-12-11

| Metric | Count |
|---|---|
| Gaps found | 0 |
| Resolved | 0 |
| Escalated | 0 |
