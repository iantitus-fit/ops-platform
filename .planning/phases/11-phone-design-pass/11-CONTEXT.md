# Phase 11: Phone Design Pass - Context

**Gathered:** 2026-12-20
**Status:** UI-SPEC approved (2026-12-21); research done; Ian's rulings on research recorded 2026-12-22 (D-04, D-06, D-10, D-18 amended; D-41, D-42). Ready for planning

<domain>
## Phase Boundary

An owner on a phone knows what to tap first. Phase 11 is the **lean** pass (D-01): it keeps only what survives a later redesign.

1. **The Needs you list (DSGN-01).** The dashboard opens with one urgency-ordered list of the customers waiting on a person. Each item shows who, what they asked, the true reason it waits and how long they have waited, and has one tap.
2. **The Needs you card and the thread (DSGN-02).** The draft box shows the whole text. "Customer wrote" and "wrote again" read apart. Take over is no longer the loudest button. A person's send shows that person's name.
3. **The Business Folder page (DSGN-03).** The Offers warning has an icon and names the file to fix. The Front desk card says its sentence once. Developer detail is folded away.
4. **True hold reasons (DSGN-04).** Words only.
5. **Phone fit everywhere (DSGN-05).** Every owner screen works at 375 and 390 with no sideways scroll; Schedule also at 1280. The booking page is re-checked under its own UI-SPEC.
6. **Accessibility (A11Y-03).** The automated check runs in light and dark on every owner screen, including the front desk and team rooms' sections (A11Y-01's deferred part). The `#dc2626` contrast must-fix and the contact-screen VoiceOver findings are fixed. A keyboard-only and VoiceOver walk happens at UAT. PROJECT.md Frontend open item 5 is settled (D-03).

Requirements: DSGN-01, DSGN-02, DSGN-03, DSGN-04, DSGN-05, A11Y-03.

Not in this phase: a design system, a Filament theme file, any new color, type or spacing scale, the platform's design pack (D-01, D-40), what "/" shows (DEPL-03, Phase 12), new alert states or columns (D-05), a business-wide count on the empty list (D-16), opening folder files from the browser (D-36), a platform-admin role (D-33).

</domain>

