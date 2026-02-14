<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use T0date\GoogleChat\CardsV2\Action\OnClick;
use T0date\GoogleChat\CardsV2\Action\OpenLink;
use T0date\GoogleChat\CardsV2\Card\Card;
use T0date\GoogleChat\CardsV2\Card\CardHeader;
use T0date\GoogleChat\CardsV2\Card\Section;
use T0date\GoogleChat\CardsV2\CardV2;
use T0date\GoogleChat\CardsV2\Widget\Button;
use T0date\GoogleChat\CardsV2\Widget\ButtonList;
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
                (new CardHeader('buttonList widget example'))
                    ->setSubtitle('Two buttons with open links')
            )
            ->addSection(
                (new Section())
                    ->addWidget(
                        (new ButtonList())
                            ->addButton(
                                (new Button('Open Google'))
                                    ->setOnClick(new OnClick(new OpenLink('https://google.com')))
                            )
                            ->addButton(
                                (new Button('Open OpenAI'))
                                    ->setOnClick(new OnClick(new OpenLink('https://openai.com')))
                            )
                    )
            )
    ))
        ->setCardId('button-list-widget-card')
        ->toArray(),
];

$sender = new GoogleChatSender();
$sender->send(
    $webhookUrl,
    (new Message())
        ->setCardsV2($cardsV2)
        ->setFallbackText('buttonList widget example')
);

echo "Message sent.\n";
