# Phase 11: Phone Design Pass - Pattern Map

**Mapped:** 2026-12-22
**Files analyzed:** 29 (new or modified, grouped where one pattern serves several)
**Analogs found:** 26 / 29 (3 partial or none, see "No Analog Found")

All analog paths were read this session and sit under tracked directories (`git ls-files` confirmed `app/Support`, `app/Filament/Widgets`, `resources/views/filament`, `tests/Pest.php`, `tests/Rooms/RoomSectionAxe.php`, `tests/Unit/OwnerIntelligence`). No `vendor/` or runtime mirror paths are named as analogs.

Project rules applied (`.ai/rules/index.md`): `app/**` rule = money is integer cents, business config only through `App\Icm\ActiveConfig`. `tests/**` rule = money is integer cents. Laravel Boost: Pest tests, `php artisan make:` to create files, constructor promotion, explicit return types, curly braces always, PHPDoc over inline comments, run `vendor/bin/pint --dirty --format agent` after PHP edits. Tests first (`workflow.tdd_mode`). CONTEXT wins where RESEARCH differs (D-04 reopen, D-06 ruling, D-10 non-US grouped international, D-18 typed replies write `resolved_by`, D-41, D-42).

## File Classification

| New/Modified File | Role | Data Flow | Closest Analog | Match Quality |
|-------------------|------|-----------|----------------|---------------|
| `app/Filament/Widgets/NeedsYou.php` (new, replaces `DraftsWaiting` + `PausedConversationsWaiting`, both deleted) | widget (TableWidget) | request-response, polled | `app/Filament/Widgets/DraftsWaiting.php` + `PausedConversationsWaiting.php` | exact (role), data source differs |
| `resources/views/filament/widgets/needs-you.blade.php`, `needs-you-empty.blade.php` (new) | view | request-response, polled | `resources/views/filament/rooms/section.blade.php` | role-match |
| `app/Support/WaitingOnYou.php` (new) | service (query class) | transform / read-only CRUD | `app/Filament/Widgets/PausedConversationsWaiting.php` (the subquery) | partial |
| `app/Support/ContactLabel.php` (new) | utility | transform | `app/Support/PhoneNumber.php` | exact |
| `app/Support/ClockText.php` (new) | utility | transform | `BookingSettings::timeText()` + `BusinessClock::timeWords()` | exact |
| `app/Support/DurationText.php` (moved from `app/Rooms/OwnerIntelligence/`) | utility | transform | itself (move unchanged) | exact |
| `app/Support/CustomerText.php` (new) | utility | transform | `app/Icm/HiddenCharacters.php` | role-match |
| `app/SendRule/HeldReasonWords.php` (new) | service | transform | `app/SendRule/Verdict.php` (`plainReasonFor`) | role-match |
| `app/Enums/{ActivityType,MessageStatus,MessageChannel,ContactStatus,ConversationStatus}.php` (modify, add `HasLabel`) | model (enum) | transform | `app/Enums/AlertReason.php::plainWords()` | exact |
| `app/Livewire/ConversationThread.php` (modify: paging, sender label, inline failure) | component | request-response, polled | itself | exact |
| `resources/views/livewire/conversation-thread.blade.php` (modify) | view | request-response, polled | itself + `resources/views/filament/pages/business-folder.blade.php` | exact |
| `app/Filament/Resources/Conversations/Pages/ViewConversation.php` (modify header actions) | controller (page) | request-response | itself | exact |
| `app/Actions/SendOwnerReply.php` (modify: write `resolved_by`) | service (chokepoint caller) | request-response | its own `sendDraft()` (`'resolved_by' => $by->id`) | exact |
| `app/Actions/CloseConversation.php`, `ReopenConversation.php` (modify only if a shared constant is wanted; CONTEXT D-04 says no note keying, so likely no change) | service | CRUD | themselves | exact |
| `resources/views/filament/pages/business-folder.blade.php` (modify) | view | request-response | itself | exact |
| `resources/views/livewire/dev-chat.blade.php` (modify, 2 `#dc2626`) | view | request-response | `resources/views/livewire/conversation-thread.blade.php` | exact |
| `app/Filament/Widgets/NewLeads.php`, `TodaysConversations.php` (modify: `ContactLabel`, stacked) | widget | request-response | themselves | exact |
| `app/Providers/AppServiceProvider.php` (modify: `Table::configureUsing`) | config | boot | itself | exact |
| `app/Rooms/Team/TeamServiceProvider.php`, `app/Rooms/FrontDesk/FrontDeskServiceProvider.php` (modify claims) | provider | config | themselves | exact |
| `app/Rooms/RoomSection.php` (modify: drop placeholder comments, D-41) | component | request-response | itself | exact |
| `app/Rooms/ScheduleAndBooking/BookingSettings.php`, `app/Icm/BusinessClock.php` (modify: delegate to `ClockText`) | utility | transform | themselves | exact |
| `app/Filament/Resources/Contacts/Schemas/ContactInfolist.php` (+ other "(no name)" sites, P-08) | view schema | request-response | itself | exact |
| `app/Filament/Pages/Schedule.php` (What column at 1280) | page | request-response | itself | exact |
| `app/Actions/RunFrontDesk.php::noPriceReason()`, `app/SendRule/Verdict.php::plainReasonFor()` (words only) | service | transform | themselves | exact |
| `tests/Feature/Filament/NeedsYouTest.php` (new) | test | request-response | `tests/Feature/Filament/DashboardWidgetsTest.php` | exact |
| `tests/Feature/Filament/NeedsYouBrowserTest.php`, `PhoneFitBrowserTest.php` (new) | test (browser) | event-driven | `tests/Feature/Filament/ScheduleKeyboardTest.php` | exact |
| `tests/Unit/{ClockTextTest,ContactLabelTest,HeldReasonWordsTest,WaitingOnYouTest}.php`, moved `DurationTextTest.php` (new) | test | transform | `tests/Unit/OwnerIntelligence/DurationTextTest.php` | exact |
| `tests/Pest.php` (add `axeInBothModes()`), `tests/Feature/Rooms/{TeamBootTest,FrontDeskBootTest}.php`, `tests/Unit/Rooms/RoomClaimedWidgetsTest.php`, `tests/Unit/ArchitectureTest.php` (modify) | test | event-driven | `pageAxeReport()` in `tests/Pest.php:626`; `TeamBootTest.php`; `ArchitectureTest.php` | exact |

