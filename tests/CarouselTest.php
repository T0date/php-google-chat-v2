<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Action\OnClick;
use T0date\GoogleChat\CardsV2\Action\OpenLink;
use T0date\GoogleChat\CardsV2\Widget\Button;
use T0date\GoogleChat\CardsV2\Widget\ButtonList;
use T0date\GoogleChat\CardsV2\Widget\Carousel;
use T0date\GoogleChat\CardsV2\Widget\CarouselCard;
use T0date\GoogleChat\CardsV2\Widget\TextParagraph;

class CarouselTest extends TestCase
{
    public function testCarouselToArray(): void
    {
        $card = (new CarouselCard())
            ->addWidget(new TextParagraph('Card body'))
            ->addFooterWidget((new ButtonList())->addButton(
                (new Button('Open'))->setOnClick(new OnClick(new OpenLink('https://example.test/open')))
            ));

        $carousel = (new Carousel())->addCard($card);

        self::assertSame('carousel', $carousel->widgetKey());
        self::assertSame(
            [
                'carouselCards' => [
                    [
                        'widgets' => [
                            [
                                'textParagraph' => [
                                    'text' => 'Card body',
                                ],
                            ],
                        ],
                        'footerWidgets' => [
                            [
                                'buttonList' => [
                                    'buttons' => [
                                        [
                                            'text' => 'Open',
                                            'onClick' => [
                                                'openLink' => [
                                                    'url' => 'https://example.test/open',
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            $carousel->toArray()
        );
    }
}
