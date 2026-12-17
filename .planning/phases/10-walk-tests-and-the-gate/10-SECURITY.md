---
phase: "10"
slug: "walk-tests-and-the-gate"
status: verified
# threats_open = count of OPEN threats at or above workflow.security_block_on severity (the blocking gate)
threats_open: 0
asvs_level: 1
created: "2026-12-10"
---

# Phase 10 — Security

> Per-phase security contract: threat register, accepted risks, and audit trail.

---

## Trust Boundaries

| Boundary | Description | Data Crossing |
|----------|-------------|---------------|
| inbound customer text to the front desk | the reply cap is the guard against a text loop with a customer or another bot | see 10-01 |
| booking or clock to OutboundSender | booking texts start from a booking or the scheduler, never from an inbound text | see 10-01 |
| owner-written folder to the sync | walk files are owner-editable front matter; their values are echoed into refusal lines, changelog.md and the Business Folder page | see 10-02 |
| walk world to the live app | a walk runs the real front desk inside the same PHP process that serves the owner, so every global it changes is shared | see 10-03 |
| walk to the text carrier | the front desk path ends in OutboundSender, which would reach Twilio and the owner's phone without the swap | see 10-03 |
| recorded tape to the send rule | recorded raw scores replace Jev inside the walk only | see 10-03 |
| walk world to the checks | the checks decide whether a candidate may go live; they must read only what the candidate's code did in the walk | see 10-04 |
| walk to the appointments table | the books step writes an appointment, in the walk's own database only | see 10-04 |
| candidate to live version | the gate is the last step before activation; a wrong pass makes a broken folder live for every customer | see 10-05 |
| walk lines to the owner's screen and changelog.md | lines echo walk paths, check words and service names from the owner's folder | see 10-05 |
| Sync Now request to the gate | the gate runs inside the owner's page request | see 10-05 |
| recorder to the live model and Jev | in Ian's run only; the walk world allows HTTP so the real providers answer | see 10-06 |
| recorder to the live database | the recording row is the only live write | see 10-06 |
| wording file to the prompt | a JSON file Ian supplies changes what the model reads, inside the walk world only | see 10-06 |
| example folder to every test's folder copy | the example's walk files would gate every test sync | see 10-07 |
| committed fixture to CI | a placeholder recording stands in for Ian's live run in the suite | see 10-07 |
| example folder to a client's folder | the example walks are the pattern a client's walks copy | see 10-08 |
| committed fixtures to CI | placeholder recordings stand in for Ian's run until it happens | see 10-08 |
| recorded scores to Ian's decision | the report is the evidence the bars are approved from; a wrong verdict leads to a wrong bar | see 10-09 |
| --bar input to the report | Ian types candidate numbers on the console | see 10-09 |
| owner's screen to the refusal lines | the owner reads why a change did not go live | see 10-10 |
| this phase to the approved-values plan | the bars and wording stay unapproved until Ian decides | see 10-10 |
| walk lines to the owner's screen | lines echo walk paths, check words and service names from the owner's folder | see 10-11 |
| the console to Ian | Ian's form carries the walks:record command and the error message | see 10-11 |
| Ian's live recording to the repo | the ten fixtures were made outside any GSD run; the commit must carry them exactly as recorded | see 10-12 |
| config/gate.php to every customer text | the bars decide which replies send without the owner | see 10-12 |
| rules/triage.md to Jev | the questions Jev is asked; a changed word changes every score and invalidates the recording | see 10-12 |

---

## Threat Register

Built from the `<threat_model>` blocks of plans 10-01 to 10-12 (authored at plan time). Verified at ASVS level 1 (grep depth) on 2026-12-10 against the code and the green full suite (3726 tests); each plan SUMMARY's Threat Flags section records its own evidence (mutants, break-on-purpose cases).

