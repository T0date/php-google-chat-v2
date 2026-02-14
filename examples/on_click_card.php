<?php

declare(strict_types=1);

// NOTE: Incoming Webhook bots cannot process interactive action requests.

require __DIR__ . '/../vendor/autoload.php';

use T0date\GoogleChat\CardsV2\Action\OnClick;
use T0date\GoogleChat\CardsV2\Card\Card;
use T0date\GoogleChat\CardsV2\Card\CardHeader;
use T0date\GoogleChat\CardsV2\Card\Section;
use T0date\GoogleChat\CardsV2\CardV2;
use T0date\GoogleChat\CardsV2\Widget\DecoratedText;
use T0date\GoogleChat\CardsV2\Widget\TextParagraph;
use T0date\GoogleChat\GoogleChatSender;
use T0date\GoogleChat\Message;

$webhookUrl = getenv('GOOGLE_CHAT_WEBHOOK_URL');

if ($webhookUrl === false || $webhookUrl === '') {
    fwrite(STDERR, "GOOGLE_CHAT_WEBHOOK_URL is not set.\n");
    exit(1);
}

$childCard = (new Card())
    ->setHeader((new CardHeader('Child card')))
    ->addSection(
        (new Section())
            ->addWidget(new TextParagraph('Opened from onClick.card'))
    );

$cardsV2 = [
    (new CardV2(
        (new Card())
            ->setHeader((new CardHeader('onClick.card example'))->setSubtitle('DecoratedText opens a card'))
            ->addSection(
                (new Section())
                    ->addWidget(
                        (new DecoratedText('Open child card'))
                            ->setOnClick(
                                (new OnClick())
                                    ->setCard($childCard)
                            )
                    )
            )
    ))
        ->setCardId('on-click-card-example')
        ->toArray(),
];

$sender = new GoogleChatSender();
$sender->send(
    $webhookUrl,
    (new Message())
        ->setCardsV2($cardsV2)
        ->setFallbackText('onClick.card example')
);

echo "Message sent.\n";
