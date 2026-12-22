---
phase: "11"
slug: "phone-design-pass"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
# audit-milestone §5.5 distinguishes NOT-VALIDATED (draft) from PARTIAL (validated + nyquist_compliant: false) (#2117)
status: draft
nyquist_compliant: false
wave_0_complete: false
created: "2026-12-22"
---

# Phase 11 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution. Seeded from `11-RESEARCH.md` § Validation Architecture.

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | Pest 5.3.1, with pest-plugin-browser 5.1.2 (Chromium via Playwright) and pest-plugin-arch 5.0.0 |
| **Config file** | `phpunit.xml`, `tests/Pest.php` (SQLite in tests) |
| **Quick run command** | `php artisan test --compact {the one test file the task changed}` |
| **Full suite command** | `php artisan test --compact` (Ian runs the full suite once the narrow tests pass) |
| **Estimated runtime** | ~30 to 90 seconds for a narrow file; browser files are the slow ones |

`workflow.tdd_mode` is true: each task writes its failing test first, and tests that quote changed words change before the code.

---

## Sampling Rate

- **After every task commit:** Run the narrow test file(s) the task changed
- **After every plan wave:** Run `php artisan test --compact tests/Feature/Filament tests/Feature/Rooms tests/Unit`
- **Before `/gsd-verify-work`:** Full suite must be green
- **Max feedback latency:** 120 seconds

---

## Per-Task Verification Map

Filled in from the PLAN files once planning completes. Requirement-level map from research:

| Task ID | Plan | Wave | Requirement | Threat Ref | Secure Behavior | Test Type | Automated Command | File Exists | Status |
|---------|------|------|-------------|------------|-----------------|-----------|-------------------|-------------|--------|
| TBD | TBD | TBD | DSGN-01 | — | Customer text escaped and hidden characters marked; nothing sends from the list | feature + unit | `php artisan test --compact tests/Feature/Filament/NeedsYouTest.php` | ❌ W0 | ⬜ pending |
| TBD | TBD | TBD | DSGN-01 | — | N/A | browser | `php artisan test --compact tests/Feature/Filament/NeedsYouBrowserTest.php` | ❌ W0 | ⬜ pending |
| TBD | TBD | TBD | DSGN-02 | — | Send, Discard, Take over, Hand back keep their code paths and checks | feature + browser | `php artisan test --compact tests/Feature/Filament/ConversationViewTest.php` | ✅ edit first | ⬜ pending |
| TBD | TBD | TBD | DSGN-03 | — | N/A | feature + browser | `php artisan test --compact tests/Feature/Filament/BusinessFolderPageTest.php` | ✅ edit first | ⬜ pending |
| TBD | TBD | TBD | DSGN-04 | — | Words only: what is held, sent or alerted does not change; stored gate data untouched | feature | `php artisan test --compact tests/Feature/FrontDesk/PriceSentenceTest.php tests/Feature/FrontDesk/GateVerdictTest.php` | ✅ edit first | ⬜ pending |
| TBD | TBD | TBD | DSGN-05 | — | N/A | browser + unit | `php artisan test --compact tests/Feature/Filament/ScheduleKeyboardTest.php` and a new `PhoneFitBrowserTest.php` | partly | ⬜ pending |
| TBD | TBD | TBD | A11Y-03 | — | N/A | browser | `php artisan test --compact tests/Feature/Rooms/TeamBootTest.php tests/Feature/Rooms/FrontDeskBootTest.php` | ✅ edit | ⬜ pending |
| TBD | TBD | TBD | D-18 | — | Typed owner reply records `resolved_by`; what is sent and when unchanged | feature | `php artisan test --compact` on the `SendOwnerReply` test file | ✅ edit first | ⬜ pending |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

---

## Wave 0 Requirements

- [ ] `tests/Feature/Filament/NeedsYouTest.php` and `NeedsYouBrowserTest.php`: band, retention, exit, empty and failed lines, poll focus
- [ ] `tests/Unit/ClockTextTest.php`, `ContactLabelTest.php`, `HeldReasonWordsTest.php`, `WaitingOnYouTest.php`
- [ ] A shared `axeInBothModes()` helper in `tests/Pest.php` beside `pageAxeReport()`
- [ ] Spikes before a shape is committed: the link's accessible name inside a `Stack`, empty-state polling, the `inDarkMode()->resize()` chain, the contact "empty term" DOM inspection, placeholder contrast
- [ ] Update `RoomClaimedWidgetsTest.php` (uses `DraftsWaiting::class` as a stand-in) and the two boot tests

---

## Manual-Only Verifications

Recorded by executors for end-of-phase UAT; no executor pauses on them (hand checks go to UAT, D-37).

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| VoiceOver walk of every owner screen at 375 and 390 | A11Y-03 | Automated checks catch only part of WCAG; the spoken reading of numbers, names and polling needs a live screen reader | VoiceOver on Ian's Mac in Chrome, window at 375 and 390 wide, per the UI-SPEC UAT walk script |
| iPhone Safari pass on the Needs you list, the card and the thread | DSGN-01, DSGN-02, A11Y-03 | No WebKit in CI | `php artisan serve` over Wi-Fi, Ian's iPhone, as in 10-UAT |
| Keyboard-only walk of every owner screen | A11Y-03 | Browser tests cover named paths; the walk covers the whole screen | Tab through each screen at 375 and 390 |

---

## Validation Sign-Off

- [ ] All tasks have `<automated>` verify or Wave 0 dependencies
- [ ] Sampling continuity: no 3 consecutive tasks without automated verify
- [ ] Wave 0 covers all MISSING references
- [ ] No watch-mode flags
- [ ] Feedback latency < 120s
- [ ] `nyquist_compliant: true` set in frontmatter

**Approval:** pending