## Pattern Assignments

### `app/Filament/Widgets/NeedsYou.php` (widget, polled request-response)

**Analog:** `app/Filament/Widgets/DraftsWaiting.php` (shell, sort, lazy flag, recordUrl) and `PausedConversationsWaiting.php` (the "latest customer text" subquery, "paused" rule).

**Widget shell to copy** (`DraftsWaiting.php` lines 16-26, 52):
```php
class DraftsWaiting extends TableWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;   // a keyboard must reach it

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Drafts waiting')
            ->recordUrl(fn (Message $record): string => ConversationResource::getUrl('view', ['record' => $record->conversation_id]))
```
Switch `->query(...)` to `->records(fn (): array => ...)` returning plain arrays (RESEARCH Pattern 1). Keep `$sort = 1`, `$isLazy = false`. The recordUrl closure receives an array: `ConversationResource::getUrl('view', ['record' => $record['conversation_id']])`.

**Failure that never reaches the dashboard** (copy the catch shape from `RoomSection::getViewData`, `app/Rooms/RoomSection.php` lines 89-98):
```php
try {
    ...
} catch (Throwable $exception) {
    report($exception);
    $emptyLine = null;
    $lines = [self::FAILED_LINE];
}
```
In the widget: `catch (Throwable $e) { report($e); $this->loadFailed = true; return []; }`, and the empty-state view prints "Couldn't load who is waiting. Reload the page." when `$failed`, else "No one is waiting on you." (D-15). Report no customer text.

