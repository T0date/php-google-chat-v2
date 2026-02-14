<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use T0date\GoogleChat\CardsV2\Card\Card;
use T0date\GoogleChat\CardsV2\Card\CardHeader;
use T0date\GoogleChat\CardsV2\Card\Section;
use T0date\GoogleChat\CardsV2\CardV2;
use T0date\GoogleChat\CardsV2\Widget\Grid;
use T0date\GoogleChat\CardsV2\Widget\Grid\GridItemLayout;
use T0date\GoogleChat\CardsV2\Widget\GridItem;
use T0date\GoogleChat\CardsV2\Widget\ImageComponent;
use T0date\GoogleChat\GoogleChatSender;
use T0date\GoogleChat\Message;

$webhookUrl = getenv('GOOGLE_CHAT_WEBHOOK_URL');

if ($webhookUrl === false || $webhookUrl === '') {
    fwrite(STDERR, "GOOGLE_CHAT_WEBHOOK_URL is not set.\n");
    exit(1);
}

$grid = (new Grid())
    ->setTitle('Gallery')
    ->setColumnCount(2)
    ->addItem(
        (new GridItem())
            ->setId('item-1')
            ->setTitle('Forest')
            ->setSubtitle('Lorem Picsum')
            ->setLayout(GridItemLayout::TEXT_BELOW)
            ->setImage((new ImageComponent('https://picsum.photos/id/1018/400/260'))->setAltText('Forest photo'))
    )
    ->addItem(
        (new GridItem())
            ->setId('item-2')
            ->setTitle('Lake')
            ->setSubtitle('Lorem Picsum')
            ->setLayout(GridItemLayout::TEXT_BELOW)
            ->setImage((new ImageComponent('https://picsum.photos/id/1025/400/260'))->setAltText('Lake photo'))
    );

$cardsV2 = [
    (new CardV2(
        (new Card())
            ->setHeader((new CardHeader('grid widget example'))->setSubtitle('Simple image grid'))
            ->addSection((new Section())->addWidget($grid))
    ))
        ->setCardId('grid-widget-card')
        ->toArray(),
];

$sender = new GoogleChatSender();
$sender->send(
    $webhookUrl,
    (new Message())
        ->setCardsV2($cardsV2)
        ->setFallbackText('grid widget example')
);

echo "Message sent.\n";
