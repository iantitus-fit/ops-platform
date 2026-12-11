---
status: testing
phase: 10-walk-tests-and-the-gate
source: [10-VERIFICATION.md]
started: 2026-12-10T19:10:00Z
updated: 2026-12-10T19:10:00Z
---

## Current Test

number: 1
name: WINDOWS 101 and 94: keyboard-only and VoiceOver walk of the Business Folder page over a rejected sync that shows a failed walk line and an unrecorded line
expected: |
  Each walk line is read in order under Last sync, focus order is unchanged, no new tab stop, each line is announced as plain text
awaiting: user response

## Tests

### 1. WINDOWS 101 and 94: keyboard-only and VoiceOver walk of the Business Folder page over a rejected sync that shows a failed walk line and an unrecorded line
expected: Each walk line is read in order under Last sync, focus order is unchanged, no new tab stop, each line is announced as plain text
result: [pending]

### 2. WINDOWS 102: press Sync Now on the example folder with the shipped nine-walk set and time the gate
expected: Filament's loading state shows, no request timeout, the page ends on Live or the plain walk lines
result: [pending]

### 3. WINDOWS 103: phone walk of the Business Folder page with walk lines showing
expected: No sideways scroll on a real phone; looks-only findings go to .planning/todos/pending/2026-10-17-phone-design-pass.md
result: [pending]

### 4. WINDOWS 95, 97, 104 (also 89, 90, 92): after Ian pushes the phase branch, both CI legs (sqlite and pgsql) are green with the browser tests included
expected: DanaEndToEndTest, ExampleWalksTest, ReplyCapTest, ScratchWorldTest, WalkGateTest, the walk_recordings migration and BusinessFolderWalkLinesBrowserTest pass on Postgres as well as sqlite
result: [pending]

### 5. Wording ruling on the error-stop owner line (10-UI-REVIEW gating finding 2, app/Icm/Walks/WalkGateResult.php:76): "tests/x.md: this walk stopped with an error before it finished. v3 stays live."
expected: Ian decides whether the line should name a next step like the unrecorded and needs-a-new-recording lines, or stay as written
result: [pending]

## Summary

total: 5
passed: 0
issues: 0
pending: 5
skipped: 0
blocked: 0

## Gaps
