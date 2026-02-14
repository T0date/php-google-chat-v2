<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use T0date\GoogleChat\GoogleChatSender;
use T0date\GoogleChat\Message;
use T0date\GoogleChat\CardsV2\Card\Card;
use T0date\GoogleChat\CardsV2\Card\CardHeader;
use T0date\GoogleChat\CardsV2\Card\CardHeaderImageType;
use T0date\GoogleChat\CardsV2\Card\Section;
use T0date\GoogleChat\CardsV2\CardV2;
use T0date\GoogleChat\CardsV2\Icon\CustomIcon;
use T0date\GoogleChat\CardsV2\Icon\KnownIcon;
use T0date\GoogleChat\CardsV2\Icon\KnownIconType;
use T0date\GoogleChat\CardsV2\Icon\MaterialIcon;
use T0date\GoogleChat\CardsV2\Widget\DecoratedText;
use T0date\GoogleChat\CardsV2\Widget\TextParagraph;

$webhookUrl = getenv('GOOGLE_CHAT_WEBHOOK_URL');

if ($webhookUrl === false || $webhookUrl === '') {
    fwrite(STDERR, "GOOGLE_CHAT_WEBHOOK_URL is not set.\n");
    exit(1);
}

$cardsV2 = [
    (new CardV2(
        (new Card())
            ->setHeader(
                (new CardHeader('php-google-chat-v2'))
                    ->setSubtitle('cardsV2 example')
                    ->setImageUrl('https://cdn.jsdelivr.net/npm/tabler-icons/icons-png/alert-triangle.png')
                    ->setImageType(CardHeaderImageType::SQUARE)
            )
            ->addSection(
                (new Section())
                    ->addWidget(new TextParagraph('Hello from examples/card.php'))
            )
            ->addSection(
                (new Section())
                    ->setHeader('params')
                    ->addWidget(
                        (new DecoratedText('[required]'))
                            ->setStartIcon(new MaterialIcon('check_box', false, 300))
                            ->setTopLabel('<font color="#ff0000">[nullable]</font>')
                            ->setBottomLabel('<font color="#0000ff">[nullable]</font>')
                    )
                    ->addWidget(
                        (new DecoratedText('[required]'))
                            ->setStartIcon(new KnownIcon(KnownIconType::MULTIPLE_PEOPLE))
                            ->setTopLabel('<font color="#ff0000">[nullable]</font>')
                            ->setBottomLabel('<font color="#0000ff">[nullable]</font>')
                    )
                    ->addWidget(
                        (new DecoratedText('[required]'))
                            ->setStartIcon(new CustomIcon('https://developers.google.com/workspace/chat/images/quickstart-app-avatar.png'))
                            ->setTopLabel('<font color="#ff0000">[nullable]</font>')
                            ->setBottomLabel('<font color="#0000ff">[nullable]</font>')
                    )
            )
    ))
        ->setCardId('sample-card')
        ->toArray(),
];

$sender = new GoogleChatSender();
$sender->send(
    $webhookUrl,
    (new Message())
        ->setCardsV2($cardsV2)
        ->setFallbackText('Fallback text for cardsV2 clients')
);

echo "Message sent.\n";
