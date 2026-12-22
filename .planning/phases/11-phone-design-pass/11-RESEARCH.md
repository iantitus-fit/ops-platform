# Phase 11: Phone Design Pass - Research

**Researched:** 2026-12-21
**Domain:** Laravel 13.35.0 / Filament 5.10.1 / Livewire 4.4.7 owner screens, phone fit, WCAG 2.2 AA, held-draft wording, one time format
**Confidence:** HIGH for everything read in this repo or in `vendor/` this session; MEDIUM for screen-reader and Safari behavior (flagged `[ASSUMED]`, settled by the UAT walk)

<user_constraints>
## User Constraints (from CONTEXT.md)

### Locked Decisions
### Citation key

| Short | Full path |
|---|---|
| PROJECT.md, REQUIREMENTS.md, ROADMAP.md | `.planning/PROJECT.md`, `.planning/REQUIREMENTS.md`, `.planning/ROADMAP.md` |
| The todo | `.planning/todos/pending/2026-10-17-phone-design-pass.md` |
| Owner input | `docs/phase-2.2-owner-input.md` sections 5 and 6 |
| 02.1-CONTEXT.md | `.planning/milestones/v1.0-phases/02.1-faster-answers/02.1-CONTEXT.md` |
| 07-CONTEXT.md | `.planning/phases/07-the-spine-and-leads/07-CONTEXT.md` |
| 08-CONTEXT.md, 08-UI-SPEC.md, 08-UAT.md | `.planning/phases/08-schedule-and-booking/` |
| 09-UAT.md | `.planning/phases/09-owner-intelligence/09-UAT.md` |
| 10-UI-SPEC.md, 10-UI-REVIEW.md, 10-UAT.md | `.planning/phases/10-walk-tests-and-the-gate/` |

### Locked, carried forward (do not reopen)
- DEC-01 to DEC-14 (PROJECT.md). Every decision in 02 to 10 stands except as amended here: 08 D-46's display line (D-30) and 10 UI-REVIEW Ruling 6 (D-35).
- The booking page's UI-SPEC (`08-UI-SPEC.md` U-01 to U-35) stands. It is re-checked at 375 and 390, not redesigned. The only change is the time format (D-29), which applies everywhere.
- Filament semantic colors only, never hex, on Filament screens (Frontend open item 2). Customer pages keep Tailwind and the U-02 tokens.
- Customer-facing strings have no exclamation points and no em dashes (02.1 D-41).
- Hold-reason changes are words only. What is held, sent or alerted does not change (PROJECT.md, the 2026-10-21 phone pass decision).
- 07-09: the contact screen's project Close/Reopen toggle keeps its Phase 7 behavior (D-20).
- WCAG 2.2 Level AA, the chokepoint rule and the 2026-11-11 visual rule (CLAUDE.md, Rules) all hold through Phase 11 (D-01).

**Chokepoint rule.** Phase 11 adds no agent action. Send, Discard, Take over and Hand back keep their code paths and checks; only their wording, color and placement change. The `tel:` link (D-26) opens the owner's phone dialer and sends nothing through the platform. No new chokepoint is named.

### Scope
- **D-01 (Ian, 2026-12-20):** Phase 11 is the lean pass. It keeps only what survives a redesign: the urgency-ordered dashboard list (DSGN-01); the Needs you card's content and order, including Take over no longer the biggest button and the label and badge reading apart (DSGN-02); the Business Folder cleanup (DSGN-03); true hold reasons, words only (DSGN-04); phone fit at 375 and 390 on every owner screen, with the booking page re-checked under its own UI-SPEC (DSGN-05); the `#dc2626` dark-mode contrast must-fix, using Filament semantic colors; the contact-screen VoiceOver findings; and the automated check plus the keyboard and VoiceOver walk (A11Y-03). No design system, no Filament theme file, no new color or type scale. The 2026-11-11 visual direction rule stays in force through Phase 11. The full visual pass moves to after the Phase 12 tour deploy as a roadmap note; the phase is added when Ian calls it. DEPL-02 is unchanged. This splits the 2026-10-21 phone design pass decision rather than reversing it: recorded in PROJECT.md Key Decisions, with `docs/BLUEPRINT.md` updated in the same commit. Affects: all ten areas (every screen), led by customer communication, operations and safety and compliance.
- **D-02:** Inline `style=` attributes (40 today across the views) are fixed only where they fail: if one breaks a gate (contrast, phone fit, focus, screen-reader name), it is replaced with a stock Filament Blade component (section, badge, icon, link, button). The rest stay until the full visual pass. This settles Frontend open item 1 for custom views inside Filament: Filament components only, and no new inline style. The `#dc2626` lines (`business-folder.blade.php` 3, `dev-chat.blade.php` 2, `conversation-thread.blade.php` 2) are must-fixes under this rule. Affects: all ten areas (every screen).
- **D-03:** Dark mode stays on in the panel. The automated accessibility check and the contrast review run in both light and dark mode. This settles Frontend open item 5 together with A11Y-03. Affects: safety and compliance, all screens.

