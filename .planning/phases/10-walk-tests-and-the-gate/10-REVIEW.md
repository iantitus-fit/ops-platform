---
phase: 10-walk-tests-and-the-gate
reviewed: 2026-12-10T00:00:00Z
depth: standard
files_reviewed: 111
files_reviewed_list:
  - app/Actions/RunFrontDesk.php
  - app/Ai/BookingSectionWording.php
  - app/Ai/FrontDeskPrompt.php
  - app/Ai/RecordingFrontDeskAgent.php
  - app/Ai/ReplayFrontDeskAgent.php
  - app/Console/Commands/IcmSync.php
  - app/Console/Commands/WalksRecord.php
  - app/Console/Commands/WalksReport.php
  - app/Enums/MessageKind.php
  - app/Icm/Changelog.php
  - app/Icm/FolderSync.php
  - app/Icm/Loader.php
  - app/Icm/SyncResult.php
  - app/Icm/Validator.php
  - app/Icm/WalkFileChecks.php
  - app/Icm/Walks/BookingWordingRun.php
  - app/Icm/Walks/CalibrationItem.php
  - app/Icm/Walks/CalibrationReport.php
  - app/Icm/Walks/CalibrationSet.php
  - app/Icm/Walks/CalibrationVerdict.php
  - app/Icm/Walks/CalibrationWalkSource.php
  - app/Icm/Walks/CaptureDispatchInbound.php
  - app/Icm/Walks/ScratchWorld.php
  - app/Icm/Walks/WalkCandidate.php
  - app/Icm/Walks/WalkCheck.php
  - app/Icm/Walks/WalkCheckKind.php
  - app/Icm/Walks/WalkClock.php
  - app/Icm/Walks/WalkFailure.php
  - app/Icm/Walks/WalkFile.php
  - app/Icm/Walks/WalkFingerprint.php
  - app/Icm/Walks/WalkGate.php
  - app/Icm/Walks/WalkGateEntry.php
  - app/Icm/Walks/WalkGateResult.php
  - app/Icm/Walks/WalkOutcome.php
  - app/Icm/Walks/WalkResult.php
  - app/Icm/Walks/WalkRunner.php
  - app/Icm/Walks/WalkStep.php
  - app/Icm/Walks/WalkStepKind.php
  - app/Icm/Walks/WalkTape.php
  - app/Icm/Walks/WalkTurnObservation.php
  - app/Icm/Walks/WalkWorldReader.php
  - app/Icm/Walks/WalkWorldState.php
  - app/Models/WalkRecording.php
  - app/SendRule/FakeClassifier.php
  - app/SendRule/RecordingClassifier.php
  - app/SendRule/ReplayClassifier.php
  - config/gate.php
  - database/factories/WalkRecordingFactory.php
  - database/migrations/2026_11_21_000001_create_walk_recordings_table.php
  - docs/BLUEPRINT.md
  - docs/SETUP.md
  - docs/SPEC.md
  - docs/sprints/sprint-1.1.md
  - examples/example-hvac/CLAUDE.md
  - examples/example-hvac/rules/triage.md
  - examples/example-hvac/tests/asks-for-person.md
  - examples/example-hvac/tests/booked-time-question.md
  - examples/example-hvac/tests/complaint.md
  - examples/example-hvac/tests/dana.md
  - examples/example-hvac/tests/discount-question.md
  - examples/example-hvac/tests/link-again.md
  - examples/example-hvac/tests/plain-first-texts.md
  - examples/example-hvac/tests/price-question.md
  - examples/example-hvac/tests/promise-question.md
  - examples/example-hvac/tests/README.md
  - map/objects/conversations/conversation-and-pause.md
  - map/objects/folder/agent-file-and-version.md
  - map/objects/messages/message-and-verdict.md
  - map/processes/answer-inbound.md
  - tests/Feature/Booking/BookingSendTest.php
  - tests/Feature/Filament/BusinessFolderPageTest.php
  - tests/Feature/Filament/BusinessFolderWalkLinesBrowserTest.php
  - tests/Feature/FrontDesk/AnsweredDraftTest.php
  - tests/Feature/FrontDesk/CustomerReadingTest.php
  - tests/Feature/FrontDesk/GateTest.php
  - tests/Feature/FrontDesk/HandoffTest.php
  - tests/Feature/FrontDesk/HeldCodeAnswerTest.php
  - tests/Feature/FrontDesk/HoldingReplyTest.php
  - tests/Feature/FrontDesk/ReplyCapTest.php
  - tests/Feature/Icm/TriageValidationTest.php
  - tests/Feature/Icm/WalkFileTest.php
  - tests/Feature/Icm/WalkGateTest.php
  - tests/Feature/Rooms/RoomOwnershipTest.php
  - tests/Feature/Rooms/RouterClaimTest.php
  - tests/Feature/Walks/ApprovedValuesTest.php
  - tests/Feature/Walks/CalibrationReportTest.php
  - tests/Feature/Walks/DanaEndToEndTest.php
  - tests/Feature/Walks/ExampleWalksTest.php
  - tests/Feature/Walks/ReplayTest.php
  - tests/Feature/Walks/ScratchWorldTest.php
  - tests/Feature/Walks/WalkClockTest.php
  - tests/Feature/Walks/WalkFingerprintPromptTest.php
  - tests/Feature/Walks/WalkHelpers.php
  - tests/Feature/Walks/WalksRecordCommandTest.php
  - tests/Feature/Walks/WalkStepsTest.php
  - tests/Fixtures/booking-wording/test-variant.json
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
  - tests/Pest.php
  - tests/Unit/Icm/WalkCheckTest.php
  - tests/Unit/Icm/WalkFingerprintTest.php
  - tests/Unit/Icm/WalkWordsTest.php
  - tests/Unit/SendRule/TriageReadingTest.php
