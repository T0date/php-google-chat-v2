<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Action\OnClick;
use T0date\GoogleChat\CardsV2\Action\OpenLink;
use T0date\GoogleChat\CardsV2\Icon\KnownIcon;
use T0date\GoogleChat\CardsV2\Icon\KnownIconType;
use T0date\GoogleChat\CardsV2\Widget\Chip;
use T0date\GoogleChat\CardsV2\Widget\ChipList;
use T0date\GoogleChat\CardsV2\Widget\ChipList\Layout;

class ChipListTest extends TestCase
{
    public function testChipListToArray(): void
    {
        $chip = (new Chip('Details'))
            ->setIcon(new KnownIcon(KnownIconType::DESCRIPTION))
            ->setOnClick(new OnClick(new OpenLink('https://example.test/details')))
            ->setDisabled(false)
            ->setAltText('Details chip');

        $chipList = (new ChipList())
            ->addChip($chip)
            ->setLayout(Layout::WRAPPED);

        self::assertSame('chipList', $chipList->widgetKey());
        self::assertSame(
            [
                'chips' => [
                    [
                        'icon' => [
                            'knownIcon' => 'DESCRIPTION',
                        ],
                        'label' => 'Details',
                        'onClick' => [
                            'openLink' => [
                                'url' => 'https://example.test/details',
                            ],
                        ],
                        'disabled' => false,
                        'altText' => 'Details chip',
                    ],
                ],
                'layout' => 'WRAPPED',
            ],
            $chipList->toArray()
        );
    }
}
