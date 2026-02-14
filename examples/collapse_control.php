<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use T0date\GoogleChat\CardsV2\Card\Card;
use T0date\GoogleChat\CardsV2\Card\CardHeader;
use T0date\GoogleChat\CardsV2\Card\CollapseControl;
use T0date\GoogleChat\CardsV2\Card\HorizontalAlignment;
use T0date\GoogleChat\CardsV2\Card\Section;
use T0date\GoogleChat\CardsV2\CardV2;
use T0date\GoogleChat\CardsV2\Widget\Button;
use T0date\GoogleChat\CardsV2\Widget\TextParagraph;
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
                (new CardHeader('collapseControl example'))
                    ->setSubtitle('Section expand/collapse UI')
            )
            ->addSection(
                (new Section())
                    ->setId('collapse-section')
                    ->setHeader('Details')
                    ->setCollapsible(true)
                    ->setUncollapsibleWidgetsCount(1)
                    ->setCollapseControl(
                        (new CollapseControl())
                            ->setExpandButton(new Button('Show more'))
                            ->setCollapseButton(new Button('Show less'))
                            ->setHorizontalAlignment(HorizontalAlignment::END)
                    )
                    ->addWidget(new TextParagraph('Always visible line'))
                    ->addWidget(new TextParagraph('Collapsed/expanded line 1'))
                    ->addWidget(new TextParagraph('Collapsed/expanded line 2'))
            )
    ))
        ->setCardId('collapse-control-card')
        ->toArray(),
];

$sender = new GoogleChatSender();
$sender->send(
    $webhookUrl,
    (new Message())
        ->setCardsV2($cardsV2)
        ->setFallbackText('collapseControl example')
);

echo "Message sent.\n";
