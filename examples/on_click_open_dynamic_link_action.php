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
            ->setHeader((new CardHeader('openDynamicLinkAction example'))->setSubtitle('DecoratedText with dynamic link action'))
            ->addSection(
                (new Section())
                    ->addWidget(
                        (new DecoratedText('Resolve dynamic link'))
                            ->setOnClick(
                                (new OnClick())
                                    ->setOpenDynamicLinkAction(
                                        (new Action('resolveDynamicLink'))
                                            ->addParameter(new ActionParameter('target', 'docs'))
                                    )
                            )
                    )
            )
    ))
        ->setCardId('on-click-open-dynamic-link-action-card')
        ->toArray(),
];

$sender = new GoogleChatSender();
$sender->send(
    $webhookUrl,
    (new Message())
        ->setCardsV2($cardsV2)
        ->setFallbackText('openDynamicLinkAction example')
);

echo "Message sent.\n";
