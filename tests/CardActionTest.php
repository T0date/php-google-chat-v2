<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Action\OnClick;
use T0date\GoogleChat\CardsV2\Action\OpenLink;
use T0date\GoogleChat\CardsV2\Card\Card;
use T0date\GoogleChat\CardsV2\Card\CardAction;

class CardActionTest extends TestCase
{
    public function testCardActionToArray(): void
    {
        $cardAction = (new CardAction('Open docs'))
            ->setOnClick(new OnClick(new OpenLink('https://example.test/docs')));

        self::assertSame(
            [
                'actionLabel' => 'Open docs',
                'onClick' => [
                    'openLink' => [
                        'url' => 'https://example.test/docs',
                    ],
                ],
            ],
            $cardAction->toArray()
        );
    }

    public function testCardIncludesCardActions(): void
    {
        $card = (new Card())
            ->addCardAction(
                (new CardAction('Open docs'))
                    ->setOnClick(new OnClick(new OpenLink('https://example.test/docs')))
            );

        self::assertSame(
            [
                'sections' => [],
                'cardActions' => [
                    [
                        'actionLabel' => 'Open docs',
                        'onClick' => [
                            'openLink' => [
                                'url' => 'https://example.test/docs',
                            ],
                        ],
                    ],
                ],
            ],
            $card->toArray()
        );
    }
}