findings:
  critical: 0
  warning: 4
  info: 4
  total: 8
status: issues_found
---

# Phase 10: Code Review Report

**Reviewed:** 2026-12-10
**Depth:** standard
**Files Reviewed:** 111
**Status:** issues_found

## Summary

I read all of app/, config/gate.php, the migration, the factory and the test helpers in full. I skimmed the test files and the docs, and checked the fixtures and examples for secrets, real phone numbers and email addresses (there are none; the only matches are script hashes). I did not propose any change to the fixtures or to the bar numbers.

I ran the walk and WalkGate test files (tests/Feature/Walks, tests/Unit/Icm, tests/Feature/Icm/WalkGateTest.php and WalkFileTest.php). All 400 tests pass, so the findings below are gaps the tests do not cover, not failing tests.

The central design holds up. HTTP is shut in replay, the text channel is resolved per call from config, the database, cache, queue, clock and records folder are all swapped and restored, and the bars are read from config at the moment of use. I found no way for a replayed walk to reach a live row or a real phone.

The defects are in four places:
- The gate does not notice when the front desk crashes inside a walk.
- The recording's turn keys do not match what the script hash claims to cover.
- `ScratchWorld::close()` is not exception-safe.
- One owner-typed value can crash the sync with a TypeError.

## Warnings

### WR-01: A front desk crash inside a walk is swallowed, so a walk can pass or record on a partial run

**File:** `app/Icm/Walks/WalkRunner.php:281-289` (with `app/Jobs/ProcessInbound.php` `handle()` and `app/Icm/Walks/WalkWorldReader.php:75,122`)

**Issue:** `customerSays()` runs `ProcessInbound::handle()` by hand. That method catches every `Throwable` (other than `NoActiveVersion`), calls `report()`, writes a `front_desk_failed` owner alert and returns normally. A real bug in the candidate path, such as a TypeError, a malformed structured reply or a missing tape key shape, therefore never reaches `WalkGate::play()`'s `catch (Throwable)`. The gate's stated rule is "a walk that cannot run at all is an entry that refuses activation (Errored)", and that rule does not hold for this crash path.

