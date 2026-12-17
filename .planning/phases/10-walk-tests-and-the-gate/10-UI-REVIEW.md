# Phase 10 — UI Review

**Audited:** 2026-12-10
**Baseline:** 10-UI-SPEC.md (approved 2026-11-21; wording/order/a11y gate; looks deferred per CLAUDE.md visual-direction rule)
**Screenshots:** not captured (code-only audit; no dev server answered on localhost 3000, 5173 or 8080)
**Interaction captures:** off (workflow.ui_interaction_capture is false)
**Written by:** the orchestrator from the gsd-ui-auditor's returned report (the auditor returned its findings inline and did not write this file)

---

## Pillar Scores

| Pillar | Score | Key Finding |
|--------|-------|-------------|
| 1. Copywriting | 3/4 | Walk lines match the contract character for character; the error-stop owner line names no next step |
| 2. Visuals | 3/4 | No new markup; each walk line is one `<p>` in the existing "Last sync" list, as the contract asked. Unrendered |
| 3. Color | 2/4 | The inherited inline `#dc2626` falls below 4.5:1 on Filament's dark section background; walk lines inherit it (known Phase 11 must-fix) |
| 4. Typography | 3/4 | Filament defaults, no new sizes or weights; deferred to Phase 11 by contract |
| 5. Spacing | 3/4 | Filament defaults plus the existing inline flex gap; deferred to Phase 11 by contract |
| 6. Experience Design | 4/4 | State coverage and escaping match the contract; a browser test covers the walk lines |

**Overall: 18/24**

---

## Findings

### Gating (per CLAUDE.md: wording and contrast gate a phase)

1. **Contrast (Color).** `resources/views/filament/pages/business-folder.blade.php:81` renders each refusal line with `style="color: #dc2626;"` (also :41, :54). Red on the dark section background is below 4.5:1 and the panel keeps dark mode on; the new walk lines render through this `<p>`. Already recorded as a Phase 11 must-fix (`.planning/todos/pending/2026-10-17-phone-design-pass.md` line 55, ROADMAP). Known and deferred; the browser test runs axe with contrast exempt for this reason (10-10, T-10-41 accept).
2. **Owner line for a stopped walk (Copywriting).** `app/Icm/Walks/WalkGateResult.php:76` reads "tests/x.md: this walk stopped with an error before it finished. v3 stays live." The UI-SPEC does not specify this line, and unlike the unrecorded and needs-a-new-recording lines it says nothing about whose step is next. Suggested fix: a closing clause in the contract's style naming the next step.
   **Ruling (Ian, 2026-12-14, Phase 10 UAT test 5):** the line stays as written. No code change.

### Looks-only (to `.planning/todos/pending/2026-10-17-phone-design-pass.md`, not fixed this phase)

3. A rejected sync says "v3 stays live" three times (notification title, each walk line, changelog closing line). Ruling 6 keeps all three on purpose; a candidate for trimming in the wording pass.
4. Raw inline `style=` attributes throughout the page (flex gaps, link underline): the existing pattern, owned by Phase 11.
5. Typography, spacing and column width are Filament defaults; the contract defers all three and no deviation was found.

---

## Matches the contract

- Failure, unrecorded and needs-a-new-recording walk lines match character for character; the failure line carries D-11's shape "{file}, turn {n}: … {version} stays live."
- The Ian form (with `walks:record`) and the stale notes go to the changelog only: `WalkGateResult` splits `ownerLines`, `ianLines` and `staleNotes`; `FolderSync::rejectedByWalks` passes only owner lines to the page and notification.
- "Nothing is live yet." applied when no version is live (`liveClause`, `WalkGateResult.php:146`).
- D-10 walk-file refusal text (`WalkFileChecks::noStartTail()`) matches the contract.
- Escaping: notification body maps each line through `e()`; Blade escapes on the page; hidden characters marked via `HiddenCharacters::marked`.
- No new control, tab stop or section on the page.
- `tests/Feature/Filament/BusinessFolderWalkLinesBrowserTest.php` covers the walk lines (11 passed on 2026-12-10).

## Items for UAT (could not be verified without a running server)

- Phone width with no sideways scroll on long walk lines.
- The Sync Now loading state with the shipped example walk set (WINDOWS 102).
- Keyboard-only and screen reader walk over a rejected sync with walk lines (WINDOWS 101).

## Files audited

- `resources/views/filament/pages/business-folder.blade.php`
- `app/Filament/Pages/BusinessFolder.php`
- `app/Icm/Walks/WalkGateResult.php`
- `app/Icm/FolderSync.php`
- `app/Icm/WalkFileChecks.php`
- `.planning/phases/10-walk-tests-and-the-gate/10-UI-SPEC.md`