<decisions>
## Implementation Decisions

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

  **Exit rule (Ian, 2026-12-20, amended):** under both rules, an item leaves the list when a person does one of three things in the conversation: sends a message, hands it back (`HandBackConversation`) or closes it (`CloseConversation`). The earlier wording ("until a person sends a message") is replaced, because a customer who opted out cannot be texted and would otherwise stay in the list forever. There is no new column (D-05 stands).

  **Reopen (Ian, 2026-12-22, amended):** "`ReopenConversation` puts nothing back by itself" is replaced: a reopened conversation returns to the list if a rule still matches (its qualifying alert has no person's act after it). A closed conversation is off the list because the list shows open conversations only (D-42); the close is not remembered as a person's act, so no list logic reads the words of a timeline note. Reason: the list fails safe toward showing a waiting customer, and its logic must not depend on a note's words. Affects: customer communication, operations, safety and compliance, team.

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

  **Reason table ruling (Ian, 2026-12-22):** the table in `11-RESEARCH.md` (§ D-06) stands with one change. `AppointmentBooked` is out of the list: it is informational, raised after the customer booked. A standalone `ChangeRequest` (the scheduling reply went out and nothing is held) joins band 5 as a rule 2 reason, because only a person can move a booked visit; so every `ChangeRequest` raised with a conversation is on the list, and it leaves under the exit rule. Research's two additions to rule 2 stand: `LifeSafety` raised for a web form (nothing is sent and the conversation is not paused; band 1) and `SafetyCheckMissing` (band 3). `SafetyCheckDown` stays out (no conversation). Rule 2's qualifying reasons are therefore `front_desk_failed`, `opted_out_message`, `safety_check_missing`, `change_request`, and `life_safety` when the conversation is not paused. Affects: customer communication, operations, safety and compliance, team.
- **D-07:** One tap per item: the whole item opens that conversation's Needs you card, as today's row link does. Nothing sends from the list. Affects: customer communication, operations.
- **D-08:** Below the list, on the same page, in their current order: New leads, Today's conversations, then the room sections, each fitted to a phone with no sideways scroll. Nothing moves to a new page. Affects: operations, all rooms.
- **D-09:** Each item shows two lines of words. First, the customer's last text. Second, the true hold reason in plain words from DSGN-04 (for example "Held: waiting on the customer's answers for AC repair"). The customer's text is escaped as customer-supplied text, marks hidden characters the way the card does today, and is shortened without new Tailwind classes: either cut in PHP at a fixed length with an ellipsis, or with a class Filament already ships (research says which). The item's screen-reader name stays short (who, reason, how long waiting) and does not read the whole customer text first. Affects: customer communication, operations, safety and compliance, team.
- **D-10:** Who: the contact's name. With no name, a US number (+1) shows formatted as "(555) 201-4477"; any other number shows as stored; a contact with no name and no phone shows their email. Research and the VoiceOver walk settle how the number is marked up for VoiceOver, and the spoken name must match the visible text (WCAG 2.5.3, label in name). The same fix covers the contact screen's Phone value (09-UAT test 1; the raw-phone finding from 07-UAT). One formatter serves the list, the card, the thread (D-22) and the contact screen. Affects: customer communication, operations, safety and compliance, team, sales.

  **Non-US numbers (Ian, 2026-12-22, amended):** "any other number shows as stored" is replaced: a number that is not `+1` shows in grouped international form (`PhoneNumberFormat::INTERNATIONAL`, for example "+44 20 7946 0958"), through the existing `app/Support/PhoneNumber.php` and the installed libphonenumber. The visible text and the spoken name are the same string. This amends UI-SPEC P-43 and P-16 (recorded there). Affects: customer communication, operations, safety and compliance, team, sales.
- **D-11:** Bands 1 to 5 carry a Filament badge: Safety (danger), Complaint (danger), No reply sent (warning), Wants a person, Change request. Band 6 has none. The badge text is part of the item's accessible name, so meaning never rests on color alone. The UI-SPEC settles the exact words and the colors of bands 4 and 5. Affects: customer communication, safety and compliance.
- **D-12:** The list polls. Its interval is the thread's, 5 s (D-25). A refresh never moves keyboard focus or the VoiceOver cursor: if the focused item is still in the list, focus stays on it; if it left the list, focus goes to the list's heading. New items are not announced aloud on each poll, since the owner's text alert covers the urgent ones. The list's browser test includes a poll while an item has focus. Affects: customer communication, operations, safety and compliance, team.
- **D-13:** No cap. Every waiting item shows. Affects: operations, safety and compliance.
- **D-14:** The wait reads "Waiting" plus the platform's existing `DurationText` wording, in full words, never abbreviated: "Waiting 42 minutes", "Waiting 1 hour 31 minutes", "Waiting 2 days 4 hours", "Waiting under a minute". It is measured from the customer's last text. `DurationText` lives in `App\Rooms\OwnerIntelligence`, an optional room, so research checks whether the platform may call it there or whether it moves to a shared place with the same behavior and tests. Either way there stays one formatter. Affects: customer communication, operations, owner intelligence, safety and compliance.
- **D-15:** Empty and failure states. "No one is waiting on you." shows only when the list's query succeeded and found nothing. If the list fails to load, it shows a plain error line instead ("Couldn't load who is waiting. Reload the page."), never the empty line, and the rest of the dashboard stays up, the way a failing room section shows one line (05 D-32). Affects: customer communication, operations, safety and compliance.
- **D-16:** No new count on the empty line (for example "The front desk answered 14 texts today") in Phase 11. Affects: owner intelligence.

### The Needs you card and the thread (DSGN-02)
- **D-17:** This applies to the conversation page's header only. Take over and Hand back turn gray, like Discard, and keep their place. When a draft is showing, its Send is the page's one primary button. When no draft is showing, the reply box's Send is primary. Taking over keeps its confirmation behavior unchanged; only its color and size change. Affects: customer communication, operations, safety and compliance, team.
- **D-18:** Who-sent label on every message in the thread. Automatic sends say "Front desk". A typed reply or an approved draft shows the name of the user in `messages.resolved_by`, for every viewer, the viewer included (no "You"). If `resolved_by` is empty on a message a person sent (the user was deleted, or the message predates the column), the label reads "A team member", never "Front desk". Customer messages show the customer's name, or the D-10 fallback (formatted phone, then email). Affects: customer communication, team, operations, safety and compliance.

  **Typed replies (Ian, 2026-12-22):** today a typed owner reply never writes `resolved_by`; only approved drafts do (11-RESEARCH.md Pitfall 6). `SendOwnerReply::handle` writes `resolved_by` = the sending user on the sent message, tests first; what is sent and when does not change. Condition: before the change, the plan greps every reader of `messages.resolved_by` (`gate:export`, records cards, owner intelligence, `DraftsWaiting`, the walk world reader, tests) and confirms none treats a non-null `resolved_by` as "this message was a draft"; any that does keys on `resolution` or status instead, in the same plan. Replies typed before the change read "A team member". A person's send, everywhere it is read (the thread label, the list's exit rule, tests), is `author = owner` or `resolved_by` not null. Affects: team, customer communication, safety and compliance.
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