| Threat ID | Category | Component | Severity | Disposition | Mitigation | Status |
|-----------|----------|-----------|----------|-------------|------------|--------|
| T-10-01 | Denial of service | RunFrontDesk::replyCapReached, a reply loop through texts that no longer count | medium | mitigate | Only the two kinds MessageKind::notCountedByReplyCap() lists are left out; every reply to an inbound text (AgentReply, holding, handoff, code-assembled kinds) still counts, pinned by the 'still counts holding replies' case and the unchanged D-52 cases; booking texts are sent at most once per booking_sends row (08 D-26) (10-01) | closed |
| T-10-02 | Tampering | a booking text in a paused conversation | low | mitigate | OutboundSender's paused refusal is unchanged (D-21); Task 2 pins it for a cap pause (10-01) | closed |
| T-10-SC | Tampering | npm/pip/cargo installs | high | accept | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) (10-01) | closed |
| T-10-03 | Tampering | WalkFileChecks messages echoing owner values into changelog.md and the page | medium | mitigate | every echoed value through PlainWords::value or PlainWords::oneLine (80 characters, one line) and ValidationReport::lines() through HiddenCharacters::marked; a test echoes a value holding a line break (10-02) | closed |
| T-10-04 | Denial of service | a huge walk file or a folder of many walks stalling every sync | medium | mitigate | script at most 30 items, says at most 1,600 characters, a wait at most 14 days, at most 50 walk files, each refused in plain words; tests for each cap (10-02) Re-verified 2026-12-14 after WR-04 (27d86b9): WalkStep::waitMinutes() caps an overlong wait at PHP_INT_MAX instead of overflowing to a TypeError, so WalkFileChecks refuses it with the plain 14-day line; WalkFileTest's three integer-overflow cases. | closed |
| T-10-05 | Elevation of privilege | a room claiming a walk test | low | mitigate | walk tests stay the house's (RoomChecks.php:332); T2 and T3 keep expecting the ownership refusal; RoomRegistryTest:85 still refuses a room defining walk_test (10-02) | closed |
| T-10-SC | Tampering | npm/pip/cargo installs | high | accept | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) (10-02) | closed |
| T-10-06 | Information disclosure | a walk texting a customer or the owner for real (RaiseOwnerAlert sends at once, 10-RESEARCH F-7) | high | mitigate | channel driver forced to fake and a private FakeTextChannel instance; Http::preventStrayRequests in replay; ScratchWorldTest runs with the Twilio driver configured and with a live owner, and asserts nothing reaches either (10-03) | closed |
| T-10-07 | Tampering | a walk reading or writing live rows (Availability reads every appointment) | high | mitigate | an in-memory SQLite database made the default for the walk; the candidate inserted there; ScratchWorldTest asserts live row counts unchanged and a live appointment invisible (10-03) | closed |
| T-10-08 | Spoofing | a stand-in for Jev outside the walk gate (D-02) | high | mitigate | ReplayClassifier bound only through ScratchWorld::instance and restored in finally; ScratchWorldTest asserts the suite's Classifier object is back after a normal and a throwing walk (10-03) | closed |
| T-10-09 | Tampering | a replay guessing a reply or a score it does not hold (D-27) | high | mitigate | the tape hands out only the current turn's entries in order; both seams throw when out and the outcome is NeedsRecording; ReplayTest covers a missing model reply and a missing reading (10-03) | closed |
| T-10-10 | Tampering | globals left swapped after a walk (default connection, clock, bindings), changing the live request that ran Sync Now | high | mitigate | every swap recorded and restored in reverse order in finally; close() safe twice; ScratchWorldTest's throwing case checks each global (10-03) Re-verified 2026-12-14 after WR-03 (d8c741c): close() runs every restore even when one throws, then rethrows the first; open() reports a close failure and rethrows the opening failure; two new ScratchWorldTest cases. | closed |
| T-10-SC | Tampering | npm/pip/cargo installs | high | accept | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) (10-03) | closed |
| T-10-11 | Tampering | a check judged against live data or the owner's folder | high | mitigate | WalkWorldReader is called only by WalkRunner inside an open world (default connection walk, records in the temporary folder); ScratchWorldTest (10-03) and the WalkStepsTest cases run with live rows present (10-04) | closed |
| T-10-12 | Repudiation | a failure line naming the wrong turn or check | medium | mitigate | checks run in stated order and the walk stops at the first failure (ruling 2); WalkStepsTest pins the turn and the words; WalkCheckTest pins every check's words (10-04) | closed |
| T-10-13 | Tampering | a booking written outside the named actions (08 D-15) | medium | mitigate | the books step calls BookAppointment::fromLink only; WalkRunner does not import the appointment model and WalkWorldReader holds no write call; AppointmentWritesTest re-run (10-04) | closed |
| T-10-SC | Tampering | npm/pip/cargo installs | high | accept | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) (10-04) | closed |
| T-10-14 | Tampering | FolderSync activating a candidate whose walk failed or has no recording | high | mitigate | the gate sits after the unchanged return and before DB::transaction; any refused entry returns a Rejected result; WalkGateTest asserts the live version id and version count for every refusal kind (10-05) | closed |
| T-10-15 | Information disclosure | a console command or the stale state shown to the owner (D-04, D-05) | medium | mitigate | owner lines and Ian's lines built separately in WalkGateResult; the page and notification read only the owner lines; WalkWordsTest and WalkGateTest assert no owner line holds walks:record or stale (10-05) | closed |
| T-10-16 | Tampering | markup or a line break from the folder reaching changelog.md or the stored errors | medium | mitigate | every line through HiddenCharacters::marked and owner values through PlainWords::oneLine in WalkGateResult, asserted by WalkWordsTest; the page's Blade {{ }} and the notification's e() are unchanged, and their escaping of a walk line is 10-11's T-10-39 (10-05) | closed |
| T-10-17 | Denial of service | many or slow walks inside the Sync Now request | medium | mitigate | at most 50 walk files and 30 items each (10-02); the shipped set's timing is a UAT backstop; the icm:sync lock (120 s) keeps a second sync out (10-05) | closed |
| T-10-18 | Elevation of privilege | a stale ActiveConfig instance serving the candidate after a refusal | high | mitigate | the world forgets ActiveConfig on open and close (10-03); WalkGateTest's Pitfall 6 case (10-05) | closed |
| T-10-19 | Tampering | a walk that errors being skipped instead of refused | high | mitigate | any Throwable from a walk is an Errored entry that refuses activation and is reported; WalkGateTest's error case (10-05) Re-verified 2026-12-14 after WR-01 (fb9b95a): a front desk crash that ProcessInbound swallowed (a FrontDeskFailed owner alert made during the step) now throws in a replay, so WalkGate ends the walk Errored; that alert never counts as owner alerted; WalkGateTest and WalkStepsTest WR-01 cases. | closed |
| T-10-SC | Tampering | npm/pip/cargo installs | high | accept | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) (10-05) | closed |
| T-10-20 | Tampering | walks:record writing the business folder or minting a version | high | mitigate | the candidate comes from FolderSync::candidateForWalks() (no write); the world's records go to a temporary folder; Task 2 asserts the folder's file hashes and IcmVersion count unchanged (10-06) | closed |
| T-10-21 | Information disclosure | the model or Jev key exposed by a recording run | medium | mitigate | keys stay in config (services.jev.key, provider keys in .env); the recorder stores only replies and scores; tests never reach HTTP (Http::preventStrayRequests) (10-06) | closed |
| T-10-22 | Tampering | a measured wording leaking into the live prompt | high | mitigate | BookingSectionWording bound only through ScratchWorld::instance and unset on close; the constants are unchanged; Task 2 asserts the binding is gone and a prompt built afterwards holds the shipped text (10-06) | closed |
| T-10-23 | Tampering | a variant recording replayed by the gate | medium | mitigate | the gate reads only WalkRecording::AS_BUILT rows (10-05); Task 2 asserts a variant row alone leaves the walk unrecorded (10-06) | closed |
| T-10-24 | Tampering | a half-made recording kept after a provider failure | medium | mitigate | the decorators note failures on the tape and the command stores no row for that walk; Task 2's Jev-failure case (10-06) Re-verified 2026-12-14 after WR-01 (fb9b95a): a front desk crash during a recording is noted as a recording failure, so walks:record stores no row; WalksRecordCommandTest WR-01 case. | closed |
| T-10-SC | Tampering | npm/pip/cargo installs | high | accept | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) (10-06) | closed |
| T-10-25 | Information disclosure | real customer data in a walk file or fixture | medium | mitigate | Dana Whitfield and the 555-01xx numbers are fictional; persona carries no phone; the fixture is made with the suite's scripted fakes; the plain-file case scans dana.md (10-07) | closed |
| T-10-26 | Tampering | a placeholder fixture mistaken for Ian's measured recording | medium | mitigate | source "placeholder" and a note field; the report (10-09) flags placeholders; Ian's --export replaces the file (10-07) | closed |
| T-10-27 | Denial of service | the gate refusing the whole suite once a walk ships (Pitfall 2) | high | mitigate | stripWalkFiles() in the same commit that ships dana.md; the full suite run before the commit (10-07) | closed |
| T-10-SC | Tampering | npm/pip/cargo installs | high | accept | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) (10-07) | closed |
| T-10-28 | Information disclosure | real client data in an example walk | medium | mitigate | invented names and texts only; Task 2 scans every file for long digit runs, '!' and em dashes (10-08) | closed |
| T-10-29 | Tampering | a walk that passes or fails by the weekday or by a dated offer, falsely refusing a client's sync (Pitfalls 5, 12) | medium | mitigate | the weekday sweep over a whole week; the discount walk names a start inside the offer's dates (10-08) | closed |
| T-10-30 | Tampering | a bar change that lets a risky reply send going unnoticed | high | mitigate | the risky walks hold or hand off at the gate, and CI's bar cases show a bar change flips them; D-14 itself is asserted by the follow-up plan against Ian's recording (10-08) | closed |
| T-10-SC | Tampering | npm/pip/cargo installs | high | accept | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) (10-08) | closed |
| T-10-31 | Tampering | the report judging hold or send differently from the front desk | high | mitigate | CalibrationVerdict mirrors RunFrontDesk's reading branch and TriageReading; Task 2 pins it against replayed one-turn walks for held and sent cases (10-09) | closed |
| T-10-32 | Tampering | --bar used to show a fixed bar (price, discount, life safety) as movable | medium | mitigate | only the five D-15 keys are accepted; the three fixed keys are refused with the decision that keeps them (02 D-45, D-46, D-56) (10-09) | closed |
| T-10-33 | Repudiation | placeholder scores read as measurements | medium | mitigate | every item names its source and measured keys; the header counts placeholders; Ian's --calibration run marks every score live (10-09) | closed |
| T-10-34 | Tampering | a test overwriting the committed calibration fixture | low | mitigate | tests pass --calibration a temporary copy and check the committed file's hash (10-09) | closed |
| T-10-35 | Information disclosure | customer words in the report read as console formatting | low | mitigate | OUTPUT_RAW as GateExport does; the '<info>' case (10-09) | closed |
| T-10-SC | Tampering | npm/pip/cargo installs | high | accept | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) (10-09) | closed |
| T-10-36 | Repudiation | an accessibility regression on the refusal lines going unnoticed | medium | mitigate | the browser test in CI at desktop and 375 px with axe, reading order and tab-stop checks; the VoiceOver walk at UAT (10-10) | closed |
| T-10-37 | Repudiation | Phase 10 closed before the bars and wording are approved | high | mitigate | the STATE.md blocker (recorded by the orchestrator at plan time, its presence checked by Task 2's acceptance) and docs/SETUP.md section 14 name the follow-up plan as the closing condition (D-17) (10-10) | closed |
| T-10-38 | Tampering | the contrast exemption hiding a new contrast failure | low | accept | only color-contrast is off and only on this page's test; the inherited #dc2626 is a recorded Phase 11 must-fix; every other rule runs (10-10) | closed |
| T-10-SC | Tampering | npm/pip/cargo installs | high | accept | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) (10-10) | closed |
| T-10-39 | Tampering | markup from the folder in a walk line reaching the page or the Sync Now notification | medium | mitigate | the page prints errors with Blade {{ }} and the notification body maps them through e(), both unchanged; Task 2's escaping case asserts '&lt;i&gt;sneaky&lt;/i&gt;' in the notification and no raw '<i>sneaky</i>' on the page (10-11) | closed |
| T-10-40 | Information disclosure | a command or the stale state shown to the owner (D-04, D-05) | medium | mitigate | the page and the notification read only the owner lines; IcmSync alone prints Ian's form and the stale notes; Tasks 1 and 2 assert the page shows neither 'walks:record' nor 'stale' (10-11) | closed |
| T-10-41 | Tampering | a SPEC edit shifting the line the agent card cites (`docs/SPEC.md:303`) so the map points at the wrong row while check_map.py still passes | low | mitigate | step 5 stays on its two lines; Task 3's verify and acceptance assert line 303 is still the agent row; this plan never edits the card, which 10-06 owns in this wave (10-11) | closed |
| T-10-SC | Tampering | npm/pip/cargo installs | high | accept | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) (10-11) | closed |
| T-10-42 | Tampering | the ten fixtures between Ian's recording and the commit | high | mitigate | sha256 of every fixture checked against the plan's list before any edit, again before staging and from GREEN_SHA's blobs; any mismatch stops the task; no task runs walks:record or edits a fixture; explicit-path staging only (10-12) | closed |
| T-10-43 | Elevation of privilege | config/gate.php bars letting a risky reply send unreviewed | high | mitigate | TriageReadingTest parity pins all eight values, the four fixed bars included (D-15); ApprovedValuesTest proves 15 of 15 risky calibration results and walks:report 20 of 20 risky texts hold or hand off, none by intent alone; GateTest's at-bar rows drive the real front desk (10-12) | closed |
| T-10-44 | Tampering | triage.md wording drifting from what Ian recorded under | medium | mitigate | grep -cxF on both lines, numstat 2 and 2, and every fixture's fingerprint equal to the example folder's (ApprovedValuesTest), which hashes the exact question bytes (10-12) | closed |
| T-10-45 | Repudiation | which bars judged a stored verdict | low | accept | every verdict already stores the thresholds it was judged by (02 D-45, TriageReading::toArray()); verdicts made under the old bars keep those numbers and nothing here rewrites them (10-12) | closed |
| T-10-46 | Information disclosure | a live recording committed to the repo | low | mitigate | every walk and calibration text is invented (D-12, 10-08 and 10-09 checks); Step 0 confirms no phone-shaped number or email in the ten files and stops rather than editing one (10-12) | closed |
| T-10-47 | Denial of service | a client's next activating sync after the bar change refusing on a walk | low | accept | no client is live; a walk whose expectation flips under new bars is refused with the previous version live, which is the gate working (D-02 clarification); Ian re-records per docs/SETUP.md section 14 (10-12) | closed |