**Empty/poll trap:** use `->emptyState(fn () => view('filament.widgets.needs-you-empty', [...]))` with `wire:poll.5s` on the view root, plus `->poll('5s')` (RESEARCH Pitfall 1, 2). `->emptyStateHeading('No one is waiting on you')` (the old paused widget's call, line 59) is NOT enough: it cannot drop the icon and stops polling when empty.

**Room ownership:** the widget is claimed by exactly one room (07-06). RESEARCH recommends Team. Copy the claim shape from `TeamServiceProvider.php:31` (`claimedWidgets: [DraftsWaiting::class]` becomes `[NeedsYou::class]`) and remove `PausedConversationsWaiting::class` from `FrontDeskServiceProvider.php:34` (leaves `[TodaysConversations::class]`).

**Escaping rule:** owner/customer text in `extraAttributes()` / `extraRecordLinkAttributes()` goes through `e()` (CLAUDE.md 07-09; unescaped by Filament). Build ids from the numeric conversation id only. Use `CustomerText::forOwner()` for the text, `ContactLabel::who()` for who, `'Waiting '.DurationText::format($seconds)` for the wait.

---

### `app/Support/WaitingOnYou.php` (service, read-only derivation)

**Analog:** `app/Filament/Widgets/PausedConversationsWaiting.php` lines 30-36 (the one existing "latest message on the customer's phone" subquery) and its docblock.

```php
$latestAuthor = Message::query()
    ->select('author')
    ->whereColumn('messages.conversation_id', 'conversations.id')
    ->whereIn('status', MessageStatus::onTheCustomersPhone())
    ->orderByRaw('coalesce(sent_at, created_at) desc')
    ->orderByDesc('id')
    ->limit(1);
```
Reuse the same facts (`MessageStatus::onTheCustomersPhone()` from `app/Enums/MessageStatus.php`, "sent_at ?? created_at" ordering, id tiebreak). Do the person-act comparison in PHP, not SQL (RESEARCH Pitfall 8, one-second timestamps; `SendFixedReply::answeredAfter` is the precedent).

Rules to encode (CONTEXT amended, wins over RESEARCH Q2):
- Open conversations only (D-42 Q4).
- Person's send = `direction = out`, status in `onTheCustomersPhone()`, and (`author = owner` or `resolved_by` not null). An approved draft keeps `author = agent` with `resolved_by` set (`SendOwnerReply.php` ~line 147).
- `personActAt` = latest of person send, `ActivityType::AgentResumed` (`HandBackConversation`), close. No keying on the close note's words (D-04 reopen amendment): a closed conversation is off the list because status is not Open; a reopened one returns if a rule still matches.
- Rule 2 qualifying reasons (D-06 ruling): `front_desk_failed`, `opted_out_message`, `safety_check_missing`, `change_request`, and `life_safety` when not paused. `AppointmentBooked` and `SafetyCheckDown` are out.
- Band 1..6 per D-06; most urgent wins; order band then longest wait from the customer's last text. Held-draft complaint band comes from `gate.reason.code` in `SendFixedReply::COMPLAINT_CODES`.
- Reason line for rule 2 comes from stored facts, never from `owner_alerts.body`.

**Return shape:** `list<array{key: string, conversation_id: int, who: string, text: string, band: int, badge: ?string, reason: string, wait_seconds: int}>`. Docblock array shapes (Boost PHP rule).

---

### `app/Support/ContactLabel.php` (utility, transform)

**Analog:** `app/Support/PhoneNumber.php` (static methods, libphonenumber, "value that does not parse comes back as given").

**Class shape and error handling** (`PhoneNumber.php` lines 41-54):
```php
public static function national(string $e164): string
{
    $phoneNumberUtil = PhoneNumberUtil::getInstance();

    try {
        return $phoneNumberUtil->format($phoneNumberUtil->parse($e164), PhoneNumberFormat::NATIONAL);
    } catch (NumberParseException) {
        return $e164;
    }
}
```
`ContactLabel::phone()` follows this shape: `+1` plus ten digits prints "(555) 201-4477"; any other parsed number prints `PhoneNumberFormat::INTERNATIONAL` (D-10 amendment, "+44 20 7946 0958"); a number that does not parse returns as stored. Do not call `PhoneNumber::national()` for non-US (it prints a UK number in UK national style). Add a small method on `PhoneNumber` or inside `ContactLabel`; keep one formatter for list, card, thread, contact screen (D-10). `who()` order: name, formatted phone, email, then the "A customer with no name or number" fallback (UI-SPEC For Ian 6). `tel:` href only after `preg_match('/^\+\d{7,15}$/', $e164)`.

**Sites to switch from `->placeholder('(no name)')`:** `NewLeads.php:33` (`TextColumn::make('name')->placeholder('(no name)')`), `TodaysConversations.php:43-47`, `ContactInfolist.php:30-33`, plus `ContactResource.php:43`, `ContactsTable.php:20`, `ConversationsTable.php:20`, `ConversationInfolist.php:24`, `Schedule.php:104`, `ScheduleSection.php:100`, `VisitActions.php:102`, `BlockTime.php:100`. `TodayRecord.php:94` is a records file, leave it.

---

### `app/Support/ClockText.php` and callers (utility, transform)

**Analog:** `app/Icm/BusinessClock.php` lines 187-193 and `BookingSettings.php::timeText()` lines 112-115.

```php
// BusinessClock.php
private function timeWords(CarbonImmutable $time): string
{
    return $time->minute === 0 ? $time->format('g a') : $time->format('g:i a');
}
// BookingSettings.php
public static function timeText(CarbonInterface $at, string $zone): string
{
    return CarbonImmutable::instance($at)->setTimezone($zone)->format('g:i A');
}
```
`ClockText::time(CarbonInterface $at): string` returns `$at->minute === 0 ? $at->format('g A') : $at->format('g:i A')`. Make both existing methods call it, so the ten-plus `timeText` callers stay untouched. Add an owner `M j, ` date-time helper for the `M j, g:i a` sites (`conversation-thread.blade.php:14,19,76`, `business-folder.blade.php:17,44,78`, `dev-chat.blade.php:10`). Docblock style: full-sentence PHPDoc with an example in quotes, as above. Test first: `tests/Unit/ClockTextTest.php`, then run the suite and fix each failing time quote (55 test files, not 28).

---

### `app/Support/DurationText.php` (moved)

**Analog:** `app/Rooms/OwnerIntelligence/DurationText.php` (63 lines, read in full). Move unchanged: change only `namespace App\Support;`. Update importers (`ContactInfolist.php`, `TimeToBooked.php`, `TimeToBookedTest.php`) and move `tests/Unit/OwnerIntelligence/DurationTextTest.php` to `tests/Unit/DurationTextTest.php` keeping the 20-row `durationTextRows()` dataset. Add an arch rule (see Shared Patterns, Architecture).

---

### `app/Support/CustomerText.php` (utility, transform)

**Analog:** `app/Icm/HiddenCharacters.php` (`marked()`; `final class`, constant patterns, PHPDoc). Core pattern from RESEARCH (corrected order):
```php
public static function forOwner(?string $body, int $limit = 120): string
{
    $text = HiddenCharacters::marked(Str::squish((string) $body));

    return $text === '' ? '(no words)' : Str::limit($text, $limit);
}
```
Squish first, mark second, limit last. The card's paragraphs (`conversation-thread.blade.php:15,20`, currently `Str::limit(Str::squish($body), 160)`) switch to this helper.

---

### `app/SendRule/HeldReasonWords.php` (service, transform)

**Analog:** `app/SendRule/Verdict.php::plainReasonFor()` (lines ~106-163) and `RunFrontDesk::noPriceReason()` (~1444-1460). Read stored `gate.reason.code`, `gate.inputs.agent_reply`, `meta.price_pending`, `meta.price_open`; fall back to stored `gate.reason.plain`, then `'Held for your review'`. Readers to switch: `conversation-thread.blade.php:7`, the new `NeedsYou` / `WaitingOnYou`, `CustomerCard.php:431`. `GateExport.php:108` keeps exporting what was stored. Missing slug name falls back to "a service not in your folder" (existing wording, `RunFrontDesk.php:1449`). Wording comes from UI-SPEC section A; words only; existing assertion to change first: `tests/Feature/FrontDesk/PriceSentenceTest.php:400-409`.

---

### Enums with `HasLabel` (model, transform)

**Analog:** `app/Enums/AlertReason.php` lines 44-64, a `match ($this)` returning plain words, one place per enum.
```php
public function plainWords(): string
{
    return match ($this) {
        self::DraftWaiting => 'Draft waiting',
        ...
    };
}
```
UI-SPEC component inventory says `Filament\Support\Contracts\HasLabel` (and `HasColor`) so stock `badge()` columns and infolist entries read them. No existing enum implements it yet (grep found none), so this is the first use; follow the `AlertReason` `match` body with `getLabel(): string`. Label every `ActivityType` case (20), not only four (RESEARCH Pitfall 13); `ContactInfolist::activityBadge` (lines ~167-171) returns `$type->value` today and must call the label. `MessageStatus` labels: Sent, Delivered, "Didn't send". Stored values do not change.

---

### `app/Livewire/ConversationThread.php` (component, polled)

**Analog:** itself.

**Locked property pattern** (lines 31-32, 49-50):
```php
#[Locked]
public ?int $draftId = null;
```
Add `#[Locked] public int $shown = 30;` and `showEarlier(): void` (RESEARCH "Thread paging"). Change `messages()` (lines ~150-156) from `->get()` of everything to the latest `$shown`:
```php
#[Computed]
public function messages(): Collection
{
    return $this->conversation->messages()
        ->whereNotIn('status', [MessageStatus::Draft, MessageStatus::Withdrawn])
        ->get();
}
```
Use `reorder('id','desc')->limit($this->shown)` then reverse (same `reorder` idiom as `lastCustomerMessage()` lines ~172-178), plus a count for "Showing the latest 30 of N".

**Failure handling pattern to change (D-31):** `sendReply` (lines 71-85) currently does `Notification::make()->title(e($exception->getMessage()))->danger()->send();` on `DomainException`. Replace with an inline line in a `role="status"` live region and keep focus on the reply box. Keep the `e()` rule for any provider text. `draftRefused` (lines ~267-277) has the same toast; Form errors stay via `$this->addError('draftBody', ...)` (line 116) under their field.

**Sender label:** add a computed/helper that returns "Front desk" for automatic, `resolvedBy->name` for a person's send, "A team member" when a person sent but `resolved_by` is null (D-18). Person = `author = owner` or `resolved_by` not null.

---

### `resources/views/livewire/conversation-thread.blade.php` (view)

**Analog:** itself; callout/section/badge replacements come from the Component Inventory.

**Things to remove or replace:**
- Line 64: `<div x-init="$el.scrollTop = $el.scrollHeight" style="... max-height: 60vh; overflow-y: auto;">` goes (D-19). Keep per-message `wire:key="message-{{ $message->id }}"` (line 73); add `tabindex="-1"` and `id="message-{{ $message->id }}"` for the paging focus.
- Lines 34, 112: `<p style="color: #dc2626; ...">{{ $message }}</p>` becomes Filament's field-error pieces (`.fi-fo-field-wrp-error-message`, compiled, mode-aware) or a `<x-filament::callout color="danger" ...>`.
- Lines 67-71 `match ($message->author)` with `'Customer'`/`'Front desk'`/`'You'` labels change to the D-18 label; tests asserting the old labels change first (D-42 Q9).
- Line 83 `{{ $message->status->value }}` becomes the enum label.
- Lines 14, 19, 76 `->format('M j, g:i a')` go through `ClockText`.

**Section/badge pattern to keep** (lines 3-4, 9, 50-51):
```blade
<x-filament::section compact style="margin-bottom: 1rem;">
    <x-slot name="heading">Needs you</x-slot>
...
<x-filament::button type="submit" wire:target="approveDraft" wire:loading.attr="disabled">{{ $this->customerWroteAgain ? 'Send anyway' : 'Send' }}</x-filament::button>
<x-filament::button type="button" color="gray" wire:click="discardDraft" ... wire:confirm="Discard this draft? Nothing will be sent to the customer.">Discard</x-filament::button>
```
D-02: add no new inline `style=`; existing non-failing ones stay. `wire:poll.5s` stays on the root (line 1).

---

### `app/Filament/Resources/Conversations/Pages/ViewConversation.php` (page header actions)

**Analog:** itself, lines 24-40. Take over and Hand back currently:
```php
Action::make('takeOver')
    ->label('Take over')
    ->color('warning')
    ...
Action::make('handBack')
    ->label('Hand back')
    ->visible(...)
```
Copy the gray treatment from `Action::make('close')` (line 43, `->color('gray')`) and add `->size(Filament\Support\Enums\Size::Small)` (UI-SPEC inventory). Action bodies, `visible()` checks and notifications do not change (chokepoint rule). Keep `e()` on notification titles that carry text (line 59 pattern).

---

### `app/Actions/SendOwnerReply.php` (service, tests first)

**Analog:** its own `sendDraft()` path that writes `'resolved_by' => $by->id` (~line 147). In `handle()` (lines 90-92):
```php
$message = $this->outboundSender->send($conversation, $body, MessageAuthor::Owner, SendOrigin::Owner);

$this->pauseConversation->handle($conversation, PausedReason::OwnerReplied, $by);
```
Pass `['resolved_by' => $by?->id]` through `send()` as the extra attributes argument (confirm the `OutboundSender::send` signature when planning). Order of operations: (1) grep every reader of `messages.resolved_by` (`gate:export`, records cards, owner intelligence, `DraftsWaiting` (being deleted), walk world reader, tests) and confirm none treats non-null `resolved_by` as "this was a draft" (D-18 condition); (2) write the failing test; (3) change. What is sent and when does not change. No new chokepoint: still `OutboundSender`.

---

### `resources/views/filament/pages/business-folder.blade.php` (view)

**Analog:** itself.

**Existing pieces to replace** (lines 41, 54, 81):
```blade
<p style="color: #dc2626;">{{ $alertWarning }} <a href="..." style="text-decoration: underline;">Open your profile</a></p>
<p wire:key="offer-warning-{{ $loop->index }}" style="color: #dc2626;">{{ $offerWarning }}</p>
<p style="color: #dc2626;">{{ $error }}</p>
```
Replace each with `<x-filament::callout color="danger|warning" icon="heroicon-m-exclamation-triangle" heading="...">` (sentence in `heading`, UI-SPEC P-30; callouts render an `<h4>`, RESEARCH Pitfall 11). Offers callout names the path ("Fix business/offers/spring-tuneup.md: it has no end date."), long paths wrap. The profile link becomes `<x-filament::link>`. Keep `wire:key` on loop items. Line 18 fingerprint and git line, and file types in line 63, move into a closed native `<details><summary>Technical details</summary>` at the bottom (D-32). Line 25 Front desk sentence loses its repeated label (D-34). The walk-line trim ("vN stays live") is done where the lines are built (the `BusinessFolder` page / sync writer, not the Blade); existing tests: `tests/Feature/Filament/BusinessFolderWalkLinesBrowserTest.php:~143-160` assert the old lines and change first.

**Sections pattern to keep:** `<x-filament::section heading="...">` with `wire:key` on loops (lines 11-12, 32, 62-63).

---

### `app/Filament/Widgets/NewLeads.php`, `TodaysConversations.php` (modify)

**Analog:** themselves. Keep the table shape; replace `->placeholder('(no name)')` with `ContactLabel` via `->state(...)`/`formatStateUsing`, and the Phone column with the formatted number. Stacking comes from the global configure, not per-table edits.

---

### `app/Providers/AppServiceProvider.php` (config)

**Analog:** itself (`register()` binds, `boot()` for the rest). Add in `boot()`:
```php
Table::configureUsing(fn (Table $table): Table => $table->stackedOnMobile());
```
(RESEARCH D-24; A7: skip for `NeedsYou` if it has a side effect on the Stack layout list.) Keep imports alphabetical like the existing import block (lines 5-29).

---

### Provider claims and `RoomSection` (config / component)

**Analog:** `TeamServiceProvider.php:31` and `FrontDeskServiceProvider.php:34` (read via grep). Update the docblocks that name the old widgets (`FrontDeskServiceProvider.php:19`). `RoomSection.php` lines 25-28 and 43: drop "The wording is a placeholder until the wording pass in Phase 11" (D-41); wording stays. A path inside an empty line must wrap at 375.

---

### `app/Filament/Resources/Contacts/Schemas/ContactInfolist.php` (schema)

**Analog:** itself, lines 26-45 (`TextEntry::make('phone_e164')->label('Phone')->placeholder('(no phone)')`). Phone goes through `ContactLabel::phone()` via `formatStateUsing`. Gray `->placeholder()` text fails contrast (`.fi-in-placeholder`, exempted in `ContactScreenKeyboardTest.php:~225`); replace with `->default()`/`->state()` ordinary text (A6, prove with axe). `dateTime(timezone: $timezone)` calls at lines ~47, 50, 75 become `formatStateUsing` through `ClockText`. The "empty term" fix (D-38) is a Wave 0 spike (RESEARCH Pitfall 14); no stock override is known.

---

### Tests

#### `tests/Feature/Filament/NeedsYouTest.php` (Livewire feature)

**Analog:** `tests/Feature/Filament/DashboardWidgetsTest.php` lines 1-70. Copy the header, `beforeEach` with `travelTo`, and the named helper functions.
```php
beforeEach(function () {
    $this->travelTo(Carbon::parse('2026-10-13 16:30', 'America/Chicago'));
    $this->actingAs(User::factory()->create());
});

function dashboardWidgetsHeldDraft(string $customer, int $minutesAgo, string $reason = 'Held: asks about price'): Message
{
    $conversation = Conversation::factory()
        ->for(Contact::factory()->create(['name' => $customer]))
        ->create(['last_message_at' => now()->subMinutes($minutesAgo + 5)]);

    return Message::factory()->for($conversation)->draft()->create([...]);
}
```
Use factories only (`Conversation::factory()->paused(PausedReason::TakenOver)`, `Message::factory()->fromOwner()`, `->draft()`, `->withdrawn()`), `Livewire::test(NeedsYou::class)`, `assertCanSeeTableRecords([...], inOrder: true)` (adapt for array records). Name helpers with a file-unique prefix (`needsYou...`) since Pest helpers are global. The existing dashboard-order tests that quote widget headings (`DashboardWidgetsTest.php:64,101,175-176`, `FrontDeskBootTest.php:107-108`, `LeadsBootTest.php:85-86`, `RoomSectionTest.php:65`, `LeadsSectionTest.php:192`) change to "Needs you". Cover: each band and order, retention rule 1 (front desk line does not drop a paused thread), rule 2 reasons, exit (owner send, approved draft, hand back, close), reopen returns when a rule matches, same-second tie, empty vs failed line, `tel:` link only for opted-out.

#### `tests/Feature/Filament/NeedsYouBrowserTest.php`, `PhoneFitBrowserTest.php` (browser)

**Analog:** `tests/Feature/Filament/ScheduleKeyboardTest.php` (docblock lines 12-22, world helper lines 36-58, `scheduleKeyboardTabTo` lines 60+) and the helpers in `tests/Pest.php`:
- `pressKey($browser, 'Tab')` (~line 506), `focusedName()`, `waitForFocusSelector()`, `expectFocusOn()`, `waitForOpenDialogIdle()`, `normalizedName()`.
- Waits are Playwright locator waits only; the plugin's `waitForFunction()`/`waitForURL()` never wait (5.1):
```php
$browser->locator('html[data-polled="1"]')->waitFor(['state' => 'attached']);
```
- Poll marker (RESEARCH): `Livewire.hook('commit', ({ succeed }) => succeed(() => { document.documentElement.dataset.polled = ... }))` through `evaluate`.
- Width: `visit($url)->resize(375, 812)`, fit check from `BusinessFolderWalkLinesBrowserTest.php`:
```php
function walkLinesBrowserFitsWidth(Page $browser): bool
{
    return (bool) $browser->evaluate('() => document.documentElement.scrollWidth <= window.innerWidth');
}
```
Move/rename that helper into `tests/Pest.php` as the shared fit check; 375, 390 (and 1280 for Schedule What column >= 240 px). The test body itself must call `visit()` (the plugin starts the browser only then).

#### `tests/Pest.php` `axeInBothModes()` and axe wiring

**Analog:** `pageAxeReport(Page $page)` at `tests/Pest.php:626` and `Tests\Rooms\RoomSectionAxe::assertClean()` (`tests/Rooms/RoomSectionAxe.php`). Use `visit($url)->inDarkMode()` / `->inLightMode()` plus `->resize(w, 812)` (A5: spike the chain). Add front desk and team page-level axe in `TeamBootTest.php` and `FrontDeskBootTest.php` (their docblocks, e.g. `TeamBootTest.php:19-25`, say they add no section and no axe call; update). Remove the five exemptions: `BusinessFolderWalkLinesBrowserTest.php:~122` (`'color-contrast' => ['enabled' => false]`, the whole `businessFolderWalkLinesAxe` helper becomes `pageAxeReport`), `ContactScreenKeyboardTest.php:~225` (`'exclude' => [['.fi-in-placeholder']]`), `DraftVisitLineKeyboardTest.php:60`, `DraftBookingLinkKeyboardTest.php:56`, `AppointmentsKeyboardTest.php:100` (widen scope).

`TeamBootTest.php` lines 5, 36-37, 47-50 reference `DraftsWaiting::class`: change to `NeedsYou::class` and the heading sequence at lines 64-70 (`'Drafts waiting', 'Customers waiting while you handle it', 'New leads', "Today's conversations"` becomes `'Needs you', 'New leads', "Today's conversations"`). `tests/Unit/Rooms/RoomClaimedWidgetsTest.php` uses `DraftsWaiting::class` as a stand-in (lines 3, 22, 24, 49, 72): switch to `NewLeads` or `TodaysConversations`.

#### Unit tests

**Analog:** `tests/Unit/OwnerIntelligence/DurationTextTest.php` (rows dataset helper, "A Unit test boots nothing, so this stays plain"). Copy for `ClockTextTest` (on-the-hour vs half-hour rows, `AM`/`PM`), `ContactLabelTest` (+1, +44 grouped international, no name, email, none), `HeldReasonWordsTest` (one row per stored-code table row in RESEARCH D-28, plus blank reply), `WaitingOnYouTest` if it needs no DB.

## Shared Patterns

### Escaping customer text
**Source:** `app/Livewire/ConversationThread.php:77`, `ViewConversation.php:31,39,59`
**Apply to:** every notification title, `extraAttributes()`, `extraRecordLinkAttributes()`, `aria-label` value built from customer or provider text.
```php
// The message can carry provider text, and Filament renders a title as HTML.
Notification::make()->title(e($exception->getMessage()))->danger()->send();
```
In Blade use `{{ }}` only, never `{!! !!}`. Customer text goes through `CustomerText::forOwner()`.

### Filament components only, no new Tailwind or inline style (D-02)
**Source:** `resources/views/filament/rooms/section.blade.php`
**Apply to:** every custom view. Only `fi-*` classes already in the built `public/css/filament/filament/app.css` (gitignored, check against the built file) work; add no `style=` (the count may only go down); semantic colors only, never hex.
```blade
<x-filament-widgets::widget>
    <div data-room-section="{{ $key }}">
        <x-filament::section :heading="$heading">
```

### Failure never reaches the dashboard
**Source:** `app/Rooms/RoomSection.php` lines 89-98 (`catch (Throwable $exception) { report($exception); ... FAILED_LINE }`).
**Apply to:** `NeedsYou` records closure; any widget not lazy.

### One formatter per concept (all in `App\Support` or `App\SendRule`)
**Source:** `App\Support\PhoneNumber` (existing home), new `ContactLabel`, `ClockText`, `DurationText`, `CustomerText`, `HeldReasonWords`.
**Apply to:** list, card, thread, contact screen, room sections, booking page. Platform code must not import a room class (`App\Rooms\OwnerIntelligence\DurationText` is the case being removed).

### Architecture rules
**Source:** `tests/Unit/ArchitectureTest.php` (`arch('...')->expect(...)->toOnlyBeUsedIn([...])` / `->not->toBeUsedIn([...])`).
**Apply to:** add a rule that platform namespaces (`App\Filament`, `App\Livewire`, `App\Support`, `App\Actions`) do not use `App\Rooms\OwnerIntelligence\DurationText` (or that the class no longer exists in the room).

### Person-sent definition
**Source:** `app/Actions/SendOwnerReply.php` (`sendDraft()` writes `'resolved_by' => $by->id` and keeps `author = agent`).
**Apply to:** thread label, `WaitingOnYou` exit rule, tests: person = `author = owner` or `resolved_by` not null.

### Time and wait wording
**Source:** `DurationText::format(int $seconds)` (`under a minute`, `42 minutes`, `1 hour 31 minutes`, `2 days 4 hours`). Feed `max(0, now()->getTimestamp() - $customerText->happenedAt()->getTimestamp())`; prefix "Waiting ".

### Pest test conventions
**Source:** `tests/Feature/Filament/DashboardWidgetsTest.php`, `ConversationViewTest.php` (top-level `const`, uniquely prefixed helper functions with docblocks, `test()->actingAs(User::factory()->create())`, factories only, `it('...', function () {...})` or `->with([...])` datasets). Create with `php artisan make:test --pest {Name}` (no `Feature/` in the name). Money in tests stays integer cents (`.ai/rules/tests.md`).

### Commit and doc rules
Each task one local commit on `gsd/phase-11-phone-design-pass`, never push. `docs/BLUEPRINT.md` updated in the same commit for any change to an area (D-01, D-30, D-35, and the deleted `DraftsWaiting`/`PausedConversationsWaiting` references in `docs/BLUEPRINT.md` and `docs/sprints/sprint-1.md`). Add a walk-through log line for each new Laravel concept (CLAUDE.md Rules). Run `vendor/bin/pint --dirty --format agent` after PHP edits.

## No Analog Found

| File / Concern | Role | Data Flow | Reason |
|----------------|------|-----------|--------|
| `NeedsYou` records-driven `TableWidget` with `Stack` layout and `emptyState(view)` | widget | polled | No existing widget uses `records()`, a content layout, `extraRecordLinkAttributes()` or a custom empty-state view; all four existing widgets use `->query(...)` and `emptyStateHeading()`. Use RESEARCH Patterns 1 and 2 and the Wave 0 spikes (A9 link name, empty-state poll). Fallback: a plain `Widget` with its own Blade view, modeled on `RoomSection` and `section.blade.php`. |
| Livewire focus hooks (`@script` with `morph.removing`, focus on `#message-{id}` after "Show earlier") | view script | event-driven | No existing `@script`, `Livewire.hook` or `$this->js()` use in views. Copy from RESEARCH D-12/D-19/D-23 and prove with the browser tests. |
| `HasLabel` enum labels | enum | transform | No enum implements `Filament\Support\Contracts\HasLabel` yet. Follow `AlertReason::plainWords()` body, add the interface. |
| Dark-mode axe (`inDarkMode()`, `axeInBothModes()`) | test helper | event-driven | Existing axe runs use the default mode only. Extend `pageAxeReport()`; spike the `->inDarkMode()->resize()` chain (A5). |

## Metadata

**Analog search scope:** `app/Filament/Widgets`, `app/Support`, `app/SendRule`, `app/Enums`, `app/Livewire`, `app/Rooms` (RoomSection, providers, BookingSettings), `app/Icm` (BusinessClock, HiddenCharacters), `app/Actions/SendOwnerReply.php`, `app/Providers/AppServiceProvider.php`, `resources/views/filament`, `resources/views/livewire`, `tests/Feature/Filament`, `tests/Feature/Rooms`, `tests/Unit`, `tests/Pest.php`, `tests/Rooms`.
**Files scanned:** about 40 (read or grepped).
**Pattern extraction date:** 2026-12-22