### Rulings on research (Ian, 2026-12-22)
- **D-41:** `RoomSection::FAILED_LINE` and `emptyLine()` wording is final as written (11-RESEARCH.md Q8); the "placeholder until the wording pass in Phase 11" comments are dropped. A path inside an empty line wraps at 375 the way P-31's paths do. Affects: all ten areas (every room's dashboard section).
- **D-42:** research's defaults stand (11-RESEARCH.md Open Questions). Q4: the list shows open conversations only, so a held draft on a closed conversation stays off it (D-04(a)'s "every held draft" means every actionable one). Q6: a "No reply sent" item stays until a person acts, even if the customer's next text gets an automatic reply. Q7: a held draft whose hold code is `classifier_unsure:asks_for_person` or `label:asks_for_person` raises `DraftWaiting`, so it stays band 6. Q9: tests that assert the thread's `Customer` / `Front desk` / `You` labels change first (D-18). Affects: customer communication, operations, safety and compliance, team.

### Claude's Discretion
- How the list is built (one widget replacing `DraftsWaiting` and `PausedConversationsWaiting`, or another shape), as long as D-04 to D-16 hold and the room standard's widget ownership (07-06: one owner room per widget) still holds.
- Exact Filament components and sizes, within D-02.
- How the polling focus rules (D-12, D-19, D-23) are met in Livewire, within the stated tests.

### Folded Todos
- **Phone design pass for the dashboard, the Needs you card and the Business Folder page** (`.planning/todos/pending/2026-10-17-phone-design-pass.md`, `resolves_phase: 11`). This is the phase's main input: the dashboard, card and Business Folder items, the hold reasons, the Phase 8 UAT check 7 items (Schedule width, raw badges), the Phase 10 UI-REVIEW items (Ruling 6, inline styles) and the Phase 10 UAT long-paths finding. All are decided above. Its looks-only items wait for the full visual pass (D-01).

</decisions>

<canonical_refs>
## Canonical References

**Downstream agents MUST read these before planning or implementing.**

### Phase scope and inputs
- `.planning/ROADMAP.md` § Phase 11: goal, success criteria 1 to 6, planning notes
- `.planning/REQUIREMENTS.md`: DSGN-01 to DSGN-05, A11Y-01 (deferred part), A11Y-03
- `.planning/todos/pending/2026-10-17-phone-design-pass.md`: the folded todo, every item
- `docs/phase-2.2-owner-input.md` sections 5 (who sent it) and 6 (the phone screens)
- `.planning/PROJECT.md` § Frontend: Decided, and Open items 1 to 8 (1, 4, 5, 6, 7 settled here; 8 is DEPL-03)

### Prior decisions this phase builds on or amends
- `.planning/phases/08-schedule-and-booking/08-UI-SPEC.md`: the booking page's UI-SPEC, which stands (re-check only)
- `.planning/phases/08-schedule-and-booking/08-CONTEXT.md` D-46: amended by D-30
- `.planning/phases/08-schedule-and-booking/08-UAT.md` G-08-2 and check 7: the time format and the Schedule width
- `.planning/phases/09-owner-intelligence/09-UAT.md` test 1: Phone value and "empty term" findings
- `.planning/phases/10-walk-tests-and-the-gate/10-UI-SPEC.md` (Out of scope: the `#dc2626` must-fix) and `10-UI-REVIEW.md` (Ruling 6, amended by D-35)
- `.planning/phases/10-walk-tests-and-the-gate/10-UAT.md`: the long paths on the Business Folder page
- `.planning/phases/07-the-spine-and-leads/07-CONTEXT.md` and 07-09 (STATE.md): the Close/Reopen toggle, which stays
- `docs/BLUEPRINT.md`: the Ideas inbox and Safety items this phase settles (lines on `tel:` links, formatted phones, the visual pass, raw badges)
- `CLAUDE.md` § Rules: WCAG 2.2 AA, the visual direction rule, the chokepoint rule, the Affects and BLUEPRINT rule

