<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use T0date\GoogleChat\CardsV2\Action\OnClick;
use T0date\GoogleChat\CardsV2\Action\OpenLink;
use T0date\GoogleChat\CardsV2\Card\Card;
use T0date\GoogleChat\CardsV2\Card\CardHeader;
use T0date\GoogleChat\CardsV2\Card\Section;
use T0date\GoogleChat\CardsV2\CardV2;
use T0date\GoogleChat\CardsV2\Widget\Image;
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
            ->setHeader(
                (new CardHeader('image widget example'))
                    ->setSubtitle('Image + onClick.openLink')
            )
            ->addSection(
                (new Section())
                    ->addWidget(
                        (new Image('https://picsum.photos/id/1061/480/240'))
                            ->setAltText('Lorem Picsum sample image')
                            ->setOnClick(new OnClick(new OpenLink('https://developers.google.com/workspace/chat')))
                    )
            )
    ))
        ->setCardId('image-widget-card')
        ->toArray(),
];

$sender = new GoogleChatSender();
$sender->send(
    $webhookUrl,
    (new Message())
        ->setCardsV2($cardsV2)
        ->setFallbackText('image widget example')
);

echo "Message sent.\n";
