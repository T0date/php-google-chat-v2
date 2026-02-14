<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use T0date\GoogleChat\CardsV2\Card\Card;
use T0date\GoogleChat\CardsV2\Card\CardHeader;
use T0date\GoogleChat\CardsV2\Card\HorizontalAlignment;
use T0date\GoogleChat\CardsV2\Card\Section;
use T0date\GoogleChat\CardsV2\CardV2;
use T0date\GoogleChat\CardsV2\Widget\Column;
use T0date\GoogleChat\CardsV2\Widget\Columns;
use T0date\GoogleChat\CardsV2\Widget\Columns\HorizontalSizeStyle;
use T0date\GoogleChat\CardsV2\Widget\Columns\VerticalAlignment;
use T0date\GoogleChat\CardsV2\Widget\TextParagraph;
use T0date\GoogleChat\GoogleChatSender;
use T0date\GoogleChat\Message;

$webhookUrl = getenv('GOOGLE_CHAT_WEBHOOK_URL');

if ($webhookUrl === false || $webhookUrl === '') {
    fwrite(STDERR, "GOOGLE_CHAT_WEBHOOK_URL is not set.\n");
    exit(1);
}

$left = (new Column())
    ->setHorizontalSizeStyle(HorizontalSizeStyle::FILL_AVAILABLE_SPACE)
    ->setHorizontalAlignment(HorizontalAlignment::START)
    ->setVerticalAlignment(VerticalAlignment::TOP)
    ->addWidget(new TextParagraph('Left column'));

$right = (new Column())
    ->setHorizontalSizeStyle(HorizontalSizeStyle::FILL_AVAILABLE_SPACE)
    ->setHorizontalAlignment(HorizontalAlignment::END)
    ->setVerticalAlignment(VerticalAlignment::TOP)
    ->addWidget(new TextParagraph('Right column'));

$columns = (new Columns())
    ->addColumnItem($left)
    ->addColumnItem($right);

$cardsV2 = [
    (new CardV2(
        (new Card())
            ->setHeader((new CardHeader('columns widget example'))->setSubtitle('Two-column text layout'))
            ->addSection((new Section())->addWidget($columns))
    ))
        ->setCardId('columns-widget-card')
        ->toArray(),
];

$sender = new GoogleChatSender();
$sender->send(
    $webhookUrl,
    (new Message())
        ->setCardsV2($cardsV2)
        ->setFallbackText('columns widget example')
);

echo "Message sent.\n";
