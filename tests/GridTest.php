<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Action\OnClick;
use T0date\GoogleChat\CardsV2\Action\OpenLink;
use T0date\GoogleChat\CardsV2\Widget\Grid;
use T0date\GoogleChat\CardsV2\Widget\Grid\GridItemLayout;
use T0date\GoogleChat\CardsV2\Widget\GridItem;
use T0date\GoogleChat\CardsV2\Widget\ImageComponent;

class GridTest extends TestCase
{
    public function testGridToArray(): void
    {
        $item = (new GridItem())
            ->setId('item-1')
            ->setTitle('Item 1')
            ->setSubtitle('subtitle')
            ->setLayout(GridItemLayout::TEXT_BELOW)
            ->setImage((new ImageComponent('https://example.test/grid.png'))->setAltText('grid image'));

        $grid = (new Grid())
            ->setTitle('Grid')
            ->addItem($item)
            ->setColumnCount(2)
            ->setOnClick(new OnClick(new OpenLink('https://example.test/grid')));

        self::assertSame('grid', $grid->widgetKey());
        self::assertSame(
            [
                'title' => 'Grid',
                'items' => [
                    [
                        'id' => 'item-1',
                        'image' => [
                            'imageUri' => 'https://example.test/grid.png',
                            'altText' => 'grid image',
                        ],
                        'title' => 'Item 1',
                        'subtitle' => 'subtitle',
                        'layout' => 'TEXT_BELOW',
                    ],
                ],
                'columnCount' => 2,
                'onClick' => [
                    'openLink' => [
                        'url' => 'https://example.test/grid',
                    ],
                ],
            ],
            $grid->toArray()
        );
    }
}
