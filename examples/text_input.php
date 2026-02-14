<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use T0date\GoogleChat\CardsV2\Card\Card;
use T0date\GoogleChat\CardsV2\Card\CardHeader;
use T0date\GoogleChat\CardsV2\Card\Section;
use T0date\GoogleChat\CardsV2\CardV2;
use T0date\GoogleChat\CardsV2\Widget\SuggestionItem;
use T0date\GoogleChat\CardsV2\Widget\Suggestions;
use T0date\GoogleChat\CardsV2\Widget\TextInput;
use T0date\GoogleChat\CardsV2\Widget\TextInput\TextInputType;
use T0date\GoogleChat\GoogleChatSender;
use T0date\GoogleChat\Message;

$webhookUrl = getenv('GOOGLE_CHAT_WEBHOOK_URL');

if ($webhookUrl === false || $webhookUrl === '') {
    fwrite(STDERR, "GOOGLE_CHAT_WEBHOOK_URL is not set.\n");
    exit(1);
}

$suggestions = (new Suggestions())
    ->addItem(new SuggestionItem('Bug report'))
    ->addItem(new SuggestionItem('Feature request'))
    ->addItem(new SuggestionItem('Question'));

$cardsV2 = [
    (new CardV2(
        (new Card())
            ->setHeader((new CardHeader('textInput widget example'))->setSubtitle('With static suggestions'))
            ->addSection(
                (new Section())
                    ->addWidget(
                        (new TextInput('title'))
                            ->setLabel('Issue title')
                            ->setHintText('Enter a short title')
                            ->setType(TextInputType::SINGLE_LINE)
                            ->setInitialSuggestions($suggestions)
                    )
            )
    ))
        ->setCardId('text-input-widget-card')
        ->toArray(),
];

$sender = new GoogleChatSender();
$sender->send(
    $webhookUrl,
    (new Message())
        ->setCardsV2($cardsV2)
        ->setFallbackText('textInput widget example')
);

echo "Message sent.\n";
