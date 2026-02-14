<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Card\HorizontalAlignment;
use T0date\GoogleChat\CardsV2\Widget\Column;
use T0date\GoogleChat\CardsV2\Widget\Columns;
use T0date\GoogleChat\CardsV2\Widget\Columns\HorizontalSizeStyle;
use T0date\GoogleChat\CardsV2\Widget\Columns\VerticalAlignment;
use T0date\GoogleChat\CardsV2\Widget\TextParagraph;

class ColumnsTest extends TestCase
{
    public function testColumnsToArray(): void
    {
        $column = (new Column())
            ->setHorizontalSizeStyle(HorizontalSizeStyle::FILL_AVAILABLE_SPACE)
            ->setHorizontalAlignment(HorizontalAlignment::CENTER)
            ->setVerticalAlignment(VerticalAlignment::TOP)
            ->addWidget(new TextParagraph('Left column'));

        $columns = (new Columns())->addColumnItem($column);

        self::assertSame('columns', $columns->widgetKey());
        self::assertSame(
            [
                'columnItems' => [
                    [
                        'horizontalSizeStyle' => 'FILL_AVAILABLE_SPACE',
                        'horizontalAlignment' => 'CENTER',
                        'verticalAlignment' => 'TOP',
                        'widgets' => [
                            [
                                'textParagraph' => [
                                    'text' => 'Left column',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            $columns->toArray()
        );
    }
}
