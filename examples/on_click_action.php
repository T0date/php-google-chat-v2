<?php

declare(strict_types=1);

// NOTE: Incoming Webhook bots cannot process interactive action requests.

require __DIR__ . '/../vendor/autoload.php';

use T0date\GoogleChat\CardsV2\Action\Action;
use T0date\GoogleChat\CardsV2\Action\ActionParameter;
use T0date\GoogleChat\CardsV2\Action\OnClick;
use T0date\GoogleChat\CardsV2\Card\Card;
use T0date\GoogleChat\CardsV2\Card\CardHeader;
use T0date\GoogleChat\CardsV2\Card\Section;
use T0date\GoogleChat\CardsV2\CardV2;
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
            ->setHeader((new CardHeader('onClick.action example'))->setSubtitle('DecoratedText with action'))
            ->addSection(
                (new Section())
                    ->addWidget(
                        (new DecoratedText('Run action'))
                            ->setOnClick(
                                (new OnClick())
                                    ->setAction(
                                        (new Action('handleClick'))
                                            ->addParameter(new ActionParameter('source', 'on_click_action_example'))
                                    )
                            )
                    )
            )
    ))
        ->setCardId('on-click-action-card')
        ->toArray(),
];

$sender = new GoogleChatSender();
$sender->send(
    $webhookUrl,
    (new Message())
        ->setCardsV2($cardsV2)
        ->setFallbackText('onClick.action example')
);

echo "Message sent.\n";
