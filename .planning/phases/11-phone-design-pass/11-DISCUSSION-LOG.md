# Phase 11: Phone Design Pass - Discussion Log

> **Audit trail only.** Do not use as input to planning, research, or execution agents.
> Decisions are captured in 11-CONTEXT.md — this log preserves the alternatives considered.

**Date:** 2026-12-20
**Phase:** 11-phone-design-pass
**Areas discussed:** Scope, The Needs you list, The card and the thread, Wording calls
**Todo folded:** `2026-10-17-phone-design-pass.md` (resolves_phase 11, the phase's named input)

---

## Scope

| Option | Description | Selected |
|--------|-------------|----------|
| Lean now, full later | Fix what an owner can't use on a phone; full visual pass after Phase 12 | ✓ (free text) |
| Full pass now | Design system in Phase 11; tour waits | |
| Lean now, full before tour | Lean 11, then a visual 11.1 before Phase 12 | |

**User's choice:** Lean, with no theme file and no new scale, and the visual rule kept through Phase 11. The full pass goes in a roadmap note after Phase 12. The decision splits the 2026-10-21 one rather than reversing it, and goes in PROJECT.md and BLUEPRINT in the same commit (D-01).

| Option | Description | Selected |
|--------|-------------|----------|
| Fix only what fails | Filament components where a gate fails; the rest stay | ✓ |
| Replace all 40 now | Swap every inline style | |

| Option | Description | Selected |
|--------|-------------|----------|
| Keep dark mode, check both | axe and contrast in light and dark | ✓ |
| Turn it off for now | Light-only panel | |

---

## The Needs you list

| Question | Options presented | Choice |
|---|---|---|
| What goes in | Drafts + waiting threads; Also new leads | Drafts + waiting threads, plus two retention rules (paused stays until a person sends or hands back; FrontDeskFailed stays until a person sends); no new column (D-04, D-05) |
| Order | Reason bands then longest wait; Safety first then wait | Six bands with FrontDeskFailed third; one appearance per conversation; wait from the customer's last text; business-wide alerts excluded (D-06) |
| One tap | Open the card; Send from the list | Open the card |
| Below the list | Below, same page; Own pages | Below, same page |
| What they asked | Last text + reason; Last text only; Reason only | Last text + true reason, with escaping, hidden-character marks, no new classes and a short screen-reader name (D-09) |
| No name | Formatted phone; Phone + "New customer" | Formatted +1 phone, others as stored, then email; label in name (D-10) |
| Band label | Badge on top bands; No badge | Badge on bands 1 to 5 |
| Refresh | Poll; Reload | Poll; focus and VoiceOver cursor never move; no announcement (D-12) |
| Cap | No cap; Cap at 20 | No cap |
| Wait text | "Waiting 12 min"; "12 minutes ago" | "Waiting" + DurationText in full words; one formatter (D-14) |
| Empty | Plain line; Line + count | Plain line only on success; error line on failure (D-15) |

**Amendments (Ian, 2026-12-20, before the UI-SPEC):**
- Exit rule (D-04): under both retention rules, an item leaves the list when a person sends a message, hands it back (`HandBackConversation`) or closes it (`CloseConversation`). The reason: a customer who opted out cannot be texted, so "until a person sends a message" alone would keep them in the list forever. `ReopenConversation` puts nothing back by itself. No new column.
- Coverage (D-04, D-06, D-26): `OptedOutMessage` joins band 3 with `FrontDeskFailed` and gets the "Call ..." link. Research tables every `AlertReason` that `RaiseOwnerAlert` can raise with a conversation, `SafetyCheckMissing` included, saying whether the customer was left with no reply and which band it joins. The table comes back to Ian before planning if any reason is left out. D-06's last line is corrected: only alerts with no conversation (`SafetyCheckDown` when business-wide) are out by default.

---

## The card and the thread

| Question | Options presented | Choice |
|---|---|---|
| Take over | Gray in header; More menu; Below thread | Gray in the conversation header (with Hand back); one primary Send; contact-screen toggle out of scope (D-17, D-20) |
| Who sent | Name always; Name + "drafted by"; "You" for me | Name from resolved_by always; "A team member" fallback (D-18) |
| Scroll | Page scroll; Keep the box | Page scroll; a poll never moves scroll or focus (D-19) |
| Paging and polling | 5 s + latest 30; 5 s show all; 15 s show all | 5 s + latest 30 + "Show earlier messages", with focus rules (D-23, D-25) |
| Tables | Stack rows; Hide columns | Stack below tablet width; Schedule gets its own 1280 fix (D-24) |
| Draft box | Grows to fit; Fixed + text above | Grows to fit |
| (Ian's addition) | | "Call (555) 201-4477" tel: link on the opted-out FrontDeskFailed card (D-26) |

---

## Wording calls

| Question | Options presented | Choice |
|---|---|---|
| Hold words | Whole table, Ian approves; Only the four | Whole table; research checks drawing from the stored code; stored gate data untouched (D-27, D-28) |
| 9 AM | Everywhere; Booking page only; No change | Everywhere, one formatter, BusinessClock included; no walk quotes a time (D-29) |
| Raw labels | Plain labels; Timeline only | Plain labels for every raw value; amends 08 D-46 (D-30) |
| Dev detail | Folded "Technical details"; Removed; Ian-only | Folded disclosure for developer detail only (D-32) |
| Failures | Inline; Toast + inline | Inline with a cause-true line; a polite status message on the owner's own failed Send (D-31) |
| "v3 stays live" | Once in the title; Keep all three | Trim the walk lines only; amends Ruling 6 (D-35) |
| Offers warning | Names the path; Path + link | Names the path |

**Closing notes (Ian):** the walk set is Mac Chrome VoiceOver at 375 and 390 on every screen, plus one iPhone Safari pass on the list, the card and the thread (D-37). The Front desk sentence goes in the wording table (D-34). "Empty term" is an in-scope fix (D-38). The design pack is deferred (D-40).

## Claude's Discretion

- The shape of the list widget(s), the exact Filament components, and how Livewire meets the focus rules.

## Deferred Ideas

- The full visual pass after Phase 12; the design pack; a count on the empty list; an open-file link; a platform-admin role; replacing the inline styles that pass.

## Research rulings (Ian, 2026-12-22)

| Question | Options presented | Choice |
|---|---|---|
| Q1 reason table | Accept as written; Keep Change request in; Don't add the two | Keep Change request in: a standalone `ChangeRequest` joins band 5, because only a person can move a booked visit; the two additions stand (D-06 ruling) |
| Q2 Close then Reopen | Key on the close note; Let reopen bring it back | Let reopen bring it back when a rule still matches; no logic reads a note's words (D-04 amended) |
| Q3 `resolved_by` on typed replies | Approve; Don't touch sending | Approve, tests first, after a grep of every `resolved_by` reader (D-18) |
| Q4 to Q9 defaults | Use all six; Change some | Q4, Q6, Q7, Q9 as written (D-42); Q5 grouped international for non-`+1` (D-10 amended, P-43, P-16); Q8 room-section wording final, path wraps at 375 (D-41) |
