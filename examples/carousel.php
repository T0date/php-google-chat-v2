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
use T0date\GoogleChat\CardsV2\Widget\Carousel;
use T0date\GoogleChat\CardsV2\Widget\CarouselCard;
use T0date\GoogleChat\CardsV2\Widget\Image;
use T0date\GoogleChat\CardsV2\Widget\TextParagraph;
use T0date\GoogleChat\GoogleChatSender;
use T0date\GoogleChat\Message;

$webhookUrl = getenv('GOOGLE_CHAT_WEBHOOK_URL');

if ($webhookUrl === false || $webhookUrl === '') {
    fwrite(STDERR, "GOOGLE_CHAT_WEBHOOK_URL is not set.\n");
    exit(1);
}

$carousel = (new Carousel())
    ->addCard(
        (new CarouselCard())
            ->addWidget(new TextParagraph('First slide'))
            ->addWidget((new Image('https://picsum.photos/id/1043/640/320'))->setAltText('First slide image'))
            ->addFooterButton(
                (new Button('Open 1'))
                    ->setOnClick(new OnClick(new OpenLink('https://example.test/1')))
            )
    )
    ->addCard(
        (new CarouselCard())
            ->addWidget(new TextParagraph('Second slide'))
            ->addWidget((new Image('https://picsum.photos/id/1050/640/320'))->setAltText('Second slide image'))
            ->addFooterButton(
                (new Button('Open 2'))
                    ->setOnClick(new OnClick(new OpenLink('https://example.test/2')))
            )
    );

$cardsV2 = [
    (new CardV2(
        (new Card())
            ->setHeader((new CardHeader('carousel widget example'))->setSubtitle('Simple two-card carousel'))
            ->addSection((new Section())->addWidget($carousel))
    ))
        ->setCardId('carousel-widget-card')
        ->toArray(),
];

$sender = new GoogleChatSender();
$sender->send(
    $webhookUrl,
    (new Message())
        ->setCardsV2($cardsV2)
        ->setFallbackText('carousel widget example')
);

echo "Message sent.\n";