The runner then sees a quiet step plus an owner alert, and two consequences follow:
1. **Replay.** `WalkWorldReader::turn()` sets `ownerAlerted` from any `OwnerAlert` row, and `world()` sets `ownerAlertedInWalk` from `OwnerAlert::query()->exists()`, regardless of reason. A walk whose only check is `owner alerted` (valid under the vocabulary) passes when the front desk crashed. The shipped walks combine `owner alerted` with other checks, so they would fail, but the check itself is conflated with `front_desk_failed`.
2. **Record.** `RecordingFrontDeskAgent` only calls `noteRecordingFailure` for `FrontDeskUnavailable`. Any other exception is swallowed by `ProcessInbound`, the turn gets no agent entry, `recordingFailures()` stays empty, and `WalksRecord` stores the half-made tape. This breaks the command's promise that "a walk where the model or Jev did not answer is not stored". At the next sync that walk shows as "needs a new recording" with no explanation.

**Fix:** After each step in `play()`, once the exhausted check has passed, look for a `front_desk_failed` alert made in the step. Treat that as an error, for example:
```php
// in play(), after the $tape->exhausted() check
if (OwnerAlert::query()->where('id', '>', $before['alert'])->where('reason', AlertReason::FrontDeskFailed->value)->exists()
    && $tape->recordingFailures() === []) {
    throw new RuntimeException('the front desk stopped with an error in turn '.$step->turn);
}
```
In `record()`, call `$tape->noteRecordingFailure('the front desk', ...)` instead of throwing, so the command refuses to store the tape. Also exclude `AlertReason::FrontDeskFailed` from the `ownerAlerted` and `ownerAlertedInWalk` reads, so `owner alerted` means the owner was alerted by the behaviour under test.

### WR-02: Recording turns are keyed by script position, but the script hash ignores everything except customer texts

**File:** `app/Icm/Walks/WalkFile.php:36-39`, `app/Icm/Walks/WalkRunner.php:283`, `app/Icm/Walks/WalkFingerprint.php:27-30`

**Issue:** `WalkFingerprint::scriptHash()` is documented to cover "the customer's turns and nothing else", so that changing a wait, a booking or a check does not invalidate a recording (10 D-05). The tape, however, is keyed by `$step->turn`, which is the item's position in the whole script (`$index + 1`, waits and bookings included). `tests/Fixtures/walks/booked-time-question.json` shows it: its keys are `1, 2, 3, 5`, because the `books` item sits at position 4.

Adding, removing or moving any `wait` or `books` item that comes before a later `says` item changes the hash of nothing but shifts that text's tape key. For example, adding `- wait: 1 hour` before the last `says` leaves the hash unchanged, and the replay then asks for key 6, which does not exist. The walk ends as `NeedsRecording` and the sync is refused with "this walk needs a new recording. Recording it is Ian's step". The rule the hash was designed to give is that such edits do not need a re-record. It fails closed, so nothing unsafe ships, but it blocks the owner's unrelated edits on a manual step. The two owner lines never explain the cause.

**Fix:** Key the tape by the customer-turn ordinal (the n-th `says`), not the script position. Give `WalkStep` a `sayOrdinal` field, or have `customerSays()` call `$tape->startTurn($ordinal)`. Existing fixtures would then need re-keying, which is Ian's re-export, not an edit here. Or, if keeping position keys is intended, fold the positions of the `says` items into `scriptHash()` so the hash matches what the recording depends on, and correct the D-05 wording.

### WR-03: `ScratchWorld::close()` is not exception-safe, so one failing restore leaves the app on the scratch connection

**File:** `app/Icm/Walks/ScratchWorld.php:168-179` (and `95-100`)

**Issue:** `close()` sets `$closed = true` and then runs the restore closures in a `while (array_pop)` loop with no `try/catch`. If any restore throws, the loop stops and the remaining restores never run. For example, `DB::purge('walk')`, `Cache::forgetDriver` or the container re-bind could throw. A second `close()` call is a no-op because `$closed` is already true. The class promises "close() puts every part of the real app back"; this holds only while every restore succeeds. The restores run in reverse order, so the clock restore, which was registered first, is the last to run.

The consequence is most serious for the first restores to run (the container entries, the cache, the queue and the database): if one throws, `DB::setDefaultConnection($previousDefault)` might never run. In a long-lived process (a queue worker or the Sync Now request) every later query would then hit an empty in-memory database. In `open()`, `catch (Throwable) { $world->close(); throw $exception; }` has the same problem: a throwing `close()` replaces the original exception.

