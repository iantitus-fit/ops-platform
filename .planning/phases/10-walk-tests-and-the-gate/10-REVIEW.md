---
phase: 10-walk-tests-and-the-gate
reviewed: 2026-12-14T00:00:00Z
depth: standard
files_reviewed: 9
files_reviewed_list:
  - app/Icm/Walks/ScratchWorld.php
  - app/Icm/Walks/WalkRunner.php
  - app/Icm/Walks/WalkStep.php
  - app/Icm/Walks/WalkWorldReader.php
  - tests/Feature/Icm/WalkFileTest.php
  - tests/Feature/Icm/WalkGateTest.php
  - tests/Feature/Walks/ScratchWorldTest.php
  - tests/Feature/Walks/WalkStepsTest.php
  - tests/Feature/Walks/WalksRecordCommandTest.php
findings:
  critical: 0
  warning: 2
  info: 0
  total: 2
status: issues_found
---

# Phase 10: Code Review Report (incremental re-review)

**Reviewed:** 2026-12-14
**Depth:** standard
**Files Reviewed:** 9
**Status:** issues_found

## Summary

This is a re-review of the changes since 99d8586 (commits 27d86b9, d8c741c and fb9b95a, plus their tests). I read each diff, then traced the changed code against `ProcessInbound`, `ReportFrontDeskFailure`, `RunFrontDesk`, `WalkFile`, `WalkFileChecks` and `FakeTextChannel`. I did not run the test suite.

Two of the three fixes fully resolve their findings. The WR-03 fix is only partly complete: it runs every restore closure, but each closure is still all-or-nothing inside. The new test's globals comparison leaves out exactly the state that proves this. `replay()` and `record()` also still have an exception-masking path that `open()` was given protection from.

## Prior findings

**Original WR-01** (front desk crash swallowed): RESOLVED

- **Replay.** `WalkRunner::play()` calls `frontDeskFailedSince($before)` after each step. It runs after the `exhausted()` check, so NeedsRecording still takes precedence over the tape-exhaustion crash. On a failure it throws a `RuntimeException`, which `WalkGate`'s `catch (Throwable)` turns into Errored. The new gate test covers this path, including the stored entry text and that the live version stays active.
- **Record.** It notes `noteRecordingFailure('the front desk', ...)` only when `recordingFailures()` is still empty. A `FrontDeskUnavailable` already noted by `RecordingFrontDeskAgent` is not double-reported. `walks:record` then stores nothing, and the new command test covers it.
- **Owner alerted.** Both `turn()` and `world()` now read through `alertsBesideFrontDeskFailures()`, so a crash alert can no longer satisfy `owner alerted`. The new unit test covers both reads.
- **Reason match.** `AlertReason::FrontDeskFailed` is also raised by `RunFrontDesk` for "reply could not be sent" and "customer opted out", and by `OutboundSender::refuseWithoutReading` when a reading lacks a field. The opted-out alert is not reachable in a walk, because the world's `FakeTextChannel` never has an opted-out number. The other two are the walk breaking too, so treating any `front_desk_failed` alert as a walk error is acceptable. The error line says "stopped with an error", which is slightly broader than what happened in those cases. I am not raising it as a finding.

**Original WR-03** (`ScratchWorld::close()` not exception-safe): PARTIALLY RESOLVED

The loop now runs every restore closure, rethrows the first failure after all have run, and `open()` reports a close failure while rethrowing the original exception. That covers the scenario the original finding described. Two gaps remain, listed as WR-05 and WR-06.

**Original WR-04** (oversized `wait` TypeError): RESOLVED

`waitMinutes()` strips leading zeros and caps digit length at 18. It also checks the value against `intdiv(PHP_INT_MAX, $minutesPerUnit)` before multiplying, so no float is ever produced. Anything too big returns `PHP_INT_MAX`, which `waitProblem()` refuses with the "14 days or less" line. I checked the edges and they hold:
- `0`, `000` and `0 days` still return 0.
- A 19-digit minutes value that would fit in an integer is also returned as `PHP_INT_MAX`, but it is far over the limit either way, so the owner sees the same line.
- `(int) $step->waitMinutes` in `timePasses()` cannot receive `PHP_INT_MAX`, because compiled walks are validated before the gate or `walks:record` parse them.

The new `WalkFileTest` cases cover days, hours and minutes, and a 15-day boundary.

## Warnings

### WR-05: Each restore closure is still all-or-nothing inside, and the new test hides it

**File:** `app/Icm/Walks/ScratchWorld.php:215-222, 274-281` (test: `tests/Feature/Walks/ScratchWorldTest.php:322-324`)

**Issue:** `close()` isolates failures between closures, but the cache closure bundles three restores (`Cache::setDefaultDriver`, `Cache::forgetDriver`, then the config rewrite that also puts `queue.default` back). The database closure bundles `setDefaultConnection`, `purge` and the config cleanup. If an early statement in a closure throws, the later ones never run. In the cache case that leaves `queue.default` as `sync` and `cache.stores.walk` in config. In a queue worker or a Sync Now request, jobs dispatched afterwards would run inline.

The new test confirms this. `scratchGlobalsBesideCacheAndHttp()` excludes `cache`, `walkCacheStore`, `queue` and `stray` from the before/after comparison. `queue` is excluded because the broken cache closure leaves it un-restored. The test therefore proves less than its title ("runs every restore") says, and it asserts nothing about the state the stated bug could corrupt.

**Fix:** Split each bundled closure into one `$this->restores[]` entry per swapped part, so each runs on its own. For example, register the queue-default restore and the cache config cleanup as separate entries. Then compare `queue` in the test, and make the broken cache manager throw only for the default-driver restore, so the independent queue restore is asserted to have run.

### WR-06: `replay()` and `record()` let a failing `close()` mask the real outcome

**File:** `app/Icm/Walks/WalkRunner.php:61-68, 91-108`

**Issue:** Both methods call `$world->close()` in a `finally` block. Since `close()` now rethrows the first restore failure, a throwing restore in `finally` replaces whatever the `try` was doing. If the walk was returning a normal result, the result is discarded. If the walk was throwing the new "the front desk stopped with an error in turn N" `RuntimeException` (or any other cause), that exception is lost. `open()` was fixed to protect against this, but these two call sites were not. The gate would still record Errored, but with the restore's message instead of the real cause, and a walk that actually passed would show as errored.

**Fix:** Mirror what `open()` does:
```php
} finally {
    try {
        $world->close();
    } catch (Throwable $closeFailure) {
        report($closeFailure);
    }
}
```
This reports the restore failure without hiding the walk's own outcome. If a restore failure should still stop the sync when nothing else went wrong, capture the `try` result first and rethrow after `close()`.

---

_Reviewed: 2026-12-14_
_Reviewer: Claude (gsd-code-reviewer)_
_Depth: standard_
