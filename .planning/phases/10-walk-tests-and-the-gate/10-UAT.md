---
status: complete
phase: 10-walk-tests-and-the-gate
source: [10-VERIFICATION.md]
started: 2026-12-10T19:10:00Z
updated: 2026-12-14T19:42:19Z
---

## Current Test

[testing complete]

## Tests

### 1. WINDOWS 101 and 94: keyboard-only and VoiceOver walk of the Business Folder page over a rejected sync that shows a failed walk line and an unrecorded line
expected: Each walk line is read in order under Last sync, focus order is unchanged, no new tab stop, each line is announced as plain text
result: pass
notes: |
  Ian, 2026-12-14, Chrome on macOS, local app on the example folder at cd14648b7f552d607c0147cec73a890c45b2e158.
  The rejected sync showed "tests/a-new.md: this walk has no recording yet. Recording it is Ian's step. v4 stays live." and "tests/price-question.md, turn 1: the reply did not carry the price sentence for AC repair. v4 stays live."
  Keyboard only: tab order identical before and after the refused sync, no stop on any walk line, Sync Now reachable.
  VoiceOver: under Last sync, the status line and then both walk lines were read in order as plain text.

### 2. WINDOWS 102: press Sync Now on the example folder with the shipped nine-walk set and time the gate
expected: Filament's loading state shows, no request timeout, the page ends on Live or the plain walk lines
result: pass
notes: |
  Ian, 2026-12-14. Sync Now on the example folder with the nine shipped walks and Ian's 2026-12-10 recording took about 5 seconds, no timeout, and ended Live as v4 (38 files) at 2026-12-14 12:19 Central.
  Ian confirmed 2026-12-14: the Sync Now button showed Filament's spinning loading state for the whole sync.

### 3. WINDOWS 103: phone walk of the Business Folder page with walk lines showing
expected: No sideways scroll on a real phone; looks-only findings go to .planning/todos/pending/2026-10-17-phone-design-pass.md
result: pass
notes: |
  Ian, 2026-12-14, real phone. Both walk lines wrap inside the Last sync card and the page does not scroll sideways.
  One looks-only finding, written to .planning/todos/pending/2026-10-17-phone-design-pass.md under "From Phase 10 UAT (2026-12-14)" and not fixed this phase (CLAUDE.md visual direction): in the Files section three long paths (rooms/google_business_profile/CONTEXT.md, rooms/google_business_profile/categories.md, rooms/schedule_and_booking/CONTEXT.md) run past the card's right edge on a phone without causing page scroll.

### 4. WINDOWS 95, 97, 104 (also 89, 90, 92): after Ian pushes the phase branch, both CI legs (sqlite and pgsql) are green with the browser tests included
expected: DanaEndToEndTest, ExampleWalksTest, ReplyCapTest, ScratchWorldTest, WalkGateTest, the walk_recordings migration and BusinessFolderWalkLinesBrowserTest pass on Postgres as well as sqlite
result: pass
notes: |
  Ian, 2026-12-14. GitHub Actions run 48700970183 on cd14648b7f552d607c0147cec73a890c45b2e158: pest (sqlite) success and pest (pgsql) success, completed 2026-12-11T02:59Z.

### 5. Wording ruling on the error-stop owner line (10-UI-REVIEW gating finding 2, app/Icm/Walks/WalkGateResult.php:76): "tests/x.md: this walk stopped with an error before it finished. v3 stays live."
expected: Ian decides whether the line should name a next step like the unrecorded and needs-a-new-recording lines, or stay as written
result: pass
notes: |
  Ian's ruling, 2026-12-14: the line stays as written. No code change. Recorded against finding 2 in 10-UI-REVIEW.md.

## Summary

total: 5
passed: 5
issues: 0
pending: 0
skipped: 0
blocked: 0

## Gaps

None. Ledger rows closed by this UAT (2026-12-14): WINDOWS 89, 90, 92, 94, 95, 97, 101, 102, 103 and 104. Also WINDOWS 93: Ian's live run of 2026-11-28 to 2026-12-10 recorded and exported all nine walks and both variants against the live model and Jev (10 D-28, 10-12-SUMMARY.md).
