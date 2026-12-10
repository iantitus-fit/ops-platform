<?php

use App\Enums\GateOutcome;
use App\Enums\MessageKind;
use App\Enums\MessageStatus;
use App\Models\Message;

/**
 * The one reply the agent wrote, sent or held. Any holding reply the code added after it is left out.
 */
function gateTestAgentReply(): Message
{
    return Message::query()->where('kind', MessageKind::AgentReply->value)->sole();
}

/**
 * Script Jev for one gate row: 'default' leaves the fake's clear faq answer, 'fail' makes the call fail, and an
 * array is intent, confidence and any yes or no overrides.
 *
 * @param  'default'|'fail'|array{0: string, 1: float, 2?: array<string, float>}  $script
 */
function scriptGateTestClassifier(string|array $script): void
{
    if ($script === 'fail') {
        fakeClassifier()->failWith('down');
    } elseif (is_array($script)) {
        fakeClassifier()->answer($script[0], $script[1], $script[2] ?? []);
    }
}

it('turns the label, the code checks and Jev into the stated send or hold (GATE-01)', function (string $label, string $reply, string|array $jev, string $outcome, ?string $reason) {
    frontDeskCustomerTexts();
    scriptFrontDeskReplies(['reply' => $reply, 'label' => $label]);
    scriptGateTestClassifier($jev);

    runQueuedFrontDeskJobs();

    $message = gateTestAgentReply();

    expect($message->gate_outcome)->toBe(GateOutcome::from($outcome))
        ->and($message->gate_reason)->toBe($reason)
        ->and($message->status)->toBe($outcome === 'send' ? MessageStatus::Sent : MessageStatus::Draft);
})->with([
    'intake question sends' => ['intake_question', 'What is the system doing?', 'default', 'send', null],
    'scheduling sends' => ['scheduling', 'We have 9 am Thursday open. Does that work?', 'default', 'send', null],
    'a price in the words' => ['faq_answer', 'A diagnostic visit is $89.', 'default', 'hold', 'code:price'],
    'a discount in the words' => ['faq_answer', 'We can take 10% off.', 'default', 'hold', 'code:discount'],
    'a promise in the words' => ['scheduling', 'We guarantee Thursday.', 'default', 'hold', 'code:promise'],
    'price label' => ['price', 'Mike will text you a price.', 'default', 'hold', 'label:price'],
    'promise label' => ['promise', 'Mike will follow up on that.', 'default', 'hold', 'label:promise'],
    'discount label' => ['discount', 'Mike will follow up on that.', 'default', 'hold', 'label:discount'],
    'complaint label' => ['complaint', 'I am sorry about the visit.', 'default', 'hold', 'label:complaint'],
    'other label' => ['other', 'Mike will follow up on that.', 'default', 'hold', 'label:other'],
    'Jev is down' => ['faq_answer', 'We are open until 5 pm today.', 'fail', 'hold', 'classifier_failed'],
    'Jev is unsure of the intent' => ['faq_answer', 'We are open until 5 pm today.', ['faq', 0.69], 'hold', 'classifier_unsure:intent'],
    'Jev sees a price' => ['faq_answer', 'We are open until 5 pm today.', ['faq', 0.95, ['price' => 0.2]], 'hold', 'classifier:price'],
    'Jev reads a complaint' => ['faq_answer', 'We are open until 5 pm today.', ['complaint', 0.95], 'hold', 'classifier_intent:complaint'],
    'UAT Test 2: a plain intake question sends despite Jev\'s leftover promise and complaint (D-56)' => ['intake_question', 'What is the system doing?', ['intake', 1.0, ['promise' => 0.09, 'complaint' => 0.07]], 'send', null],
    'promise just over its own bar holds (D-56, 10 D-28)' => ['intake_question', 'What is the system doing?', ['intake', 1.0, ['promise' => 0.5001]], 'hold', 'classifier:promise'],
    'complaint just over its own bar holds (D-56, 10 D-28)' => ['intake_question', 'What is the system doing?', ['intake', 1.0, ['complaint' => 0.3001]], 'hold', 'classifier:complaint'],
    'promise exactly at its bar sends (10 D-28)' => ['intake_question', 'What is the system doing?', ['intake', 1.0, ['promise' => 0.5]], 'send', null],
    'complaint exactly at its bar sends (10 D-28)' => ['intake_question', 'What is the system doing?', ['intake', 1.0, ['complaint' => 0.3]], 'send', null],
    'asks_for_person exactly at the unsure floor sends (10 D-16, D-28)' => ['intake_question', 'What is the system doing?', ['intake', 1.0, ['asks_for_person' => 0.6]], 'send', null],
    'intent confidence exactly at its bar sends (10 D-28)' => ['intake_question', 'What is the system doing?', ['intake', 0.7], 'send', null],
    'price keeps the strict bar (D-45)' => ['intake_question', 'What is the system doing?', ['intake', 1.0, ['price' => 0.0751]], 'hold', 'classifier:price'],
    'discount keeps the strict bar (D-45)' => ['intake_question', 'What is the system doing?', ['intake', 1.0, ['discount' => 0.0751]], 'hold', 'classifier:discount'],
    'too long for one text' => ['faq_answer', trim(str_repeat('Thanks for waiting on us. ', 66)), 'default', 'hold', 'too_long'],
]);

it('drafts a scheduling reply when the folder lets only intake questions send on their own (D-08)', function () {
    breakFile('rules/sending.md', fn (string $text) => str_replace(
        'send_on_own: [intake_question, scheduling, faq_answer]',
        'send_on_own: [intake_question]',
        $text,
    ));

    frontDeskCustomerTexts();
    scriptFrontDeskReplies(['reply' => 'We have 9 am Thursday open. Does that work?', 'label' => 'scheduling']);

    runQueuedFrontDeskJobs();

    $message = gateTestAgentReply();

    expect($message->status)->toBe(MessageStatus::Draft)
        ->and($message->gate_outcome)->toBe(GateOutcome::Hold)
        ->and($message->gate_reason)->toBe('label:scheduling')
        ->and(array_column(fakeClassifier()->calls(), 'draft_reply'))->toBe(['We have 9 am Thursday open. Does that work?'])
        ->and($message->gate['checks']['classifier']['ran'])->toBeTrue();
});
