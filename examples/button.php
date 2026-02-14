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
use T0date\GoogleChat\CardsV2\Widget\Button;
use T0date\GoogleChat\CardsV2\Widget\Button\ButtonType;
use T0date\GoogleChat\CardsV2\Widget\Color;
use T0date\GoogleChat\CardsV2\Widget\DecoratedText;
use T0date\GoogleChat\CardsV2\Widget\DecoratedText\Control\DecoratedTextButtonControl;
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
                (new CardHeader('button example'))
                    ->setSubtitle('DecoratedText button control')
            )
            ->addSection(
                (new Section())
                    ->addWidget(
                        (new DecoratedText('Open Google from button control'))
                            ->setTopLabel('Button control')
                            ->setControl(
                                new DecoratedTextButtonControl(
                                    (new Button('Open'))
                                        ->setIcon(new MaterialIcon('open_in_new'))
                                        ->setType(ButtonType::FILLED_TONAL)
                                        ->setColor(Color::fromHex('#1a66e6'))
                                        ->setAltText('Open website')
                                        ->setDisabled(false)
                                        ->setOnClick(new OnClick(new OpenLink('https://google.com')))
                                )
                            )
                    )
            )
    ))
        ->setCardId('button-control-card')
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