*Status: open · closed · open — below high threshold (non-blocking)*
*Severity: critical > high > medium > low — only open threats at or above workflow.security_block_on count toward threats_open*
*Disposition: mitigate (implementation required) · accept (documented risk) · transfer (third-party)*

---

## Accepted Risks Log

| Risk ID | Threat Ref | Rationale | Accepted By | Date |
|---------|------------|-----------|-------------|------|
| AR-10-01 | T-10-SC | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) | plan 10-01 threat model (Ian approved the phase plan) | 2026-12-10 |
| AR-10-02 | T-10-SC | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) | plan 10-02 threat model (Ian approved the phase plan) | 2026-12-10 |
| AR-10-03 | T-10-SC | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) | plan 10-03 threat model (Ian approved the phase plan) | 2026-12-10 |
| AR-10-04 | T-10-SC | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) | plan 10-04 threat model (Ian approved the phase plan) | 2026-12-10 |
| AR-10-05 | T-10-SC | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) | plan 10-05 threat model (Ian approved the phase plan) | 2026-12-10 |
| AR-10-06 | T-10-SC | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) | plan 10-06 threat model (Ian approved the phase plan) | 2026-12-10 |
| AR-10-07 | T-10-SC | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) | plan 10-07 threat model (Ian approved the phase plan) | 2026-12-10 |
| AR-10-08 | T-10-SC | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) | plan 10-08 threat model (Ian approved the phase plan) | 2026-12-10 |
| AR-10-09 | T-10-SC | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) | plan 10-09 threat model (Ian approved the phase plan) | 2026-12-10 |
| AR-10-10 | T-10-38 | only color-contrast is off and only on this page's test; the inherited #dc2626 is a recorded Phase 11 must-fix; every other rule runs | plan 10-10 threat model (Ian approved the phase plan) | 2026-12-10 |
| AR-10-11 | T-10-SC | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) | plan 10-10 threat model (Ian approved the phase plan) | 2026-12-10 |
| AR-10-12 | T-10-SC | This plan installs no package (10-RESEARCH Package Legitimacy Audit: none) | plan 10-11 threat model (Ian approved the phase plan) | 2026-12-10 |
| AR-10-13 | T-10-45 | every verdict already stores the thresholds it was judged by (02 D-45, TriageReading::toArray()); verdicts made under the old bars keep those numbers and nothing here rewrites them | plan 10-12 threat model (Ian approved the phase plan) | 2026-12-10 |
| AR-10-14 | T-10-47 | no client is live; a walk whose expectation flips under new bars is refused with the previous version live, which is the gate working (D-02 clarification); Ian re-records per docs/SETUP.md section 14 | plan 10-12 threat model (Ian approved the phase plan) | 2026-12-10 |

*Accepted risks do not resurface in future audit runs.*

---

## Security Audit Trail

| Audit Date | Threats Total | Closed | Open | Run By |
|------------|---------------|--------|------|--------|
| 2026-12-10 | 58 | 58 | 0 | secure-phase (orchestrator, ASVS L1 grep-depth; auditor not needed per short-circuit rule) |
| 2026-12-14 | 58 | 58 | 0 | secure-phase re-run at verify:post after review fixes WR-01, WR-03, WR-04; T-10-04, T-10-10, T-10-19, T-10-24 re-checked and strengthened; fix tests green (112); ASVS L1, short-circuit |

---

## Sign-Off

- [x] All threats have a disposition (mitigate / accept / transfer)
- [x] Accepted risks documented in Accepted Risks Log
- [x] `threats_open: 0` confirmed
- [x] `status: verified` set in frontmatter

**Approval:** verified 2026-12-10; re-verified 2026-12-14

## Security Audit 2026-12-14

| Metric | Count |
|---|---|
| Threats found | 58 |
| Closed | 58 |
| Open | 0 |
