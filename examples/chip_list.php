<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use T0date\GoogleChat\CardsV2\Icon\KnownIcon;
use T0date\GoogleChat\CardsV2\Icon\KnownIconType;
use T0date\GoogleChat\CardsV2\Card\Card;
use T0date\GoogleChat\CardsV2\Card\CardHeader;
use T0date\GoogleChat\CardsV2\Card\Section;
use T0date\GoogleChat\CardsV2\CardV2;
use T0date\GoogleChat\CardsV2\Widget\Chip;
use T0date\GoogleChat\CardsV2\Widget\ChipList;
use T0date\GoogleChat\CardsV2\Widget\ChipList\Layout;
use T0date\GoogleChat\GoogleChatSender;
use T0date\GoogleChat\Message;

$webhookUrl = getenv('GOOGLE_CHAT_WEBHOOK_URL');

if ($webhookUrl === false || $webhookUrl === '') {
    fwrite(STDERR, "GOOGLE_CHAT_WEBHOOK_URL is not set.\n");
    exit(1);
}

$chipList = (new ChipList())
    ->setLayout(Layout::WRAPPED)
    ->addChip((new Chip('Status'))->setIcon(new KnownIcon(KnownIconType::STAR))->setAltText('Status chip'))
    ->addChip((new Chip('Priority'))->setIcon(new KnownIcon(KnownIconType::BOOKMARK))->setAltText('Priority chip'))
    ->addChip((new Chip('Owner'))->setIcon(new KnownIcon(KnownIconType::PERSON))->setAltText('Owner chip'));

$cardsV2 = [
    (new CardV2(
        (new Card())
            ->setHeader((new CardHeader('chipList widget example'))->setSubtitle('Wrapped chips'))
            ->addSection((new Section())->addWidget($chipList))
    ))
        ->setCardId('chip-list-widget-card')
        ->toArray(),
];

$sender = new GoogleChatSender();
$sender->send(
    $webhookUrl,
    (new Message())
        ->setCardsV2($cardsV2)
        ->setFallbackText('chipList widget example')
);

echo "Message sent.\n";
