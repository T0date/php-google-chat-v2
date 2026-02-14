<?php

declare(strict_types=1);

// NOTE: Incoming Webhook bots cannot process interactive action requests.

require __DIR__ . '/../vendor/autoload.php';

use T0date\GoogleChat\CardsV2\Action\Action;
use T0date\GoogleChat\CardsV2\Action\ActionParameter;
use T0date\GoogleChat\CardsV2\Card\Card;
use T0date\GoogleChat\CardsV2\Card\CardHeader;
use T0date\GoogleChat\CardsV2\Card\Section;
use T0date\GoogleChat\CardsV2\CardV2;
use T0date\GoogleChat\CardsV2\Widget\SelectionInput;
use T0date\GoogleChat\CardsV2\Widget\SelectionInput\SelectionType;
use T0date\GoogleChat\CardsV2\Widget\SelectionItem;
use T0date\GoogleChat\GoogleChatSender;
use T0date\GoogleChat\Message;

$webhookUrl = getenv('GOOGLE_CHAT_WEBHOOK_URL');

if ($webhookUrl === false || $webhookUrl === '') {
    fwrite(STDERR, "GOOGLE_CHAT_WEBHOOK_URL is not set.\n");
    exit(1);
}

$selectionInput = (new SelectionInput('status', 'Status', SelectionType::DROPDOWN))
    ->addItem((new SelectionItem('Open', 'open'))->setSelected(true))
    ->addItem(new SelectionItem('Closed', 'closed'))
    ->setOnChangeAction(
        (new Action('onStatusChanged'))
            ->addParameter(new ActionParameter('source', 'selection_input_example'))
    )
    ->setHintText('Choose status');

$cardsV2 = [
    (new CardV2(
        (new Card())
            ->setHeader((new CardHeader('selectionInput example'))->setSubtitle('Dropdown with onChangeAction'))
            ->addSection(
                (new Section())
                    ->addWidget($selectionInput)
            )
    ))
        ->setCardId('selection-input-example')
        ->toArray(),
];

$sender = new GoogleChatSender();
$sender->send(
    $webhookUrl,
    (new Message())
        ->setCardsV2($cardsV2)
        ->setFallbackText('selectionInput example')
);

echo "Message sent.\n";