### The Needs you list (DSGN-01)
- **D-04:** The list holds two kinds of item. (a) Every held draft. (b) Every waiting conversation, with two retention rules so the items the list puts first cannot drop off it:
  1. A paused conversation stays in the list while it is paused. It does not matter who wrote last. Today `PausedConversationsWaiting` requires the latest author to be the customer, so a `life_safety` or `asked_for_person` thread leaves the list as soon as the front desk's own line (`MessageAuthor::Agent`) goes out.
  2. A conversation where the customer was left with no reply stays in the list. That covers a failed front desk run (`AlertReason::FrontDeskFailed`: the reply could not be sent, or the customer opted out and needs a call). It also covers an opted-out customer texting again (`AlertReason::OptedOutMessage`: nothing is sent, `RunFrontDesk::alertAboutOptedOutBurst()`, "Opted out of texts, so call them"). Research may add other reasons to this rule (D-06's reason table).

  **Exit rule (Ian, 2026-12-20, amended):** under both rules, an item leaves the list when a person does one of three things in the conversation: sends a message, hands it back (`HandBackConversation`) or closes it (`CloseConversation`). The earlier wording ("until a person sends a message") is replaced, because a customer who opted out cannot be texted and would otherwise stay in the list forever. `ReopenConversation` puts nothing back by itself. The item returns only if a rule matches again. There is no new column (D-05 stands).

  New leads stay out of the list, because a lead the front desk answered is not waiting on the owner. Affects: customer communication, operations, safety and compliance, team.
- **D-05:** No new column and no new alert state in Phase 11. If D-04's second rule cannot be found from existing rows, research says so and it comes back to Ian. Affects: customer communication, operations.
- **D-06:** Order is by reason band, then longest wait:
  1. life safety
  2. complaint
  3. front desk could not answer: `FrontDeskFailed` (the customer got no reply, or opted out and needs a call) and `OptedOutMessage` (an opted-out customer texted again; nothing is sent)
  4. asked for a person
  5. change request
  6. everything else (held drafts, paused threads, reply limit)

  A conversation with more than one reason appears once, in its most urgent band. Inside each band the longest wait comes first, measured from the customer's last text. Bands come from data the platform already stores (alert reason, paused reason, draft status). By default, only alerts with no conversation are out of the list (`SafetyCheckDown` when it is business-wide). `SafetyCheckMissing` is raised with a conversation (`RunFrontDesk`, around line 1533), so the reason table below decides its band.

  **Reason table (Ian, 2026-12-20, amended):** research lists every `AlertReason` that `RaiseOwnerAlert` can raise with a conversation. For each one it states whether the customer was left with no reply, and so which band the reason joins, or why it is out of the list. The table goes in `11-RESEARCH.md`. If any reason is left out of the list, the table comes back to Ian before planning. Affects: customer communication, operations, safety and compliance, team.
- **D-07:** One tap per item: the whole item opens that conversation's Needs you card, as today's row link does. Nothing sends from the list. Affects: customer communication, operations.
- **D-08:** Below the list, on the same page, in their current order: New leads, Today's conversations, then the room sections, each fitted to a phone with no sideways scroll. Nothing moves to a new page. Affects: operations, all rooms.
- **D-09:** Each item shows two lines of words. First, the customer's last text. Second, the true hold reason in plain words from DSGN-04 (for example "Held: waiting on the customer's answers for AC repair"). The customer's text is escaped as customer-supplied text, marks hidden characters the way the card does today, and is shortened without new Tailwind classes: either cut in PHP at a fixed length with an ellipsis, or with a class Filament already ships (research says which). The item's screen-reader name stays short (who, reason, how long waiting) and does not read the whole customer text first. Affects: customer communication, operations, safety and compliance, team.
- **D-10:** Who: the contact's name. With no name, a US number (+1) shows formatted as "(555) 201-4477"; any other number shows as stored; a contact with no name and no phone shows their email. Research and the VoiceOver walk settle how the number is marked up for VoiceOver, and the spoken name must match the visible text (WCAG 2.5.3, label in name). The same fix covers the contact screen's Phone value (09-UAT test 1; the raw-phone finding from 07-UAT). One formatter serves the list, the card, the thread (D-22) and the contact screen. Affects: customer communication, operations, safety and compliance, team, sales.
- **D-11:** Bands 1 to 5 carry a Filament badge: Safety (danger), Complaint (danger), No reply sent (warning), Wants a person, Change request. Band 6 has none. The badge text is part of the item's accessible name, so meaning never rests on color alone. The UI-SPEC settles the exact words and the colors of bands 4 and 5. Affects: customer communication, safety and compliance.
- **D-12:** The list polls. Its interval is the thread's, 5 s (D-25). A refresh never moves keyboard focus or the VoiceOver cursor: if the focused item is still in the list, focus stays on it; if it left the list, focus goes to the list's heading. New items are not announced aloud on each poll, since the owner's text alert covers the urgent ones. The list's browser test includes a poll while an item has focus. Affects: customer communication, operations, safety and compliance, team.
- **D-13:** No cap. Every waiting item shows. Affects: operations, safety and compliance.
- **D-14:** The wait reads "Waiting" plus the platform's existing `DurationText` wording, in full words, never abbreviated: "Waiting 42 minutes", "Waiting 1 hour 31 minutes", "Waiting 2 days 4 hours", "Waiting under a minute". It is measured from the customer's last text. `DurationText` lives in `App\Rooms\OwnerIntelligence`, an optional room, so research checks whether the platform may call it there or whether it moves to a shared place with the same behavior and tests. Either way there stays one formatter. Affects: customer communication, operations, owner intelligence, safety and compliance.
- **D-15:** Empty and failure states. "No one is waiting on you." shows only when the list's query succeeded and found nothing. If the list fails to load, it shows a plain error line instead ("Couldn't load who is waiting. Reload the page."), never the empty line, and the rest of the dashboard stays up, the way a failing room section shows one line (05 D-32). Affects: customer communication, operations, safety and compliance.
- **D-16:** No new count on the empty line (for example "The front desk answered 14 texts today") in Phase 11. Affects: owner intelligence.

### The Needs you card and the thread (DSGN-02)
- **D-17:** This applies to the conversation page's header only. Take over and Hand back turn gray, like Discard, and keep their place. When a draft is showing, its Send is the page's one primary button. When no draft is showing, the reply box's Send is primary. Taking over keeps its confirmation behavior unchanged; only its color and size change. Affects: customer communication, operations, safety and compliance, team.
- **D-18:** Who-sent label on every message in the thread. Automatic sends say "Front desk". A typed reply or an approved draft shows the name of the user in `messages.resolved_by`, for every viewer, the viewer included (no "You"). If `resolved_by` is empty on a message a person sent (the user was deleted, or the message predates the column), the label reads "A team member", never "Front desk". Customer messages show the customer's name, or the D-10 fallback (formatted phone, then email). Affects: customer communication, team, operations, safety and compliance.
- **D-19:** The thread's 60vh scroll box goes. The thread is part of the page, oldest first as today, with the Needs you card on top (Frontend open item 4). A poll that adds a message never moves the page's scroll position, keyboard focus or the VoiceOver cursor. The browser test covers a poll while the owner is scrolled partway up. Affects: customer communication, operations, safety and compliance, team.
- **D-20:** The contact screen's project Close/Reopen toggle is out of scope and keeps its 07-09 behavior (gray while it reads Close, primary while it reads Reopen, one stable action for focus). Affects: sales, operations.
- **D-21:** The draft box and the reply box grow to fit their text, with no inner scroll and nothing cut off. Affects: customer communication, operations.
- **D-22:** "Customer wrote" and "The customer wrote again since this draft" read apart: the label, the badge, the time and the text never run together, and the label never disappears. The UI-SPEC settles the exact arrangement. Affects: customer communication, operations.
- **D-23:** The thread shows the latest 30 messages, with a "Show earlier messages" button above them while more exist. After the button loads more, focus goes to the oldest message that was already showing, so the reader keeps their place. A poll keeps however many messages the owner has loaded and never cuts back to 30. The Needs you card on top is unchanged (the last customer text and the draft). Browser tests cover the button by keyboard and a poll after loading earlier messages. Affects: customer communication, operations, safety and compliance, team.
- **D-24:** Tables (Today's conversations, New leads, Contacts, Schedule, the room tables): below tablet width each row stacks, so nothing is hidden on a phone (Frontend open item 4). Research confirms Filament 5 does this with stock components and no theme file. If it cannot, that comes back to Ian. Stacking does not fix the Schedule table at laptop width, which is wider than tablet, so Schedule gets its own fix: the What column is readable at a normal laptop window with no sideways scroll. A browser test checks it at 1280 wide as well as at 375 and 390. Affects: operations, team, customer communication, safety and compliance.
- **D-25:** Polling stays at 5 s for the thread and the Needs you list (Frontend open item 7, settled). Affects: operations.
- **D-26:** When the item is "front desk could not answer" because the customer opted out (a `FrontDeskFailed` opt-out, or `OptedOutMessage`), so they need a call, the card shows the customer's phone as a `tel:` link labelled "Call (555) 201-4477" in the D-10 format, since a text cannot reach them. There are no other new buttons. Affects: customer communication, safety and compliance, operations.

### Wording (one table, Ian approves)
- **D-27:** The UI-SPEC carries one wording table for Ian's approval. It lists every hold code beside its new sentence: the four wrong "no price on file" cases from the todo (a service waiting on the customer's answers, a blank-words promise, a failed reading, an unsure person reading), plus any other code whose words mislead or read as jargon (for example "the safety check was not sure"). The same table carries the "what to do" lines for failed sends (D-31) and the Front desk card's sentence (D-34). Tests that quote the changed words, walk tests included, change first. Words only: nothing about what is held, sent or alerted changes (`RunFrontDesk::noPriceReason()`, `Verdict::plainReasonFor()`). Affects: customer communication, operations, safety and compliance, team.
- **D-28:** The plain reason is saved on the draft when it is held (`messages.gate` reason `plain`, which `DraftsWaiting` reads). Research says whether the screen can draw the sentence from the stored reason code when it reads it, so existing drafts show the new words too, or whether only new holds get them. Either way stored gate data is not rewritten, and `gate:export` keeps exporting what was stored. Affects: safety and compliance, owner intelligence.
- **D-29:** One time format everywhere: "9 AM" on the hour, "9:30 AM" otherwise, with capital AM and PM. It applies to the booking page (the visible time and its spoken name together, WCAG 2.5.3), the confirmation and reminder texts (`{time}`), owner screens, records cards, and the holding reply's times, which `BusinessClock` prints today as "9 am" in lowercase. One formatter serves all of them. Checked on disk 2026-12-20: no walk file in `examples/example-hvac` quotes a time, so nothing needs re-recording. 28 test files quote ":00 AM/PM" and change first. The example folder's records cards pick up the new format at the next redraw; `records:rebuild` is Ian's command, not Claude's, if it touches the live folder. Customer texts change wording only, never when they send. This closes the 08-UAT G-08-2 consideration. Affects: customer communication, operations, safety and compliance, owner intelligence.
- **D-30:** Every raw value shown on owner screens gets a plain label. The timeline's badges become "Automatic texts turned on", "Automatic texts turned off", "Opted out of texts" and "Opted back in" (for `automatic_texts_turned_on`, `automatic_texts_turned_off`, `opted_out`, `opted_in`). The thread's status badges become "Sent", "Delivered" and "Didn't send". Stored values do not change. Each label comes from its enum, in one place. Tests that assert the raw badge text change first. This amends 08 D-46's display line ("the contact screen's timeline badges them with the type's value, as it does an opt-out"); the amendment is recorded in PROJECT.md Key Decisions and `docs/BLUEPRINT.md` in the same commit. Affects: safety and compliance, customer communication, team.
- **D-31:** Channel failures show inline, not as a toast (Frontend open item 6, settled). The failed message carries its "Didn't send" badge and one plain line under it saying what to do, true for its cause (for example the customer opted out, so call them; or the text provider refused it, so try again). When the owner's own Send fails, the line is announced to screen readers at that moment as a polite status message, and focus stays on the reply area. There is no toast. The lines are in the D-27 wording table. Form errors stay under their field. Affects: customer communication, operations, safety and compliance, team.

### The Business Folder page (DSGN-03)
- **D-32:** One closed "Technical details" disclosure at the bottom of the page, a native `<details>` element or a stock Filament part, reachable and readable by keyboard and VoiceOver. Only developer detail goes in it: the fingerprint, "Not a git repository", file types (`router`, `set_replies` and the rest) and model IDs. Everything the owner acts on stays in plain view above it: which version is live, a refused sync with its walk lines, the Offers warning and the file it points to, and the Front desk card's plain sentence. Affects: operations, knowledge, safety and compliance, team.
- **D-33:** No platform-admin role. The disclosure is the same for every account. Affects: team.
- **D-34:** The Front desk card says its sentence once, without its repeated label ("Front desk: Front desk answers...") and without model IDs (those go under D-32). The sentence is in the D-27 wording table. Affects: operations, knowledge.
- **D-35:** "vN stays live" is trimmed from the walk lines only: each failed or unrecorded walk line drops it. The sentence stays once on the page in the refused-sync status line that persists, and in the changelog's closing line, which is read on its own later. The notification title may keep it too. This amends Phase 10 UI-REVIEW Ruling 6; the amendment is recorded in PROJECT.md Key Decisions and `docs/BLUEPRINT.md`. Walk-line tests change first. Affects: operations, knowledge, safety and compliance.
- **D-36:** The Offers warning carries a Filament warning icon and a sentence naming the file's path, for example "Fix business/offers/spring-tuneup.md: it has no end date.". The owner edits the folder in their own tools, so the path is the pointer; there is no link that opens the file. Long paths wrap instead of running past the card (the 10-UAT finding: the three `rooms/...` paths in the Files section), and the page never scrolls sideways. Affects: marketing, operations, knowledge.

### Accessibility walk (A11Y-03)
- **D-37:** The walk set:
  - VoiceOver on Ian's Mac in Chrome, with the window at 375 and 390 wide, for every owner screen.
  - One pass on Ian's iPhone in Safari over Wi-Fi (`php artisan serve`, as in 10-UAT) for the Needs you list, the card and the thread.
  - The automated check in light and dark (D-03).

  Under the "hand checks go to UAT" rule, the executors record these walks for end-of-phase UAT and never pause on them. Affects: safety and compliance, customer communication, operations, team.
- **D-38:** The contact screen's "empty term" announcement before every label and value pair (09-UAT test 1) is a fix in scope, not a decision. So is its Phone value (D-10). Affects: safety and compliance, customer communication, sales, team, operations.
- **D-39:** The front desk and team rooms' dashboard sections join the room boot test's automated accessibility check (A11Y-01's deferred part, 04 D-27). Every owner screen the pass touches passes the automated check in both modes. Affects: safety and compliance.

### Deferred design pack
- **D-40:** The platform's own design pack is deferred along with the full visual pass. Ian may build it in the Design project outside this repo; nothing from it enters Phase 11. Affects: all ten areas.

### Claude's Discretion
- How the list is built (one widget replacing `DraftsWaiting` and `PausedConversationsWaiting`, or another shape), as long as D-04 to D-16 hold and the room standard's widget ownership (07-06: one owner room per widget) still holds.
- Exact Filament components and sizes, within D-02.
- How the polling focus rules (D-12, D-19, D-23) are met in Livewire, within the stated tests.

### Deferred Ideas (OUT OF SCOPE)
- **The full visual pass** (a design system for owner screens and customer pages, a Filament theme, a color, type and spacing scale) comes after the Phase 12 tour deploy, as a roadmap note. The phase is added when Ian calls it (D-01). The todo's looks-only items wait for it.
- **The platform's design pack** may be built in the Design project outside this repo, and joins the full visual pass (D-40).
- A business-wide "front desk answered N texts today" count on the empty list (D-16).
- A link that opens a folder file from the Business Folder page (D-36).
- A platform-admin role that sees developer detail (D-33).
- Replacing the inline `style=` attributes that do not fail a gate (D-02).
</user_constraints>

<phase_requirements>
## Phase Requirements

| ID | Description | Research Support |
|----|-------------|------------------|
| DSGN-01 | One urgency-ordered Needs you list on the dashboard | D-04/D-05/D-06 answers (reason table, derivation from existing rows), D-09, D-10, D-12, D-14, D-15; Filament `Table::records()` + `Stack` findings and the three workarounds (Pitfalls 1 to 3) |
| DSGN-02 | Needs you card and thread work on a phone; sender names; Take over demoted | D-17 to D-23, D-26, D-31; the `resolved_by` finding (Pitfall 6); thread paging and focus patterns |
| DSGN-03 | Business Folder page cleanup | Offers path comes from `ActiveConfig::offers()`; stored `errors` caveat for D-35; native `<details>`; Filament callout is stock and compiled |
| DSGN-04 | True hold reasons, words only | D-28 answer (read-time redraw from stored code, blank-words flag and `price_open`/`price_pending` meta); stored code for each todo case |
| DSGN-05 | Phone fit on every owner screen at 375 and 390 | `stackedOnMobile()` confirmed at 640 px; global `Table::configureUsing`; Schedule laptop fix; the one time formatter and its sites |
| A11Y-03 | Automated check in light and dark on every owner screen; keyboard and VoiceOver walk | How axe runs today, `inDarkMode()`, the five axe exemptions Phase 11 must remove, plugin limits (no ARIA snapshot, no `waitForFunction`) |
</phase_requirements>

## Project Constraints (from CLAUDE.md)

- Files hold how the business runs; the database holds what happened. Code reads business configuration only through `App\Icm\ActiveConfig`.
- Money is integer cents. No money changes in this phase.
- Tests first for anything touching money, sending or the sync. Run `php artisan test` before calling a step done. Phase 11 touches the sending path in exactly one place if Ian agrees to Q3 (the `resolved_by` write on a typed reply): tests first there.
- Sending authority (`rules/sending.md`) is enforced in code. Hold-reason changes are words only.
- Every agent action goes through a chokepoint. Phase 11 adds no agent action; the `tel:` link sends nothing through the platform. No new chokepoint is named.
- Git under GSD: local commits, one per task, on the phase branch; never push, never merge, never rewrite history.
- WCAG 2.2 AA fixed in markup, never an overlay. Every image has alt text. Keyboard-only and screen reader walk at UAT.
- Visual direction (2026-11-11): looks-only findings go to `.planning/todos/pending/2026-10-17-phone-design-pass.md`, not this phase. Wording, content and order, phone fit with no sideways scroll, keyboard, focus, screen-reader names, contrast and the automated check all gate the phase.
- Filament semantic colors only, never hex, on Filament screens. No theme file. New Tailwind classes in custom Filament views do not compile; only classes already in `public/css/filament/filament/app.css` work.
- Customer-facing strings: no exclamation points, no em dashes.
- Any decision, plan or idea that changes an area gets an "Affects:" line and `docs/BLUEPRINT.md` is updated in the same commit (D-01, D-30, D-35 are recorded in PROJECT.md Key Decisions and BLUEPRINT).
- Boost rules: check sibling files for conventions, use `php artisan make:` commands, run `vendor/bin/pint --dirty --format agent` after PHP edits, Pest tests via `php artisan make:test --pest`, do not delete tests without approval (tests that quote changed words are edited, not removed), do not change dependencies (this phase adds none).

## Summary

Every question CONTEXT handed to research has an answer below, under its decision ID. Three of them need Ian before planning, as CONTEXT promised: **the D-06 reason table leaves two reasons out as list triggers** (`AppointmentBooked`, and `ChangeRequest` when the scheduling reply already went out), and research adds two reasons to retention rule 2 (`LifeSafety` raised for a web form, `SafetyCheckMissing`). D-04 rule 2 **can** be found from existing rows with no new column and no new alert state, with one caveat about Close then Reopen (Q2). D-18 has a gap CONTEXT did not know about: **a typed owner reply never writes `messages.resolved_by`** (Q3).

The build is mostly stock Filament plus one derived-state query. The riskiest parts are not the markup: they are (1) the Needs you list as a `TableWidget` with a `Stack` layout, where Filament stops polling when the list is empty, will not let the empty-state icon be turned off, and gives no ids for the link's accessible name unless you set them; (2) the "who is waiting" derivation, which must treat an approved draft (authored `agent`, `resolved_by` set) as a person's send, and must handle one-second timestamps; (3) the time format, whose real surface is wider than "28 test files" (55 test files quote an AM/PM time in some form); (4) accessibility exemptions scattered through five existing tests that Phase 11 must remove.

**Primary recommendation:** Build the Needs you list as a `TableWidget` (P-01) over one query class that returns plain arrays through `Table::records()`; put `wire:poll.5s` on an always-present element (the custom empty-state view and a widget view wrapper), keep focus rules in one `@script` block with `morph.removing`, and take every shared formatter (who, phone, time, duration, hold reason) into `App\Support` as the single place each is defined.

### What comes back to Ian before planning (CONTEXT D-05, D-06)

> **Ian ruled 2026-12-22; 11-CONTEXT.md wins where this file differs.** Q1: accepted, except a standalone `ChangeRequest` joins band 5 too (D-06 ruling). Q2: no note keying; a reopened conversation returns when a rule still matches (D-04 amended). Q3: approved, with a grep of every `resolved_by` reader first (D-18). Q4, Q6, Q7, Q9: defaults stand (D-42). Q5: grouped international (D-10 amended). Q8: wording final (D-41).

| # | What | Why it needs Ian |
|---|------|------------------|
| Q1 | Reason table: `AppointmentBooked` and a standalone `ChangeRequest` are not list triggers; `LifeSafety` (web form) and `SafetyCheckMissing` are added to retention rule 2 | CONTEXT: "if any reason is left out of the list, the table comes back to Ian before planning" |
| Q2 | D-04 rule 2 is findable from existing rows. Close then Reopen can only be made to stay out by keying on the existing timeline note `Conversation closed by owner` | D-05: "if D-04's second rule cannot be found from existing rows ... it comes back to Ian" (it can, with this one choice) |
| Q3 | Typed owner replies do not write `resolved_by`; D-18's label needs it written going forward | Edits a sending-path file (`SendOwnerReply::handle`), words and timing of sends unchanged |

The rest (Q4 to Q9 under Open Questions) have a recommended default the planner may use unless Ian says otherwise.

## Answers by decision ID

### D-06: the reason table

Source of the 13 kinds `[VERIFIED: app/Enums/AlertReason.php:10-32]`:

```
case DraftWaiting = 'draft_waiting';
case Complaint = 'complaint';
case AskedForPerson = 'asked_for_person';
case LifeSafety = 'life_safety';
case PausedMessage = 'paused_message';
case OptedOutMessage = 'opted_out_message';
case FrontDeskFailed = 'front_desk_failed';
case ReplyCap = 'reply_cap';
case CheckIn = 'check_in';
case SafetyCheckDown = 'safety_check_down';
case SafetyCheckMissing = 'safety_check_missing';
case AppointmentBooked = 'appointment_booked';
case ChangeRequest = 'change_request';
```

`RaiseOwnerAlert::handle()` takes a conversation; `forBusiness()` does not `[VERIFIED: app/Actions/RaiseOwnerAlert.php, both methods read]`. Every `handle(` call site was read (grep of `RaiseOwnerAlert|AlertReason::` over `app/`, then each site opened). "Bands" are CONTEXT D-06's six. "List via" says which retention route puts the conversation on the list; a draft is rule (a), a pause is rule 1, the other two are rule 2.

| Reason | Raised with a conversation at | Was the customer left with no reply? | On the list via | Band |
|--------|-------------------------------|---------------------------------------|-----------------|------|
| `LifeSafety` | `SendLifeSafetyLine` (lines 73, 120, 145), `RespondToLifeSafety::failed` (87), `ProcessInbound::alertOwnerToDangerousForms` (152, a web form) | Text: the safety line went (or "could not be sent") and the conversation is paused. **Web form: nothing is sent, and the conversation is not paused** (`holdsText()` is false, so no front desk run) | Text: rule 1. **Web form: no existing route. Research adds it to rule 2** | 1 |
| `Complaint` | `handOffToOwner` (RunFrontDesk 1608), `alertAboutPersonAfterSafetyLine` (1669), `alertAboutReading` (1684), `replyWhenFrontDeskCannotAnswer` (1635), and as a held draft's reason (`storeDraft` via `alertReasonFor`, 1956-1961) | The complaint reply goes out, so not "no reply"; the conversation is always also held (draft), paused, or has a `FrontDeskFailed` alert (every raise site above is one of those three) `[ASSUMED: from reading every site, A1]` | Draft, rule 1, or rule 2 | 2 |
| `FrontDeskFailed` | `ReportFrontDeskFailure` (RunFrontDesk 235, 246; `ProcessInbound` 120, 189), `alertAboutFailedSend` (1471 "The reply could not be sent", 1478 "The customer opted out of texts, so call them"), `OutboundSender::refuseWithoutReading` (518-522) | Yes: no answer. The owner's holding reply may have gone (`replyWhenFrontDeskCannotAnswer`), the answer did not. The channel-failure and opt-out sites leave no reply at all | Rule 2 | 3 |
| `OptedOutMessage` | `alertAboutOptedOutBurst` (1555-1558) | Yes: "Nothing is sent and the agent is not asked" (docblock 1548) | Rule 2 | 3 |
| `SafetyCheckMissing` | `alertAboutMissingReading` (1525-1534), `OutboundSender::refuseWithoutReading` (518-522) | The customer text was never safety-read. Model words are held as a draft; fixed lines may still go. Not strictly "no reply", but the same family as band 3 | Draft (a) in practice. **Research adds it to rule 2** so a run that ends with no draft cannot drop it | 3 |
| `AskedForPerson` | `handOffToOwner` (1603), `alertAboutPersonAfterSafetyLine` (1666), `alertAboutReading` (1688) | The handoff text goes, then the conversation is paused | Rule 1 (paused `asked_for_person`) | 4 |
| `ChangeRequest` | `alertOrChangeRequest` swap (472), `raiseChangeRequestWhenNoAlertWent` (518) | **Swap case:** replaces `DraftWaiting`/`CheckIn`, so a draft is held. **Standalone case (518):** the scheduling reply was sent, nothing is held | Swap: draft (a). **Standalone: not a list trigger (left out)** | 5 |
| `DraftWaiting` | `storeDraft` (1829-1830) | A held draft; a holding reply usually goes (`sendHolding`) | Draft (a) | 6 |
| `CheckIn` | 818, 1175 (only while a waiting draft exists) | The check-in line went; a draft is still held | Draft (a) | 6 (5 when swapped to `ChangeRequest`) |
| `PausedMessage` | `alertAboutPausedBurst` (1573) | Yes: assistant paused, nothing sent | Rule 1 | 6 (the conversation's pause reason can lift it, see below) |
| `ReplyCap` | RunFrontDesk 220, then `pauseConversation` (221) | Yes: cap reached, nothing sent | Rule 1 | 6 |
| `AppointmentBooked` | `BookAppointment::alertOwner` (349) | No: the customer just booked; the confirmation text goes. It quotes nothing and is informational | **Not a list trigger (left out)** | none |
| `SafetyCheckDown` | `RaiseOwnerAlert::forBusiness` only (`SafetyCheckStatus` 78, 108) | n/a: no conversation | Out of the list (CONTEXT already names it) | none |

**How a band is chosen for a conversation on the list.** Take the most urgent (lowest) of: the conversation's `paused_reason` (`life_safety` 1, `asked_for_person` 4, `reply_cap`, `taken_over`, `owner_replied` 6) `[VERIFIED: app/Enums/PausedReason.php:11-15, 'taken_over' 'asked_for_person' 'owner_replied' 'life_safety' 'reply_cap']`, the held draft's stored `gate.reason.code` when it is in `SendFixedReply::COMPLAINT_CODES` (band 2) `[VERIFIED: app/Actions/SendFixedReply.php:34, ['label:complaint', 'classifier:complaint', 'classifier_intent:complaint']]`, and the conversation's live alerts (see D-04). Reading the complaint from the draft's own stored code avoids an alert join and survives replaced drafts (a replacement draft may raise no new alert: `ownerNeedsAlertFor`, 1933-1949).

#### Is any reason left out of the list? Yes, two. This goes back to Ian.

1. `AppointmentBooked` is never a list trigger. It is informational, raised after the customer booked; nobody is waiting on the owner.
2. `ChangeRequest` is a list trigger only when it replaced a draft's alert (band 5). When the scheduling reply was sent and nothing is held (RunFrontDesk 506-520), the conversation is not waiting on a person, so it is not on the list; the owner still gets the text alert.

And two reasons research **adds** to retention rule 2 so nothing the list exists for can fall off it: `LifeSafety` raised for a web form (no pause, no reply, band 1) and `SafetyCheckMissing` (band 3). If Ian disagrees with either addition or either omission, the table changes before planning.

### D-04 rule 2 and D-05: can it be found from existing rows?

**Yes. No new column, no new alert state.** The facts all exist:

- `owner_alerts` rows: `conversation_id`, `message_id` (the customer text for these reasons), `reason`, `created_at`, one row per recipient (so group by conversation) `[VERIFIED: database/migrations/2026_10_12_000004_create_owner_alerts_table.php; app/Models/OwnerAlert.php:48-60 casts 'reason' => AlertReason::class]`.
- A person's send: an outbound message on the customer's phone from a person. **An approved draft is the draft row turned into the sent message and keeps `author = agent`** with `resolved_by` set `[VERIFIED: app/Actions/SendOwnerReply.php:137-150, 'resolved_by' => $by->id; app/Actions/ResolveDraft.php:62-72]`. So "a person sent it" is `direction = out`, status in `MessageStatus::onTheCustomersPhone()` `[VERIFIED: app/Enums/MessageStatus.php:27, returns [self::Received, self::Sent, self::Delivered]]`, and (`author = owner` or `resolved_by is not null`). Checking `author = owner` alone, as `PausedConversationsWaiting` does, misses approved drafts.
- Hand back: `activities` row `type = agent_resumed` on the contact, `occurred_at` `[VERIFIED: app/Actions/HandBackConversation.php:47-50, 'type' => ActivityType::AgentResumed]`; it also clears `paused_at`.
- Close: `conversations.status = closed` plus an `activities` note `'summary' => 'Conversation closed by owner'` `[VERIFIED: app/Actions/CloseConversation.php:35-41]`.
- Reopen sets `status = open`, nulls `closed_at`, and writes `'summary' => 'Conversation reopened by owner'` `[VERIFIED: app/Actions/ReopenConversation.php:54-61]`.

**Recommended derivation** (one query class, plain arrays out; names are a sketch):

```
personActAt   = latest of: owner/approved send (above), agent_resumed activity, close note
                (all compared in PHP to avoid SQLite/Postgres disagreement; see Pitfall 8)
lastCustomerAt = latest inbound customer message happenedAt (sent_at ?? created_at)

on the list when the conversation is Open and ANY of:
  (a) it has a draft (status draft)                                  -> held draft
  (1) paused_at is not null AND NOT (personActAt > lastCustomerAt)   -> rule 1
        (no customer text at all: NOT (personActAt >= paused_at))
  (2) a qualifying alert exists with created_at > personActAt        -> rule 2
        qualifying reasons: front_desk_failed, opted_out_message,
        safety_check_missing, and life_safety when the conversation is not paused
```

- **Rule 1** holds: a paused conversation stays while paused whoever wrote last. The front desk's own line (`author = agent`, no `resolved_by`) is not a person, so a safety or asked-for-person thread no longer drops off. A customer text after the person's last act brings it back ("the item returns only if a rule matches again").
- **Exit rule**: a person's send, a hand back and a close all raise `personActAt`; `ReopenConversation` raises nothing. An opted-out customer cannot be texted by anyone: `OutboundSender::whyBlocked` refuses first for every origin, the owner's own reply included `[VERIFIED: app/Actions/OutboundSender.php:241-245, if ($contact->isOptedOut())  ... return self::OPTED_OUT."{$date}."]`, so the only exit for an opted-out item is Close, as Ian's amendment foresaw.
- **Close then Reopen (Q2).** Reopen nulls `closed_at`, so after a reopen only the timeline note remembers the close. To make "Reopen puts nothing back by itself" true under a derived rule, count the note `Conversation closed by owner` (`type = note`, exact summary) as a person act. Put the string in one constant shared by `CloseConversation` and the query so the two cannot drift. If Ian would rather not key on a note's words, the alternative is to accept that a reopened conversation returns while its alert still has no person act after it (arguably true: the customer still has not been answered). **Recommended: key on the note via the shared constant.** Either way no column or state is added.
- **The reason line** for a rule 2 item should not parse `owner_alerts.body`: the body is `"{who}: {why}"` where `who` may itself contain a colon, and there is no `why` column `[VERIFIED: OwnerAlertText::build, app/Actions/OwnerAlertText.php, first line is "{$who}: ".(filled($why) ? trim($why) : $reason->plainWords())]`. Derive it from stored facts: contact opted out, then "The customer opted out of texts, so call them."; else a failed outbound message after the customer's text (`status = failed`), then "The reply could not be sent."; else `AlertReason::plainWords()`. For `OptedOutMessage` the sentence is fixed (Wording E).
- **The tel link (D-26)** shows when the item is rule 2 and `contact->isOptedOut()` is true (`OptedOutMessage` always; a `FrontDeskFailed` only for the opt-out cause), so no string match is needed.

### D-09: how to shorten the customer's text

**Cut in PHP.** `Str::limit($text, 120)` is multibyte-safe (checked: 130 "é" characters limit to 120 plus "...") `[VERIFIED: run with vendor/autoload, 2026-12-21]`. Filament also ships both options: `TextColumn::limit()` is just `Str::limit` applied to state `[VERIFIED: vendor/filament/tables/src/Columns/Concerns/CanFormatState.php:328-331, 435-436]`, and `lineClamp()` sets `--line-clamp` which `.fi-ta-text-item` uses `[VERIFIED: public/css/filament/filament/app.css, rule ".fi-ta-text-item:not(.fi-bulleted li.fi-ta-text-item){-webkit-line-clamp:var(--line-clamp,none)..."]`. Choose the PHP cut: line clamping only hides text, so a screen reader would still read all 1,600 characters of an SMS as the link's description (P-03 points `aria-describedby` at it).

**Order matters (UI-SPEC P-05 has it backwards).** `HiddenCharacters::marked()` turns every newline into the words `[line break]`. Tested: `marked` first gives `Hi[line break]there[line break]x [hidden character]y...`; `squish` first gives `Hi there x [hidden character]y[hidden character]z` `[VERIFIED: run 2026-12-21]`. Use `Str::squish` first (it turns newlines and tabs into spaces but does **not** remove zero-width or direction-control characters), then `HiddenCharacters::marked`, then `Str::limit`. Also note CONTEXT D-09 says the card marks hidden characters "the way the card does today": it does not; `conversation-thread.blade.php` lines 15 and 20 only `Str::limit(Str::squish(...), 160)` `[VERIFIED: resources/views/livewire/conversation-thread.blade.php:15, 20]`. The list adds marking; the card's own paragraph should get it too (one helper, `CustomerText::forOwner()`, in `App\Support`).

### D-10: the who-label and the number markup

One class, `App\Support\ContactLabel` (name it as you like), with `who(Contact|array): string` and `phone(?string): ?string`. `App\Support\PhoneNumber` already exists with `toE164()` and `national()` `[VERIFIED: app/Support/PhoneNumber.php:45, public static function national(string $e164): string]`. **Do not call `national()` for the owner label as is**: it formats any parsed number in its own national style (a UK number becomes "020 7946 0958", which is not "as stored"). Rule: `+1` plus ten digits prints `(555) 201-4477`; anything else as stored (see Q5 for the grouping question); no name and no phone prints the email; none of the three prints "A customer with no name or number" (UI-SPEC For Ian 6, Ian approved).

Markup: no `aria-label` on a number. A visible number with a different spoken name would break WCAG 2.5.3 (Label in Name); the visible text is the spoken text. Plain text `(555) 201-4477` is read in groups; the "one whole number" finding in 09-UAT was the raw `+15552014477` `[CITED: .planning/phases/09-owner-intelligence/09-UAT.md:23, "VoiceOver in Chrome reads the contact Phone value as one whole number"]`. Whether the grouped digits read well is a UAT walk item `[ASSUMED: A2]`. The call link is `<x-filament::link href="tel:+15552014477">Call (555) 201-4477</x-filament::link>`: build the `href` from the stored E.164 only after `preg_match('/^\+\d{7,15}$/')`, because Filament does not escape attribute values passed through `extraAttributes` and `href` goes to the browser as a URL. The contact screen's Phone entry (`TextEntry::make('phone_e164')`, `ContactInfolist.php:31`) takes `formatStateUsing(ContactLabel::phone(...))`. Sites that print who today and need the formatter (P-08): `ContactResource.php:43`, `ContactsTable.php:20`, `ContactInfolist.php:30`, `ConversationsTable.php:20`, `ConversationInfolist.php:24`, `Schedule.php:104`, `NewLeads.php:33`, `TodaysConversations.php:45`, `ScheduleSection.php:100`, `VisitActions.php:102`, `BlockTime.php:100` `[VERIFIED: grep "(no name)" over app/ and resources/, 2026-12-21]`. `TodayRecord.php:94` writes a records file, not an owner screen: leave it.

### D-14: may the platform call `DurationText` where it lives?

**Move it.** `DurationText` is `App\Rooms\OwnerIntelligence\DurationText` `[VERIFIED: app/Rooms/OwnerIntelligence/DurationText.php]`. The room is optional: Phase 9 D-09 kept card rendering in `app/Records/` precisely "so the room stays optional" and nothing depends on it `[CITED: .planning/phases/09-owner-intelligence/09-CONTEXT.md:65]`, and the provider docblock says "nothing depends on it (D-09)" `[VERIFIED: app/Rooms/OwnerIntelligence/OwnerIntelligenceServiceProvider.php docblock]`. The dashboard list shows on every business, with or without the room. No architecture test forbids the call (`tests/Unit/ArchitectureTest.php` has no rule about `App\Rooms`, `grep -rn "arch(" tests` read), and platform code already uses other rooms' classes (`BookingSettings` is imported by ten platform classes), so it would work; but a platform feature depending on an optional room's class is the thing D-09 avoided. Move the class to `App\Support\DurationText` unchanged, move `tests/Unit/OwnerIntelligence/DurationTextTest.php` beside it with the same 20 rows, update the three importers (`ContactInfolist.php:9`, `TimeToBooked.php`, `TimeToBookedTest.php:8`). One formatter, same behavior, same tests. `format(int $seconds)`: under 60 seconds reads `under a minute`, which gives "Waiting under a minute" with no change `[VERIFIED: DurationText::format, lines 24-39]`. Feed it integer seconds from `now()->getTimestamp() - $customerText->happenedAt()->getTimestamp()`, clamped at 0: Carbon 3.14.2's `diffInSeconds` returns a signed float (checked: `$past->diffInSeconds(now())` is positive, the other way is negative) `[VERIFIED: run 2026-12-21]`.

### D-28: can existing drafts show the new words?

**Yes, by redrawing at read time from stored data, without rewriting any stored row.** A draft's `gate` stores `reason.code` and `reason.plain` `[VERIFIED: app/SendRule/Verdict.php:61, 'reason' => ['code' => $reasonCode, 'plain' => $plain]]`; `meta` stores the price lookups `[VERIFIED: RunFrontDesk.php:407 'price_pending' => $this->slugsWith($picks, PricePick::NEEDS_ANSWERS); :554 'price_open' => ...]`; and a no-words hold records `inputs.agent_reply = ''` `[VERIFIED: app/SendRule/DecideSendOrDraft.php:144, 'agent_reply' => '']`. One reader class, `App\SendRule\HeldReasonWords::for(Message $draft): string`, switches on the stored code and falls back to the stored `reason.plain` whenever it lacks what it needs. Readers of the stored sentence today: the thread card (`conversation-thread.blade.php:7`), `DraftsWaiting.php:37`, `CustomerCard.php:431`, and `GateExport.php:108`. The first three should call the new reader; `GateExport` must keep exporting what was stored `[VERIFIED: grep "reason'\]\['plain'\]" over app/ and resources/]`. Also write the new words at hold time (`noPriceReason()`, `Verdict::plainReasonFor()`), so new `gate.reason.plain` values are right even for readers that do not redraw (the timeline's `DraftHeld` activity summary and the owner alert body keep the words stored at the time; they are not redrawn and not rewritten).

Which stored code each of the four todo cases carries, and what separates them `[VERIFIED: RunFrontDesk.php:327-336, 361-362, 1444-1460, 1897-1908; Verdict.php:106-163]`:

| Todo case | Stored `gate.reason.code` | What tells it apart from a true "no price" | Current plain (wrong) |
|-----------|---------------------------|---------------------------------------------|-----------------------|
| A service waiting on the customer's answers | `price:no_sentence` | `meta.price_pending` lists its slug (`NEEDS_ANSWERS`). A true no-price slug is in `meta.price_open` but not in `meta.price_pending` | "Held: no price on file for AC repair" |
| Both kinds in one text | `price:no_sentence` | slugs in both lists | "Held: no price on file for X and Y" |
| A blank-words promise | `label:promise` (`codeHoldReason`: `$words === '' && $run->reply->label === ReplyLabel::Promise`) | `gate.inputs.agent_reply === ''` | "Held: makes a promise" |
| A failed reading | `classifier_failed` | none needed: the code is the cause | "Held: the safety check did not answer" |
| An unsure person reading | `classifier_unsure:asks_for_person` | none needed | "Held: may want to talk to a person" |
| Any other unsure reading | `classifier_unsure` (and any detail but `asks_for_person`) | none needed | "Held: the safety check was not sure" |

**An important correction to the todo's premise.** On the main path in the current code the three reading and promise causes are chosen **before** `price:no_sentence` (`elseif ($words === '' && $codeHold !== null)` at line 327 precedes the `price:no_sentence` branch at 333-335), so today they already read their own sentences; the 02.1 review line numbers (282-284, 1066) are from an older file. What is still wrong in current code: (1) the NEEDS_ANSWERS case, which really does print "no price on file" (a test asserts it: `tests/Feature/FrontDesk/PriceSentenceTest.php:400-409`), and (2) a blank reply with no price asked at all, which also falls into `price:no_sentence` with an empty name list and prints "Held: no price on file for this question" `[VERIFIED: the branch at RunFrontDesk.php:333-335 is reached when $words === '' and $codeHold === null, whatever the picks]`. Plan DSGN-04 test-first: one failing test per row above (and the blank-reply case), then change the words. The UI-SPEC's approved sentences stand either way.

One reader detail: the service names in the redrawn sentence come from the live folder (`$this->activeConfig->service($slug)['name']`, as `noPriceReason` does today). A service renamed since the hold would show its new name; if the slug is gone, use "a service not in your folder", the wording the current code already uses `[VERIFIED: RunFrontDesk.php:1449]`.

### D-29: one time format

Real surface (not only "28 test files"):

- **One formatter already feeds most surfaces: `BookingSettings::timeText()`** `[VERIFIED: app/Rooms/ScheduleAndBooking/BookingSettings.php:112-115, format('g:i A')]`. It is used by the booking page (`BookingPage::timeLabel`, which swaps the space for a non-breaking space), `renderConfirmation`/`renderReminder`/`renderVisit` (`{time}`, lines 77-100, 143-150), `spanText`, the Schedule, the alerts, `TodayRecord`, `VisitAskedAbout`, `VisitActions` and the actions' timeline notes.
- `BusinessClock::timeWords()` (lowercase, already drops `:00`) `[VERIFIED: app/Icm/BusinessClock.php:187-193 (the method is at 190), "8 am" on the hour, "8:30 am" otherwise; return $time->minute === 0 ? $time->format('g a') : $time->format('g:i a')]`.
- Owner lines `M j, g:i a`: `conversation-thread.blade.php:14, 19, 76`, `business-folder.blade.php:17, 44, 78`, `dev-chat.blade.php:10`.
- Long lines `l, F j, Y \a\t g:i A`: `CustomerCard.php:310`, `WalkWorldReader.php:165`, `ContactInfolist.php:117`, `AppointmentsRelationManager.php:74`.
- Filament `dateTime()` (24-hour default `M j, Y H:i:s` `[VERIFIED: vendor/filament/support/src/Concerns/HasDefaultDataFormattingSettings.php:15]`): `ContactInfolist.php:47, 50, 75`, `ProjectsRelationManager.php:76, 86`. A panel-wide format string cannot drop `:00`, so each is a `formatStateUsing()` through the formatter.
- Not changed: `FrontDeskPrompt.php:390, 401` (model-facing), `RecordsWriter.php:367` and `CustomerCard.php:162` (`Y-m-d H:i`, records files).

Put the formatter in `App\Support` (for example `ClockText::time(CarbonInterface $t): string` returning `$t->minute === 0 ? $t->format('g A') : $t->format('g:i A')`, plus `ownerDateTime()` for `M j, ` prefix) and make `BookingSettings::timeText()` and `BusinessClock::timeWords()` call it. That keeps one formatter, leaves the 10+ callers of `timeText` untouched, and (like the DurationText move) keeps platform code from depending on a room's class.

Tests: **the count is 55 test files, not 28.** `grep -rlE ":00 ?(AM|PM|am|pm)" tests` gives 30 (one is a comment in `tests/Pest.php:530`, not a quote); `grep -rlE "[0-9]:[0-9]{2} (AM|PM)" tests` gives 28 (the "28" CONTEXT counted); the lowercase holding-reply and thread forms (`[0-9] (am|pm)`, `M j, g:i a`) add more, 55 in the union `[VERIFIED: grep counts run 2026-12-21]`. Do not trust a count: change the formatter first behind a failing test, run the full suite, and fix each failure as it names itself. Dashboard-order tests that quote widget headings (`DashboardWidgetsTest.php:64,101,175-176`, `FrontDeskBootTest.php:107-108`, `LeadsBootTest.php:85-86`, `RoomSectionTest.php:65`, `LeadsSectionTest.php:192`) change with the new "Needs you" heading.

### D-12, D-19, D-23: polling focus and scroll in Livewire

Facts `[VERIFIED: vendor source]`: `wire:poll` is applied by Filament on `.fi-ta-content-ctn` (`vendor/filament/tables/resources/views/index.blade.php:915`); each record is an `<li role="listitem" wire:key="{id}.table.records.{recordKey}">` (line 1277-1281) and, with a content layout, the whole row is one `<a class="fi-ta-record-content">` built from `recordUrl()` plus `extraRecordLinkAttributes()` (lines 1326-1334). Livewire keys let morph keep the same DOM node, so a keyed `<a>` that is still in the list keeps focus through a poll `[ASSUMED: standard morph behavior, to be proven by the browser test, A3]`. Livewire 4.4.7 exposes `morph.removing` and `morph.removed` hooks with `{ el, component }` `[VERIFIED: vendor/livewire/livewire/dist/livewire.js:15991, 15996]`.

- **List (D-12).** Rows are keyed, so focus stays. For "focus goes to the list heading when the focused item left", register once per page (`@script` in the widget's own view) `Livewire.hook('morph.removing', ({ el }) => { if (el.contains(document.activeElement) && el.getAttribute('role') === 'listitem') queueMicrotask(() => heading.focus()) })`, where the heading is `<span id="needs-you-heading" tabindex="-1">` (P-06). Guard the registration so a re-initialized widget does not add a second listener.
- **Thread (D-19).** Remove the `max-height: 60vh; overflow-y: auto` wrapper and its `x-init="$el.scrollTop = $el.scrollHeight"` (`conversation-thread.blade.php:64`). Messages keep `wire:key="message-{id}"` (line 73), so morph keeps existing nodes. A new message appended at the bottom cannot move content above the viewport. A callout appearing in the card above the viewport can: Chromium's scroll anchoring absorbs it, Safari has none `[ASSUMED: A4]`, so the iPhone pass in the UAT walk is where that is judged.
- **Paging (D-23).** `#[Locked] public int $shown = 30;` plus `public function showEarlier(): void { $oldestShownId = ...; $this->shown += 30; $this->js(...) }` or a dispatched event the view listens for, so focus goes to `#message-{oldestShownId}` (each message `tabindex="-1"`). `$shown` is locked, so a browser cannot set it (P-22). The poll re-renders with the same `$shown`, so it never cuts back to 30. Query: `messages()->reorder('id','desc')` with `limit($shown)` then reverse, and a separate `count()` for "Showing the latest 30 of 112 messages."
- **Empty-list polling (a verified trap).** With a content layout the poll wrapper is only rendered when records exist: `@if (((! $content) && (! $hasColumnsLayout)) || ($records === null) || count($records))` wraps the `wire:poll` div `[VERIFIED: vendor/filament/tables/resources/views/index.blade.php:912-915]`. An empty Needs you list would therefore never refresh itself, and "No one is waiting on you." would sit on screen while someone starts waiting. Fix: supply the empty state yourself (below) with `wire:poll.5s` on its root element.
- **Empty-state icon.** `Table::emptyStateIcon(null)` cannot remove it: `getEmptyStateIcon()` falls back to a default icon `[VERIFIED: vendor/filament/tables/src/Table/Concerns/HasEmptyState.php:121-126]`. P-07's "icon turned off" needs `Table::emptyState(View|Htmlable|Closure)` instead; Filament then prints `{{ $emptyState }}` in place of its own block (`index.blade.php:2646-2648`). The same view carries the error line when the load failed.
- **How a browser test proves it** (pest-plugin-browser 5.1.2). `waitForFunction()` and `waitForURL()` never wait (STATE.md Phase 07). Use a Playwright locator wait on a marker the page sets itself: register `Livewire.hook('commit', ({ succeed }) => succeed(() => { document.documentElement.dataset.polled = String(Number(document.documentElement.dataset.polled ?? 0) + 1) }))` through `$page->evaluate(...)`, trigger a refresh with `$page->evaluate("() => Livewire.all()[n].\$refresh()")` or wait the real 5 s, then `$browser->locator('html[data-polled="1"]')->waitFor(['state' => 'attached'])` and assert `document.activeElement` and `window.scrollY` with `evaluate`. The helpers `waitForFocusSelector()`, `expectFocusOn()`, `focusedName()` and `pressKey()` in `tests/Pest.php:506-590` already do the focus half. Rows can be changed mid-test from the test process: the plugin's in-process server shares the test's database (`RoomAccessibilityTest.php` docblock). Chromium is the only browser installed (`~/Library/Caches/ms-playwright` holds chromium only), so Safari and VoiceOver stay UAT.

### D-39 and A11Y-03: how the axe check runs, and light and dark everywhere

How it runs today: `RoomSectionAxe::report($page, $roomKey)` runs `window.axe.run({include: [['[data-room-section="<key>"]']]}, {runOnly: wcag2a, wcag2aa, wcag21a, wcag21aa, wcag22aa; rules: {'target-size': {enabled: true}}})` on one room's section; `assertClean()` fails on zero rules checked or any violation `[VERIFIED: tests/Rooms/RoomSectionAxe.php:21-60]`. `pageAxeReport(Page $page)` in `tests/Pest.php:626` runs the same options on the whole document. axe is "the copy the Pest browser plugin puts on every page". `FrontDeskBootTest.php:25` and `TeamBootTest.php:21` say they add no section, so no axe call, "04 D-27 starts the accessibility check ... in Phase 11".

How to run both modes: `visit($url)->inDarkMode()` and `->inLightMode()` set Playwright's `colorScheme` `[VERIFIED: vendor/pestphp/pest-plugin-browser/src/Api/PendingAwaitablePage.php:54-71]`. The panel's default theme mode is `system` and the page script reads `window.matchMedia('(prefers-color-scheme: dark)')` when no `theme` is in local storage `[VERIFIED: vendor/filament/filament/resources/views/components/layout/base.blade.php:114-123]`, so the emulation turns dark mode on. Make one dataset `['light', 'dark']` (or a helper `axeInBothModes($url)`) and call it for every owner screen in the UI-SPEC list. Combine with `->resize(375, 812)` (and 390); the existing tests chain `visit($url)->resize(375, 812)` and `->on()->mobile()` `[VERIFIED: tests/Feature/Filament/BusinessFolderWalkLinesBrowserTest.php:143; ScheduleKeyboardTest.php:105]`. That `->inDarkMode()->resize(...)` chain works is `[ASSUMED: A5]`; the two calls are on `PendingAwaitablePage` and `Webpage`, so spike it first.

**Front desk and team rooms.** Their claimed widgets are pointers (no `data-room-section` hook), so `RoomSectionAxe` cannot scope to them. Run `pageAxeReport()` on `/admin` in both modes in their boot tests (a superset of the claimed widgets), or give the widget's own view a `data-room-widget` attribute and add a small `RoomSectionAxe::reportSelector()`. Recommendation: the page-level call, because the Needs you widget needs a custom view anyway and the whole dashboard must pass.

**Five exemptions to remove** (Phase 11 inherits them; none is in CONTEXT or the UI-SPEC):

| Where | What is exempt | Fix |
|-------|---------------|-----|
| `tests/Feature/Filament/BusinessFolderWalkLinesBrowserTest.php:122` | `'color-contrast' => ['enabled' => false]` (the `#dc2626` lines) | Callouts replace the red lines; delete the exemption |
| `tests/Feature/Filament/ContactScreenKeyboardTest.php:225` | `'exclude' => [['.fi-in-placeholder']]` (gray placeholders "(no email)", "(unknown)" fail contrast) | Not a looks item: contrast gates. Replace `->placeholder('(no email)')` entries (ContactInfolist lines 30-45) with `->default()` or `->state()` text that renders as ordinary text `[ASSUMED: A6, prove with axe]`; the Name field's "(no name)" (P-08 keeps it) has the same problem |
| `tests/Feature/Filament/DraftVisitLineKeyboardTest.php:60` and `DraftBookingLinkKeyboardTest.php:56` | axe scoped to the box, "the rest of the Needs you block waits for Phase 11 (02.1 D-48)" | Widen to the whole conversation page |
| `tests/Feature/Filament/AppointmentsKeyboardTest.php:100` | axe scoped to the relation manager and dialog, the details list above is "left to the Phase 11 pass" | Widen to the whole contact page |

### D-24: table stacking (confirmed)

`Table::stackedOnMobile()` exists in v5.10.1 `[VERIFIED: vendor/filament/tables/src/Table/Concerns/CanBeStackedOnMobile.php:11]` and its CSS is in the compiled panel stylesheet at `@media (min-width:40rem)` (640 px) `[VERIFIED: public/css/filament/filament/app.css, ".fi-ta-table-stacked-on-mobile" rules under "@media (min-width:40rem)"]`. No theme file needed. `Table::configureUsing(fn (Table $table) => $table->stackedOnMobile())` in `AppServiceProvider::boot()` applies it to every table once (`Configurable` is on Filament's base `Component`, `vendor/filament/support/src/Components/Component.php:14`), instead of editing eight `table()` methods; the eight today are Contacts, Conversations, Schedule, New leads, Today's conversations, the two contact relation managers, and the new Needs you list (which has a content layout and does not need it).

## Architectural Responsibility Map

| Capability | Primary Tier | Secondary Tier | Rationale |
|------------|-------------|----------------|-----------|
| Who is waiting, which band, how long | API / Backend (one query class) | Database (existing rows) | Derived from `messages`, `conversations`, `owner_alerts`, `activities`; no new state (D-05) |
| Needs you list markup, ordering, links | Frontend Server (Filament `TableWidget`, SSR) | Browser (poll, focus script) | Server renders the list; the browser only keeps focus across morphs |
| Poll, focus and scroll rules | Browser (Livewire hooks, Alpine) | Frontend Server | Morph happens in the browser; tests prove it in Chromium |
| Who/phone/time/duration/hold-reason words | API / Backend (`App\Support`, `HeldReasonWords`) | Frontend Server | One formatter each; every surface calls it |
| Hold-reason redraw for existing drafts | API / Backend (reader over stored `gate` and `meta`) | Database (read only) | Stored gate data is never rewritten |
| Sender name on a message | API / Backend (`resolved_by`) | Frontend Server | Needs one write in `SendOwnerReply::handle` (Q3) |
| Table stacking, callouts, details disclosure | Frontend Server (stock Filament) | CDN / Static (compiled CSS) | Only classes already in `public/css/filament/filament/app.css` work |
| Customer booking page time | Frontend Server (Livewire) | API / Backend (`BookingSettings`) | Visible text and spoken name are built from the same string |
| Accessibility check, both modes | Browser (axe in Chromium, Pest) | CI | Executors run it; VoiceOver is the UAT walk |

## Standard Stack

### Core (all installed; no new package)

| Library | Version | Purpose | Why Standard |
|---------|---------|---------|--------------|
| laravel/framework | 13.35.0 | App | `[VERIFIED: composer show, 2026-12-21]` |
| filament/filament (+ tables, widgets, support, schemas, infolists, actions) | 5.10.1 | Panel, `TableWidget`, `Table::records()`, `Stack`, callout, badge, link, section | Already the panel; UI-SPEC is stock Filament only |
| livewire/livewire | 4.4.7 | Thread component, `@script`, `$this->js()`, `dispatch()`, `#[Locked]`, morph hooks | `[VERIFIED: composer show]` |
| pestphp/pest | 5.3.1 | Tests | `[VERIFIED: composer show]` |
| pestphp/pest-plugin-browser | 5.1.2 | Browser tests, axe, `inDarkMode()`, `resize()` | `[VERIFIED: composer show]` |
| nesbot/carbon | 3.14.2 | Time | `[VERIFIED: composer show nesbot/carbon]` |
| giggsey/libphonenumber (via `App\Support\PhoneNumber`) | installed | Phone parsing | Existing; only `+1` formatting is needed, which a regex can do |

### Alternatives Considered

| Instead of | Could Use | Tradeoff |
|------------|-----------|----------|
| `TableWidget` + `Stack` (P-01, approved) | A plain `Widget` with its own Blade view (like `RoomSection`) | A plain widget gives full control of ids, the poll wrapper and the empty state and avoids Pitfalls 1 to 3, at the cost of not using Filament's table chrome. Keep P-01; fall back to the plain widget only if the Wave 0 spike on link names or empty-state polling fails |
| `Str::limit` | `TextColumn::lineClamp()` | Clamp is CSS only; the screen reader still reads everything (D-09) |
| `ContactLabel` regex for `+1` | `PhoneNumber::national()` | `national()` reformats non-US numbers, which breaks "as stored" |

**Installation:** none. `composer.json` and `package.json` do not change (Boost rule: no dependency change without approval).

## Package Legitimacy Audit

No external package is installed or changed in this phase, so there is nothing to audit.

| Package | Registry | Age | Downloads | Source Repo | Verdict | Disposition |
|---------|----------|-----|-----------|-------------|---------|-------------|
| none | | | | | | |

**Packages removed due to [SLOP] verdict:** none
**Packages flagged as suspicious [SUS]:** none

## Architecture Patterns

### System Architecture Diagram

```
Browser (phone, 375/390)
  |  GET /admin  (dashboard)                          Livewire poll every 5 s
  v                                                     |
Filament panel ---- widgets in $sort order -----------+ |
  | 1 NeedsYou (TableWidget, $isLazy=false)           | |
  |     table()->records(fn => WaitingOnYou->list())  | |
  |        |                                          | |
  |        v                                          | |
  |   WaitingOnYou (query class) -- reads --> conversations, messages,        |
  |        |   (never throws out)              owner_alerts, activities,      |
  |        |                                   contacts                       |
  |        |-- band (D-06) + wait seconds + reason line (HeldReasonWords)     |
  |        v                                                                   |
  |   array records [key, who, text, band, reason, wait, url]                 |
  |        v                                                                   |
  |   Stack layout -> ONE <a> per item (recordUrl) -> ConversationResource view|
  |   empty/failed -> custom emptyState view (carries wire:poll.5s)           |
  | 2 NewLeads  3 TodaysConversations  (stackedOnMobile, ContactLabel)        |
  | 4+ room sections (RoomSection views; time + who formatters)               |
  v                                                                            |
ViewConversation page -> Livewire ConversationThread (wire:poll.5s)            |
  card (callouts) -> draft box -> reply box -> live region role=status         |
  thread (latest $shown, "Show earlier") -> messages (who label via resolved_by)|
  header actions: Take over / Hand back (gray, sm) -> existing Actions         |
  Send / Discard -> ResolveDraft / SendOwnerReply -> OutboundSender (unchanged)|
```

### Recommended Project Structure

```
app/
├── Filament/Widgets/NeedsYou.php            # replaces DraftsWaiting + PausedConversationsWaiting
├── Support/
│   ├── WaitingOnYou.php                     # the derivation (band, retention, exit rules)
│   ├── ContactLabel.php                     # who + phone (D-10)
│   ├── ClockText.php                        # the one time formatter (D-29)
│   ├── DurationText.php                     # moved from App\Rooms\OwnerIntelligence (D-14)
│   └── CustomerText.php                     # squish -> mark hidden -> limit (D-09)
├── SendRule/HeldReasonWords.php             # read-time hold sentence (D-28)
├── Enums/                                   # HasLabel on ActivityType, MessageStatus, MessageChannel, ContactStatus, ConversationStatus
resources/views/filament/widgets/needs-you.blade.php         # widget view: wire:poll wrapper + @script focus hook
resources/views/filament/widgets/needs-you-empty.blade.php   # empty / failed state, carries wire:poll.5s
```

Note `app/Support` already exists (`PhoneNumber.php`, `BookingLinkTokens.php`), so this adds no new base folder (Boost rule). `DraftsWaiting` and `PausedConversationsWaiting` are deleted; `RoomClaimedWidgetsTest.php` uses `DraftsWaiting::class` as a stand-in widget in several cases (lines 3, 22, 24, 49, 72), so those cases switch to `NewLeads` or `TodaysConversations`.

**Room ownership of the new widget (07-06: one owner room per widget).** `FrontDeskServiceProvider` claims `[TodaysConversations::class, PausedConversationsWaiting::class]`; `TeamServiceProvider` claims `[DraftsWaiting::class]`. One new widget has one owner. Recommended: **Team claims `NeedsYou`** (its docblock: "the room through which the owner hears about things and acts on them: owner alerts, draft approvals"), and the front desk keeps `TodaysConversations`. Both rooms then still have a claimed widget to run axe on. Update `FrontDeskBootTest.php` and `TeamBootTest.php` (the latter asserts `->and($room->claimedWidgets)->toBe([DraftsWaiting::class])`) and the two provider docblocks.

### Pattern 1: records from a query class, with a failure that never reaches the dashboard

```php
// Source: vendor/filament/tables/src/Concerns/HasRecords.php:95-130 (array or Collection records, keyed)
public function table(Table $table): Table
{
    return $table
        ->heading(new HtmlString('<span id="needs-you-heading" tabindex="-1">Needs you</span>'))
        ->records(function (): array {
            try {
                return app(WaitingOnYou::class)->list();   // list<array{key: string, ...}>
            } catch (Throwable $exception) {
                report($exception);
                $this->loadFailed = true;                   // read later by the empty-state view
                return [];
            }
        })
        ->columns([Stack::make([/* who+badge, text, reason, wait */])])
        ->recordUrl(fn (array $record): string => ConversationResource::getUrl('view', ['record' => $record['conversation_id']]))
        ->poll('5s')
        ->emptyState(fn () => view('filament.widgets.needs-you-empty', ['failed' => $this->loadFailed]));
}
```

The records closure runs before the empty state is evaluated (records at `index.blade.php:158`, empty state at 2646), so the flag is set in time. A widget that throws while rendering would 500 the whole dashboard (the widget is not lazy), so the catch is required (D-15, and the RoomSection precedent `RoomSection::getViewData`, lines 76-95).

### Pattern 2: the link's name from visible parts

P-03: `aria-labelledby` pointing at the who, badge, reason and wait elements, `aria-describedby` at the text. `Table::extraRecordLinkAttributes()` and `TextColumn::extraAttributes()` both accept closures and **do not escape values** (`vendor/filament/tables/src/Table/Concerns/HasRecordUrl.php:84-86` "Attribute values are not escaped when rendered"; `HasExtraAttributes` merges with `escape: false`). Build ids only from the numeric conversation id, never from the customer's name or text. Whether `TextColumn::extraAttributes()` puts an id on the element you need inside a `Stack` is not verified: **Wave 0 spike**, asserting the rendered accessible name through Playwright `getByRole('link', ['name' => ...])`. If it does not work, set `aria-label` through `extraRecordLinkAttributes()` built from the same strings and wrapped in `e()` (still starts with the visible who text, which is what 2.5.3 needs).

### Pattern 3: the stored hold sentence, redrawn at read time

```php
// Reads stored gate.reason.code, gate.inputs.agent_reply and meta.price_pending / price_open.
// Falls back to the stored gate.reason.plain, then 'Held for your review'.
HeldReasonWords::for($draft);   // used by the card, the list, CustomerCard; GateExport keeps stored words
```

### Anti-Patterns to Avoid

- **Counting only `author = owner` as a person's send.** An approved draft keeps `author = agent`; use `resolved_by`.
- **Parsing `owner_alerts.body` for the reason.** There is no `why` column; derive from stored facts.
- **Setting `aria-label` or any extra attribute from customer text without `e()`.** Filament does not escape it.
- **Calling `HiddenCharacters::marked()` before `Str::squish`.** Every newline becomes "[line break]".
- **Adding a Tailwind class or `style=` in a custom Filament view.** New classes do not compile; P-45 counts `style=` attributes and the count may only go down. Only Filament's own `fi-*` classes present in `public/css/filament/filament/app.css` work, and that file is gitignored and built by `filament:upgrade`, so check classes against the built file.
- **Putting `DurationText` or the time formatter in a room.** Platform screens must not depend on an optional room.

## Don't Hand-Roll

| Problem | Don't Build | Use Instead | Why |
|---------|-------------|-------------|-----|
| Phone parsing and E.164 | A regex parser | `App\Support\PhoneNumber::toE164()` (libphonenumber) | Already the one validator at ingest; only the `+1` display is a one-line format |
| Hidden-character marking | Your own control-character stripper | `App\Icm\HiddenCharacters::marked()` | One definition of the set (05 D-19, D-25), used by the sync and the walks |
| Duration words | New minute/hour/day text | `DurationText::format()` (moved) | Boundaries are tested (20 rows) |
| Table stacking below tablet | CSS or per-column `visibleFrom` | `Table::stackedOnMobile()` | Compiled, stock, nothing hidden |
| Warning and failure blocks | Colored `<p>` | `<x-filament::callout color icon heading>` | Compiled colors for both modes; replaces `#dc2626` |
| Field error markup | Red `<p>` | `.fi-fo-field-wrp-error-message` (compiled, danger-600 light and danger-400 dark) | Contrast follows the mode |
| Soft limit on the thread | Browser-set page size | `#[Locked]` Livewire property | Locked props cannot be set from the browser |
| Dark-mode proof | Toggling local storage by hand | `visit()->inDarkMode()` | Plugin API; Filament follows `prefers-color-scheme` |
| Send/Discard/Take over logic | New code paths | The existing actions | Chokepoint rule: only wording, color and placement change |

**Key insight:** every shared string or number in this phase already has, or should have, exactly one home in `App\Support` or `App\SendRule`; most bugs in a phone pass come from a second formatter that disagrees with the first.

## Common Pitfalls

### Pitfall 1: an empty Needs you list stops polling
**What goes wrong:** the owner sits on "No one is waiting on you." while a customer starts waiting.
**Why:** `wire:poll` is only rendered when the table has records and a content layout (`index.blade.php:912-915`).
**Avoid:** supply the empty state as a view with `wire:poll.5s` on its root and test it: empty list, create a waiting conversation, locator-wait for the item with no reload.
**Warning sign:** the browser test passes only after a manual refresh.

### Pitfall 2: the empty-state icon cannot be nulled
`getEmptyStateIcon()` falls back to a default (`HasEmptyState.php:121-126`). Use `emptyState()` with a view (`index.blade.php:2646-2648`). The stock empty block also carries `role="status"`, a live region; your own view decides whether it announces.

### Pitfall 3: the link has no accessible name from its parts
A `Stack` row is one `<a>` whose name is all its text in DOM order, so the screen reader reads the customer's words in the middle of the name. Wire the name and description as in Pattern 2 and prove the name with `getByRole`.

### Pitfall 4: P-05's order of operations
`marked` before `squish` prints "[line break]" in every multi-line SMS. Squish, then mark, then limit. Squish does not strip zero-width characters.

### Pitfall 5: "who sent it" from `author`
An approved or edited draft keeps `author = agent`; only `resolved_by` says a person sent it `[VERIFIED: app/Actions/SendOwnerReply.php:147 'resolved_by' => $by->id inside sendDraft(); the draft row becomes the sent message (docblock, D-54)]`. Use one rule for the thread label, the list's exit rule and tests: person = `author = owner` or `resolved_by` not null.

### Pitfall 6: typed owner replies never write `resolved_by`
`SendOwnerReply::handle` calls `outboundSender->send($conversation, $body, MessageAuthor::Owner, SendOrigin::Owner)` with no attributes and then pauses with `$by` `[VERIFIED: app/Actions/SendOwnerReply.php:90-92]`; the only writers of `resolved_by` are `sendDraft` (line 147) and `ResolveDraft::discard` (line 97). So every typed reply would read "A team member" under D-18. The fix is one pass-through attribute (`['resolved_by' => $by->id]`, a fillable column) on that call, tests first (sending path), nothing about what is sent or when. Replies typed before the change read "A team member", which D-18 already allows. The deleted-user case is covered: `resolved_by` is `nullOnDelete` `[VERIFIED: database/migrations/2026_10_12_000006_add_draft_resolution_to_messages_table.php:21]`.

### Pitfall 7: an opted-out customer cannot be texted by anyone
`whyBlocked` refuses the owner's reply when the contact is opted out (`OutboundSender.php:241-245`). The reply box shows the opted-out sentence; Hand back needs a pause. Close is the only exit. The tel link is the owner's route.

### Pitfall 8: one-second timestamps
Models document "Timestamps have one-second resolution, so the id breaks ties" (`Conversation::messages()` docblock). An alert and a person's send in the same second tie. Compare strictly (`alert.created_at > personActAt`), do the comparison in PHP over small collections (SQLite and Postgres disagree on timestamp text comparison; `SendFixedReply::answeredAfter` already does this), and test the tie.

### Pitfall 9: the closed conversation with a held draft
`CloseConversation` does not touch drafts, so today a closed conversation's draft stays in "Drafts waiting" forever, though the owner cannot send it (`whyBlocked` closed) and can only Discard. See Q4.

### Pitfall 10: the Business Folder reads stored sync lines
`lastSync()['errors']` come from the stored rejected version. Walk lines written before the D-35 change still end "vN stays live." in storage; the page will show them until the next sync. Not a bug; do not rewrite stored data.

### Pitfall 11: callouts add `<h4>` headings
`<x-filament::callout>` renders `<h4 class="fi-callout-heading">` `[VERIFIED: vendor/filament/support/resources/views/components/callout.blade.php]`. Several callouts on one page add several headings to VoiceOver's heading list, and one inside the status region makes the live region announce as a heading. Acceptable and stock; check the UAT walk.

### Pitfall 12: Filament `dateTime()` and `Color::Green`
Five `dateTime()` columns print 24-hour time (see D-29). `ConversationsTable` colors its status badge with `Color::Green` rather than the semantic `success` (`ConversationsTable.php:26`): looks-only, go to the todo.

### Pitfall 13: all 20 `ActivityType` cases print raw
`ContactInfolist::activityBadge` returns `$type->value` for every case except `RoomEntry` (`ContactInfolist.php:167-171`), so `text_received`, `draft_held`, `agent_paused`, `owner_alerted` and the rest show raw, not just the four the UI-SPEC table names. D-30 says "every raw value shown on owner screens". The planner labels every case in one `HasLabel` method (and `MessageStatus`, `MessageChannel`, `ContactStatus`, `ConversationStatus`, lead source).

### Pitfall 14: no ARIA snapshot in the plugin
`pest-plugin-browser` 5.1.2 has no `ariaSnapshot()` (grep over `vendor/pestphp/pest-plugin-browser/src`). The UI-SPEC's "Playwright ARIA snapshot of the Contact section" cannot be written as stated. Assert DOM-level instead: every `[role=term]` has non-empty text and is followed by a `[role=definition]`, counted through `$page->evaluate`, and leave the spoken result to VoiceOver. The cause of "empty term" is not confirmed: Filament's entry wrapper emits `role="term"` and `role="definition"` divs (`vendor/filament/infolists/resources/views/components/entry-wrapper.blade.php:44-60, 76`), and a label-less entry renders a screen-reader-only term; no stock override is known to fix it. Treat DSGN/D-38 as a Wave 0 spike (inspect the real tree in Chromium, then the walk) before promising a stock-only fix; if none exists, that comes back to Ian.

### Pitfall 15: stale references to deleted widgets
`docs/BLUEPRINT.md` and `docs/sprints/sprint-1.md` mention `DraftsWaiting`/`PausedConversationsWaiting`; BLUEPRINT must be updated in the same commit (CLAUDE.md).

## Code Examples

### Customer text for the owner (D-09, corrected order)

```php
// Source: verified by running Str::squish and HiddenCharacters::marked, 2026-12-21
public static function forOwner(?string $body, int $limit = 120): string
{
    $text = HiddenCharacters::marked(Str::squish((string) $body));

    return $text === '' ? '(no words)' : Str::limit($text, $limit);
}
```

### The one time formatter (D-29)

```php
// Mirrors BusinessClock::timeWords() (app/Icm/BusinessClock.php:187-193), capital AM/PM.
public static function time(CarbonInterface $at): string
{
    return $at->minute === 0 ? $at->format('g A') : $at->format('g:i A');
}
```

### The waiting line (D-14)

```php
$seconds = max(0, now()->getTimestamp() - $lastCustomerText->happenedAt()->getTimestamp());
$line = 'Waiting '.DurationText::format($seconds);   // "Waiting under a minute", "Waiting 42 minutes"
```

### Thread paging with a locked count (D-23)

```php
#[Locked]
public int $shown = 30;

public function showEarlier(): void
{
    $anchor = $this->messages->first()?->id;      // oldest already showing
    $this->shown += 30;
    unset($this->messages);
    $this->dispatch('focus-message', id: $anchor); // the view: x-on:focus-message.window -> $nextTick focus #message-{id}
}
```
`dispatch()` and `$this->js()` exist in Livewire 4.4.7 `[VERIFIED: vendor/livewire/livewire/src/Features/SupportEvents/HandlesEvents.php:15; SupportJsEvaluation/HandlesJsEvaluation.php:9]`.

### Both modes at both widths (A11Y-03)

```php
it('has no accessibility violation on the dashboard', function (string $mode, int $width) {
    $this->actingAs(User::factory()->create());
    activateExampleFolder();

    $pending = visit('/admin');
    $page = $mode === 'dark' ? $pending->inDarkMode() : $pending->inLightMode();
    $page->resize($width, 812)->assertSee('Needs you');

    RoomSectionAxe::assertClean(pageAxeReport($page->page()));   // helper in tests/Pest.php:626
})->with(['light', 'dark'])->with([375, 390]);
```
(Shape only; the existing tests call `pageAxeReport($browser)` with the Playwright page, see `ContactScreenKeyboardTest.php` and `BusinessFolderWalkLinesBrowserTest.php`.)

### A poll marker the browser can wait on (D-12, D-19)

```php
$browser->evaluate(<<<'JS'
() => Livewire.hook('commit', ({ succeed }) => succeed(() => {
  document.documentElement.dataset.polled = String(Number(document.documentElement.dataset.polled ?? 0) + 1);
}))
JS);
// ...trigger or wait for a poll...
$browser->locator('html[data-polled="1"]')->waitFor(['state' => 'attached']);
```

## State of the Art

| Old Approach | Current Approach | When Changed | Impact |
|--------------|------------------|--------------|--------|
| Two `TableWidget`s with a plain table | One `TableWidget` with `records()` and a `Stack` layout | This phase | One list, one link per item; three Filament quirks above |
| `#dc2626` inline | `<x-filament::callout>` with semantic color | This phase | Contrast follows the mode |
| `wire:poll` in a custom 60vh box | Page-level thread with locked paging | This phase | No inner scroll; Livewire morph keeps nodes |
| Raw enum values in badges | `HasLabel` per enum | This phase | One place per enum |

**Deprecated/outdated:** `waitForFunction()` and `waitForURL()` in pest-plugin-browser 5.1.x never wait (STATE.md Phase 07); use locator waits.

## Runtime State Inventory

Not a rename or migration phase; stored values do not change. Stated so the planner can tell "checked" from "skipped":

| Category | Items Found | Action Required |
|----------|-------------|------------------|
| Stored data | `messages.gate.reason.plain`, `activities.summary` (DraftHeld) and `owner_alerts.body` keep the hold sentence written at the time. Stored rejected syncs keep walk lines ending "vN stays live." | None. Redraw at read time (D-28) only on screens; never rewrite (D-28, Pitfall 10) |
| Live service config | None. No external service holds a name this phase changes | None |
| OS-registered state | None | None |
| Secrets and env vars | None | None |
| Build artifacts | `public/css/filament/filament/app.css` is gitignored and built by `filament:upgrade`; classes used in custom views must exist in the built file | Check classes against the built file in each environment |

## Assumptions Log

| # | Claim | Section | Risk if Wrong |
|---|-------|---------|---------------|
| A1 | `Complaint` is never raised with a conversation that is not also held, paused or `FrontDeskFailed` (derived by reading every call site, not by a test) | D-06 table | A complaint-only conversation would be missing from the list; add a test that fails if it can occur |
| A2 | Grouped digits "(555) 201-4477" read well in VoiceOver in Chrome and Safari | D-10 | UI-SPEC P-43 already routes a bad result back to Ian rather than a hidden second spelling |
| A3 | Livewire morph keeps focus on a keyed `<a>` that stays in the list across a poll | D-12 | The browser test fails; the hook then re-focuses the same item by key |
| A4 | Safari (no scroll anchoring) may shift the view when a callout appears above the viewport on a poll | D-19 | Judged on Ian's iPhone pass; mitigation is to reserve the callout slot or pause the poll while scrolled |
| A5 | `visit($url)->inDarkMode()->resize(w, h)` chains on the plugin objects | A11Y | Spike first; fallback: emulate through Playwright context options |
| A6 | `TextEntry::default('(no email)')` or `->state()` renders as ordinary text that passes contrast, where `->placeholder()` (gray `.fi-in-placeholder`) fails | D-39 | Prove with axe; otherwise use `->color('gray')` text that passes |
| A7 | `Table::configureUsing(fn => stackedOnMobile())` has no side effect on the Stack layout list | D-24 | Skip the call for NeedsYou |
| A8 | Non-US numbers should print grouped (UI-SPEC P-16 example "+44 20 7946 0958") although D-10 says "as stored" | D-10 | See Q5 |
| A9 | `TextColumn::extraAttributes()` can put an id on the badge and text elements inside a `Stack` | Pattern 2 | Use the `aria-label` fallback |

## Open Questions

1. **Q1 (D-06): reasons left out, reasons added.** What we know: two reasons are not list triggers (`AppointmentBooked`; `ChangeRequest` when the reply already went out), two are added to rule 2 (web-form `LifeSafety`, `SafetyCheckMissing`). Unclear: whether Ian agrees. Recommendation: accept as written; this blocks planning per CONTEXT.
2. **Q2 (D-04/D-05): Close then Reopen.** Rule 2 is findable from existing rows. Unclear: whether Ian accepts keying on the close note's exact words (via one shared constant) to keep Reopen from bringing an item back. Recommendation: yes; the alternative is a reopened item returning while its alert is still unanswered.
3. **Q3 (D-18): `resolved_by` on typed replies.** What we know: it is never written. Recommendation: write it in `SendOwnerReply::handle` (tests first); old replies read "A team member". Needs Ian's nod because it edits a sending-path file.
4. **Q4: held drafts on a closed conversation.** Today they stay in Drafts waiting and cannot be sent. Recommendation: the list shows Open conversations only; D-04(a) "every held draft" reads as every actionable one. Say so if you want today's behavior kept.
5. **Q5 (D-10): non-US numbers.** D-10 says "as stored" (`+442079460958`, which a screen reader may read as one number); the UI-SPEC's own example prints `+44 20 7946 0958`. Recommendation: `PhoneNumberFormat::INTERNATIONAL` for non-`+1` numbers (visible text and spoken name still the same string).
6. **Q6: a later automatic answer.** A "No reply sent" item stays until a person acts, even if the customer's next text gets a normal automatic reply (CONTEXT's exit rule names only person acts). Recommendation: keep the literal rule; revisit after UAT.
7. **Q7 (D-06): a held draft whose hold code is `classifier_unsure:asks_for_person` or `label:asks_for_person`.** D-06 puts `AskedForPerson` alerts and pauses in band 4; these drafts raise `DraftWaiting`, so they stay band 6. Recommendation: leave as D-06 reads.
8. **Q8: placeholder wording in room sections.** `RoomSection::FAILED_LINE` and `emptyLine()` say "The wording is a placeholder until the wording pass in Phase 11" (`app/Rooms/RoomSection.php:25-28, 43`), but the UI-SPEC wording table does not cover them. Recommendation: declare them final as written, or add rows for Ian.
9. **Q9: the thread's "Customer" label.** P-18 uses the customer's name or the D-10 fallback; existing tests assert `Customer`/`Front desk`/`You` labels. No decision needed; tests change first.

## Environment Availability

| Dependency | Required By | Available | Version | Fallback |
|------------|------------|-----------|---------|----------|
| PHP | everything | yes | 8.5.12 | none |
| Laravel / Filament / Livewire | the build | yes | 13.35.0 / 5.10.1 / 4.4.7 | none |
| Pest + browser plugin | tests | yes | 5.3.1 / 5.1.2 | none |
| Node / npm | no asset build is needed (no theme file) | yes | v24.12.0 / 11.6.2 | none |
| Chromium for Playwright | browser tests | yes | `~/Library/Caches/ms-playwright` holds chromium-1181..1260 | none |
| Firefox / WebKit | Safari check | no | not installed | Ian's iPhone pass (UAT, D-37) |
| VoiceOver | A11Y walk | manual, Ian's Mac | n/a | UAT only; executors record the walk and never pause (hand-checks rule) |
| SQLite | tests | yes | `phpunit.xml` sets `DB_CONNECTION=sqlite` | none |

**Missing dependencies with no fallback:** none.
**Missing dependencies with fallback:** Safari and VoiceOver (UAT).

## Validation Architecture

### Test Framework
| Property | Value |
|----------|-------|
| Framework | Pest 5.3.1 (+ pest-plugin-browser 5.1.2, pest-plugin-arch 5.0.0) |
| Config file | `phpunit.xml`, `tests/Pest.php` |
| Quick run command | `php artisan test --compact tests/Feature/Filament/DashboardWidgetsTest.php` (swap the path) |
| Full suite command | `php artisan test --compact` (Boost: ask Ian to run the full suite once the narrow tests pass) |

`workflow.tdd_mode` is true in `.planning/config.json`: each task writes its failing test first, and changed-words tests change before the code.

### Phase Requirements to Test Map

| Req ID | Behavior | Test Type | Automated Command | File Exists? |
|--------|----------|-----------|-------------------|-------------|
| DSGN-01 | Bands, order, retention rules 1 and 2, exit rule (send, approved draft, hand back, close, reopen), wait wording, who, empty and failed lines | Feature (Livewire) + unit | `php artisan test --compact tests/Feature/Filament/NeedsYouTest.php` | No, Wave 0 |
| DSGN-01 | Poll keeps focus; focus moves to the heading when the item leaves; empty list polls | Browser | `php artisan test --compact tests/Feature/Filament/NeedsYouBrowserTest.php` | No, Wave 0 |
| DSGN-02 | Card parts, callouts, sender label (`resolved_by`, "A team member"), inline failure line and live region, no 60vh box, paging and focus, header actions gray and small | Feature + browser | `php artisan test --compact tests/Feature/Filament/ConversationViewTest.php` | Yes, edit first |
| DSGN-03 | Offers callout names the path; Technical details closed; walk lines drop "stays live"; no `#dc2626` | Feature + browser | `php artisan test --compact tests/Feature/Filament/BusinessFolderPageTest.php` | Yes, edit first |
| DSGN-04 | One failing test per stored-code row; read-time redraw; stored gate untouched; `gate:export` unchanged | Feature | `php artisan test --compact tests/Feature/FrontDesk/PriceSentenceTest.php` and `GateVerdictTest.php` | Yes, edit first |
| DSGN-05 | Every table `stackedOnMobile`; no sideways scroll at 375 and 390 (`scrollWidth <= clientWidth`); Schedule What >= 240 px at 1280; time formatter; booking page text equals spoken name | Browser + unit | `php artisan test --compact tests/Feature/Filament/ScheduleKeyboardTest.php` and a new `PhoneFitBrowserTest.php` | Partly |
| A11Y-03 | axe in light and dark, 375 and 390, every owner screen; the five exemptions removed; front desk and team join | Browser | `php artisan test --compact tests/Feature/Rooms/TeamBootTest.php tests/Feature/Rooms/FrontDeskBootTest.php` | Yes, edit |
| D-14 | `DurationText` unchanged after the move | Unit | `php artisan test --compact tests/Unit/DurationTextTest.php` | Move existing file |
| D-29 | One time format everywhere | Unit + feature | `php artisan test --compact tests/Unit/ClockTextTest.php` then the full suite | Wave 0 |
| Arch | Platform classes do not import `App\Rooms\OwnerIntelligence\DurationText` | Arch | `php artisan test --compact tests/Unit/ArchitectureTest.php` | Add a rule |

### Sampling Rate
- **Per task commit:** the one narrow test file the task changed.
- **Per wave merge:** `php artisan test --compact tests/Feature/Filament tests/Feature/Rooms tests/Unit`.
- **Phase gate:** full suite green (run by Ian) before `/gsd-verify-work`.

### Wave 0 Gaps
- [ ] `tests/Feature/Filament/NeedsYouTest.php` and `NeedsYouBrowserTest.php`: band, retention, exit, empty and failed, poll focus.
- [ ] `tests/Unit/ClockTextTest.php`, `ContactLabelTest.php`, `HeldReasonWordsTest.php`, `WaitingOnYouTest.php`.
- [ ] A shared `axeInBothModes()` helper in `tests/Pest.php` beside `pageAxeReport()`.
- [ ] Spikes before planning commits to a shape: link accessible name inside a `Stack` (A9), empty-state poll, `inDarkMode()->resize()` chain (A5), contact "empty term" DOM inspection (Pitfall 14), placeholder contrast (A6).
- [ ] Update `RoomClaimedWidgetsTest.php` (uses `DraftsWaiting::class` as a stand-in) and the two boot tests.

## Security Domain

`security_enforcement` is absent in `.planning/config.json`, so this section applies.

### Applicable ASVS Categories

| ASVS Category | Applies | Standard Control |
|---------------|---------|-----------------|
| V2 Authentication | no change | Panel `Authenticate` middleware, unchanged |
| V3 Session Management | no change | Stock |
| V4 Access Control | yes | Livewire `#[Locked]` for `shown`, `draftId`, `bookingLinkService`, `visitLine`; draft looked up inside its own conversation (`draftToResolve`); the list links only to `ConversationResource` view |
| V5 Input Validation / Output Encoding | yes | Blade `{{ }}` for customer text; `e()` for every value placed in an unescaped Filament attribute (`extraAttributes`, `extraRecordLinkAttributes`) and every Notification title (existing pattern); `tel:` href only from validated E.164; `HiddenCharacters::marked` on customer text |
| V6 Cryptography | no | none |
| V8 Data Protection | yes | No real client data in tests or the repo; no phone numbers or customer text in logs or URLs; `report($e)` carries no customer text |

### Known Threat Patterns for this stack

| Pattern | STRIDE | Standard Mitigation |
|---------|--------|---------------------|
| Stored XSS through customer text or a contact name in the list or card | Tampering / Info disclosure | Blade escaping; never `{!! !!}`; no customer text in attributes without `e()` |
| Attribute injection through unescaped Filament attribute values | Tampering | Build ids from numeric keys only; wrap any string in `e()` (`HasRecordUrl.php:84-86` warning) |
| Forged or look-alike alert text in the list reason line | Spoofing | Reason lines come from fixed sentences and stored enums, never from customer text |
| Open redirect or scheme injection via `tel:` | Tampering | `^\+\d{7,15}$` check before building the href |
| Browser setting the thread size or draft id | Tampering | Locked Livewire properties |
| Invisible or direction-control characters impersonating a name | Spoofing | `HiddenCharacters::marked()` on every customer-supplied string the list prints |

## Sources

### Primary (HIGH confidence)
- This repository, read this session: `app/Enums/{AlertReason,PausedReason,MessageStatus,ActivityType}.php`; `app/Actions/{RaiseOwnerAlert,RunFrontDesk,OutboundSender,SendOwnerReply,ResolveDraft,HandBackConversation,CloseConversation,ReopenConversation,PauseConversation,OwnerAlertText,ReportFrontDeskFailure,SendLifeSafetyLine,SendFixedReply}.php`; `app/Jobs/{ProcessInbound,RespondToLifeSafety}.php`; `app/SendRule/{Verdict,DecideSendOrDraft,HeldReasons}.php`; `app/Filament/{Widgets/*,Pages/Schedule,Pages/BusinessFolder,Resources/*}`; `app/Livewire/ConversationThread.php` and `resources/views/livewire/conversation-thread.blade.php`; `resources/views/filament/pages/business-folder.blade.php`; `app/Rooms/{RoomSection,FrontDesk/*,Team/*,OwnerIntelligence/*,ScheduleAndBooking/BookingSettings}.php`; `app/Icm/{BusinessClock,HiddenCharacters,ActiveConfig}.php`; `app/Support/PhoneNumber.php`; `tests/Pest.php`, `tests/Rooms/RoomSectionAxe.php`, the boot and keyboard tests named above.
- Filament 5.10.1 source: `vendor/filament/tables/src/Table/Concerns/{HasRecords,HasEmptyState,HasRecordUrl,CanPollRecords,CanBeStackedOnMobile}.php`, `vendor/filament/tables/src/Concerns/HasRecords.php`, `vendor/filament/tables/resources/views/index.blade.php`, `vendor/filament/support/resources/views/components/callout.blade.php`, `vendor/filament/infolists/resources/views/components/entry-wrapper.blade.php`, `vendor/filament/support/src/Concerns/HasDefaultDataFormattingSettings.php`, `public/css/filament/filament/app.css` (compiled classes).
- Livewire 4.4.7 `dist/livewire.js` (hooks), `src/Features/SupportEvents`, `SupportJsEvaluation`.
- pest-plugin-browser 5.1.2 `src/Api/PendingAwaitablePage.php`, `src/Playwright/Locator.php`.
- Commands run: `composer show`, `php -r` checks of `Str::squish`, `HiddenCharacters::marked`, `Str::limit`, Carbon `diffInSeconds`; `grep` counts for the time-format tests.

### Secondary (MEDIUM confidence)
- `.planning/phases/09-owner-intelligence/09-UAT.md`, `09-CONTEXT.md` D-09, `.planning/STATE.md` (plugin wait behavior).

### Tertiary (LOW confidence)
- None used. Context7 required sign-in and was not used; vendor source for the installed versions was authoritative.

## Metadata

**Confidence breakdown:**
- Standard stack: HIGH, no new package, versions read from `composer show`.
- Architecture: HIGH for the derivation and Filament behavior (read in source); MEDIUM for the three spiked items (link name, empty-state poll wiring, dark-mode chain).
- Pitfalls: HIGH where marked VERIFIED; the screen-reader and Safari items are `[ASSUMED]` and settled by the UAT walk.

**Research date:** 2026-12-21
**Valid until:** 2027-01-20 (stable stack; re-check if Filament or Livewire is upgraded)