</canonical_refs>

<code_context>
## Existing Code Insights

### Reusable Assets
- `app/Filament/Widgets/DraftsWaiting.php` and `PausedConversationsWaiting.php`: today's two waiting tables, which the Needs you list replaces or merges (D-04). They show the current queries, sorting and row links.
- `app/Enums/AlertReason.php`: 13 kinds, each with `plainWords()`. There is no urgency order yet; the D-06 bands are new derived logic, not stored.
- `app/Rooms/OwnerIntelligence/DurationText.php`: the wait wording (D-14).
- `resources/views/livewire/conversation-thread.blade.php`: the card and the thread. It has `wire:poll.5s`, the 60vh scroll box, the author labels (`Customer` / `Front desk` / `You`), two `#dc2626` lines and the raw `$message->status->value` badge.
- `app/Filament/Resources/Conversations/Pages/ViewConversation.php`: the header actions Take over, Hand back, Close and Reopen (D-17).
- `app/SendRule/Verdict.php::plainReasonFor()` and `RunFrontDesk::noPriceReason()` (around line 1444): the hold-reason words (D-27, D-28).
- `BusinessClock`: today prints "9 am" in lowercase (D-29).
- `resources/views/filament/pages/business-folder.blade.php`: three `#dc2626` uses, the Offers warning, the Front desk card and the developer detail (D-32 to D-36).

### Established Patterns
- The panel has no theme (`AdminPanelProvider`, `Color::Amber` primary). New Tailwind classes in custom views do not compile, which is why D-02 uses Filament Blade components only.
- Room sections render through `RoomSection` and `resources/views/filament/rooms/*.blade.php`. The leads section caps at 20 with its own view (07-07). Each room's boot test runs axe (04 D-27).
- A widget a keyboard must reach sets `$isLazy = false`. Owner text in `extraAttributes()` goes through `e()` (07-09).
- In pest-plugin-browser 5.1, `waitForFunction()` and `waitForURL()` never wait, so browser tests use Playwright locator waits (STATE.md, Phase 07).

### Integration Points
- The dashboard's widgets are discovered in `app/Filament/Widgets` and added by rooms through `RoomRegistry::addWidgetsTo()`. The front desk and team rooms claim existing widgets as pointers (07-06), so a replaced widget must keep its owner room.
- `messages.resolved_by` records who approved or sent (D-18). `messages.gate` holds the stored plain reason (D-28).

</code_context>

<specifics>
## Specific Ideas

- Example reason line: "Held: waiting on the customer's answers for AC repair".
- Example who: "(555) 201-4477". Example call link: "Call (555) 201-4477".
- Example waits: "Waiting 42 minutes", "Waiting 1 hour 31 minutes", "Waiting 2 days 4 hours", "Waiting under a minute".
- Empty line: "No one is waiting on you." Error line: "Couldn't load who is waiting. Reload the page."
- Badge words: Safety, Complaint, No reply sent, Wants a person, Change request.
- Example Offers warning: "Fix business/offers/spring-tuneup.md: it has no end date."

</specifics>

<deferred>
## Deferred Ideas

- **The full visual pass** (a design system for owner screens and customer pages, a Filament theme, a color, type and spacing scale) comes after the Phase 12 tour deploy, as a roadmap note. The phase is added when Ian calls it (D-01). The todo's looks-only items wait for it.
- **The platform's design pack** may be built in the Design project outside this repo, and joins the full visual pass (D-40).
- A business-wide "front desk answered N texts today" count on the empty list (D-16).
- A link that opens a folder file from the Business Folder page (D-36).
- A platform-admin role that sees developer detail (D-33).
- Replacing the inline `style=` attributes that do not fail a gate (D-02).

</deferred>

---

*Phase: 11-phone-design-pass*
*Context gathered: 2026-12-20*