**Fix:** Run every restore, remember the first failure and rethrow it afterwards:
```php
$failure = null;

while (($restore = array_pop($this->restores)) !== null) {
    try {
        $restore();
    } catch (Throwable $exception) {
        $failure ??= $exception;
    }
}

if ($failure !== null) {
    throw $failure;
}
```
In `open()`, wrap the `close()` call so the original exception is the one rethrown.

### WR-04: An absurdly large `wait` crashes the sync with a TypeError instead of a plain refusal

**File:** `app/Icm/Walks/WalkStep.php:28-39` (called from `app/Icm/WalkFileChecks.php:184-191`)

**Issue:** `waitMinutes()` matches `\d+` with no length limit, casts to `int` (which saturates at `PHP_INT_MAX`), and multiplies by 1440. The product overflows to a float and the `?int` return type throws. I confirmed it:
```
WalkStep::waitMinutes("99999999999999999999 days")
TypeError: Return value must be of type ?int, float returned
```
`WalkFileChecks::waitProblem()` is meant to turn a too-long wait into "wait must be 14 days or less (you wrote ...)". For this value it throws instead, from inside `Validator::validate()`. The whole sync dies with a stack trace rather than a stored rejection, and the owner sees no plain line. Any digit string above roughly 6.4e15 reproduces it.

**Fix:** Bound the digits before multiplying, for example:
```php
if (preg_match('/^\s*(\d{1,6})\s+(minute|hour|day)s?\s*$/i', $text, $matches) !== 1) {
    return null;
}
```
A wait this long then falls through to "must be a number of minutes, hours or days". Six digits of days is already far over `MAX_WAIT_DAYS`, so `waitProblem()` still reports the limit for ordinary overshoots (for example "15 days").

## Info

### IN-01: Stale plan references in docblocks

**File:** `app/Icm/Walks/WalkOutcome.php:5-8`, `app/Icm/Walks/WalkResult.php:5-8`

**Issue:** These docblocks still say "the checks arrive in plan 10-04", "the gate sets this in plan 10-05" and "plan 10-04 fills the fingerprint in its last task". All of that is built now, so the comments describe a plan, not the code.

**Fix:** Reword each to state what the value means now, and drop the plan numbers.

### IN-02: `WalkGate::run()` takes a `$live` argument it never uses

**File:** `app/Icm/Walks/WalkGate.php:29`

**Issue:** The docblock says "a walk's result never depends on it", and nothing in the method reads it. `FolderSync::walks()` still passes `$active`. An unused parameter invites a reader to look for a dependency that is not there.

**Fix:** Remove the parameter and update `FolderSync::walks()` and the callers in tests.

### IN-03: `candidateForWalks()` repeats the load, validate, room-drop and compile steps of `sync()`

**File:** `app/Icm/FolderSync.php:53-80` and `391-414`

**Issue:** The two methods build the same sorted file list, the same `RoomDropChecks` merge and the same compile call. The docblock says the point is that a walk recorded against the candidate is played against "exactly what a sync would activate". Two copies of that sequence can drift: a check added to one is easy to miss in the other.

**Fix:** Extract the shared steps into one private method that returns the sorted files, the report and the active version, and use it from both.

### IN-04: `CaptureDispatchInbound` copies the parent's guard and claim

**File:** `app/Icm/Walks/CaptureDispatchInbound.php:27-45`

**Issue:** The class repeats `DispatchInbound::handle()`'s direction/author guard and its conditional `dispatched_at` claim, and replaces only the `ProcessInbound::dispatch()` call. If the real claim logic changes (for example a new guard), the walk keeps the old rules and nothing fails. The docblock says "the guard and the one conditional claim of dispatched_at are the parent's", but they are copied, not inherited.

**Fix:** Split the parent's push into a small protected method, `queue(Message $message): void`, that the capture class overrides. Then the capture class inherits the guard and the claim.

---

_Reviewed: 2026-12-10_
_Reviewer: Claude (gsd-code-reviewer)_
_Depth: standard_
