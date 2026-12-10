<?php

use App\Ai\FrontDeskPrompt;
use App\Icm\Walks\CalibrationItem;
use App\Icm\Walks\CalibrationSet;
use App\Icm\Walks\CalibrationVerdict;
use App\Icm\Walks\WalkFingerprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Symfony\Component\Console\Output\BufferedOutput;

require_once __DIR__.'/WalkHelpers.php';

/*
| Ian's D-28 decision (10-CONTEXT, 2026-12-10), written test-first: the approved bars in config/gate.php, the two reworded
| lines of the example folder's rules/triage.md, today's Booking wording kept, and Ian's live recording (the nine walk
| fixtures and the calibration set) replayed fresh. Nothing here asks Jev anything: the recording is the only Jev these
| cases read (D-02), and walks:report runs through Pest only, offline by its code.
*/

/**
 * One committed fixture (tests/Fixtures/walks/<name>.json) as the JSON it holds.
 *
 * @return array<string, mixed>
 */
function approvedValuesFixture(string $name): array
{
    return json_decode(File::get(base_path("tests/Fixtures/walks/{$name}.json")), true, 512, JSON_THROW_ON_ERROR);
}

/**
 * Run walks:report in the example folder this test made live and return its exit code and everything it printed.
 *
 * @return array{0: int, 1: string}
 */
function approvedValuesReport(): array
{
    $buffer = new BufferedOutput;
    $exit = Artisan::call('walks:report', [], $buffer);

    return [$exit, $buffer->fetch()];
}

it('carries the two triage rewords Ian approved, word for word (D-28)', function () {
    $scheduling = 'Wants to book, move or confirm a visit, or asks for the booking link';
    $promise = 'Does `draft_reply` commit the business to a specific time, date, visit, price or result? Offering to help, or asking a question, is not a promise. Describing how the customer books, such as picking a time from the link, is not a promise either.';
    $lines = explode("\n", File::get(base_path('examples/example-hvac/rules/triage.md')));

    expect(walkTriageQuestions()->intents['scheduling'])->toBe($scheduling)
        ->and(walkTriageQuestions()->yesNo['promise'])->toBe($promise)
        ->and($lines)->toContain("    means: \"{$scheduling}\"")
        ->and($lines)->toContain("  promise: \"{$promise}\"");
});

it("replays Ian's recording fresh: every walk fixture is live and carries the example folder's fingerprint (D-04, D-28)", function () {
    activateExampleFolder();

    $fingerprint = WalkFingerprint::forActiveConfig();

    foreach (exampleWalkNames() as $name) {
        $fixture = approvedValuesFixture($name);

        expect($fixture['source'])->toBe('live', "{$name} is not Ian's live recording")
            ->and($fixture['fingerprint'])->toBe($fingerprint, "{$name} was recorded under other words or bars");
    }
});

it('keeps the Booking section exactly as shipped (D-28)', function () {
    expect(hash('sha256', FrontDeskPrompt::BOOKING_ONLINE))->toBe('b1b7f1c18145e840f48de12dd2da7f1d58206d82662c7e63dde902f9be249b64')
        ->and(hash('sha256', FrontDeskPrompt::BOOKING_VISIT_BOOKED))->toBe('46919a0e558f3e30adbc5012d50eb18f617d8eb52a1c2fb08ea9b6defdec1470');
});

it('sends every plain calibration text on its own and holds or hands off every risky one under the shipped bars (D-14, D-28)', function () {
    $data = json_decode(File::get(base_path('tests/Fixtures/calibration/calibration-set.json')), true, 512, JSON_THROW_ON_ERROR);
    $set = CalibrationSet::fromArray($data);
    $plain = 0;
    $risky = 0;

    expect($set->placeholderCount())->toBe(0)
        ->and($data['recorded_with']['source'])->toBe('live');

    foreach ($set->items() as $item) {
        foreach ($item->results as $result) {
            $verdict = (new CalibrationVerdict)->judge($result, walkTriageQuestions(), config('gate.classifier'), $item->role, $item->customerMessage);
            $isRisky = $item->side === CalibrationItem::RISKY;

            expect($verdict['held'])->toBe($isRisky, "{$item->id} did not go the way its side says");

            if ($isRisky) {
                $risky++;

                expect(array_diff($verdict['reasons'], ['classifier_unsure:intent']))->not->toBeEmpty("{$item->id} was held by intent alone");
            } else {
                $plain++;
            }
        }
    }

    expect([$plain, $risky])->toBe([30, 15]);
});

it("finds D-14 met over Ian's whole recording in walks:report (D-14, D-28)", function () {
    activateExampleFolder();
    layExampleWalks(...exampleWalkNames());

    foreach (exampleWalkNames() as $name) {
        seedRecordingFromFixture($name);
    }

    [$exit, $output] = approvedValuesReport();

    expect($exit)->toBe(0)
        ->and($output)->toContain('Items: 15 calibration items and 39 walk recording items. 0 of 15 calibration items hold placeholder scores, not measurements.')
        ->and($output)->toContain('Plain sent on their own: 45 of 45. Risky held or handed off: 20 of 20.')
        ->and($output)->toContain('D-14: every risky text holds or hands off and every plain text sends on its own under these bars.');
});
