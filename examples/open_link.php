<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use T0date\GoogleChat\CardsV2\Action\OnClick;
use T0date\GoogleChat\CardsV2\Action\OpenLink;
use T0date\GoogleChat\CardsV2\Card\Card;
use T0date\GoogleChat\CardsV2\Card\CardHeader;
use T0date\GoogleChat\CardsV2\Card\Section;
use T0date\GoogleChat\CardsV2\CardV2;
use T0date\GoogleChat\CardsV2\Icon\MaterialIcon;
use T0date\GoogleChat\CardsV2\Widget\DecoratedText;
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
                (new CardHeader('openLink example'))
                    ->setSubtitle('DecoratedText onClick')
            )
            ->addSection(
                (new Section())
                    ->addWidget(
                        (new DecoratedText('Open Google website'))
                            ->setTopLabel('Click action')
                            ->setBottomLabel('Uses OnClick + OpenLink')
                            ->setStartIcon(new MaterialIcon('open_in_new'))
                            ->setOnClick(
                                new OnClick(new OpenLink('https://google.com'))
                            )
                    )
            )
    ))
        ->setCardId('open-link-card')
        ->toArray(),
];

$sender = new GoogleChatSender();
$sender->send(
    $webhookUrl,
    (new Message())
        ->setCardsV2($cardsV2)
        ->setFallbackText('Open: https://google.com')
);

echo "Message sent.\n";
