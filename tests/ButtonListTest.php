<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Action\OnClick;
use T0date\GoogleChat\CardsV2\Action\OpenLink;
use T0date\GoogleChat\CardsV2\Widget\Button;
use T0date\GoogleChat\CardsV2\Widget\ButtonList;

class ButtonListTest extends TestCase
{
    /**
     * Verifies ButtonList serializes button array.
     */
    public function testButtonListToArray(): void
    {
        $buttonList = (new ButtonList())
            ->addButton(
                (new Button('Primary'))
                    ->setOnClick(new OnClick(new OpenLink('https://example.test/primary')))
            )
            ->addButton(
                (new Button('Secondary'))
                    ->setOnClick(new OnClick(new OpenLink('https://example.test/secondary')))
            );

        self::assertSame('buttonList', $buttonList->widgetKey());
        self::assertSame(
            [
                'buttons' => [
                    [
                        'text' => 'Primary',
                        'onClick' => [
                            'openLink' => [
                                'url' => 'https://example.test/primary',
                            ],
                        ],
                    ],
                    [
                        'text' => 'Secondary',
                        'onClick' => [
                            'openLink' => [
                                'url' => 'https://example.test/secondary',
                            ],
                        ],
                    ],
                ],
            ],
            $buttonList->toArray()
        );
    }
}
