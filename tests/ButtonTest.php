<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Action\OnClick;
use T0date\GoogleChat\CardsV2\Action\OpenLink;
use T0date\GoogleChat\CardsV2\Icon\MaterialIcon;
use T0date\GoogleChat\CardsV2\Widget\Button;
use T0date\GoogleChat\CardsV2\Widget\Button\ButtonType;
use T0date\GoogleChat\CardsV2\Widget\Color;

class ButtonTest extends TestCase
{
    /**
     * Verifies Button serializes supported fields.
     */
    public function testButtonToArray(): void
    {
        $button = (new Button('Open'))
            ->setOnClick(new OnClick(new OpenLink('https://example.test')))
            ->setIcon(new MaterialIcon('open_in_new'))
            ->setType(ButtonType::FILLED_TONAL)
            ->setColor(new Color(0.1, 0.2, 0.3, 0.4))
            ->setDisabled(false)
            ->setAltText('Open site');

        self::assertSame(
            [
                'text' => 'Open',
                'onClick' => [
                    'openLink' => [
                        'url' => 'https://example.test',
                    ],
                ],
                'icon' => [
                    'materialIcon' => [
                        'name' => 'open_in_new',
                    ],
                ],
                'type' => 'FILLED_TONAL',
                'color' => [
                    'red' => 0.1,
                    'green' => 0.2,
                    'blue' => 0.3,
                    'alpha' => 0.4,
                ],
                'disabled' => false,
                'altText' => 'Open site',
            ],
            $button->toArray()
        );
    }
}
