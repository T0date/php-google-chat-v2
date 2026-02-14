<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use T0date\GoogleChat\CardsV2\Card\Card;
use T0date\GoogleChat\CardsV2\Card\CardHeader;
use T0date\GoogleChat\CardsV2\Card\Section;
use T0date\GoogleChat\CardsV2\CardV2;
use T0date\GoogleChat\CardsV2\Widget\DateTimePicker;
use T0date\GoogleChat\CardsV2\Widget\DateTimePicker\DateTimePickerType;
use T0date\GoogleChat\GoogleChatSender;
use T0date\GoogleChat\Message;

$webhookUrl = getenv('GOOGLE_CHAT_WEBHOOK_URL');

if ($webhookUrl === false || $webhookUrl === '') {
    fwrite(STDERR, "GOOGLE_CHAT_WEBHOOK_URL is not set.\n");
    exit(1);
}

$cardsV2 = [
    (new CardV2(
        (new Card())
            ->setHeader((new CardHeader('dateTimePicker widget example'))->setSubtitle('Date and time input'))
            ->addSection(
                (new Section())
                    ->addWidget(
                        (new DateTimePicker('deadline', 'Deadline', DateTimePickerType::DATE_AND_TIME))
                            ->setValueMsEpoch(1735689600000)
                            ->setTimezoneOffsetDate(540)
                    )
            )
    ))
        ->setCardId('date-time-picker-widget-card')
        ->toArray(),
];

$sender = new GoogleChatSender();
$sender->send(
    $webhookUrl,
    (new Message())
        ->setCardsV2($cardsV2)
        ->setFallbackText('dateTimePicker widget example')
);

echo "Message sent.\n";
