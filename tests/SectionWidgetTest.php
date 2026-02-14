<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Card\DividerStyle;
use T0date\GoogleChat\CardsV2\Card\HorizontalAlignment;
use T0date\GoogleChat\CardsV2\Card\Section;
use T0date\GoogleChat\CardsV2\Card\SectionWidget;
use T0date\GoogleChat\CardsV2\Widget\TextParagraph;

class SectionWidgetTest extends TestCase
{
    public function testSectionWidgetWithCommonFieldsToArray(): void
    {
        $section = (new Section())
            ->addSectionWidget(
                (new SectionWidget(new TextParagraph('hello')))
                    ->setHorizontalAlignment(HorizontalAlignment::CENTER)
                    ->setId('widget-1')
                    ->setVisibility(['state' => 'VISIBLE'])
                    ->addEventAction(['type' => 'CLICK'])
                    ->setDividerStyle(DividerStyle::SOLID_DIVIDER)
            );

        self::assertSame(
            [
                'widgets' => [
                    [
                        'textParagraph' => [
                            'text' => 'hello',
                        ],
                        'horizontalAlignment' => 'CENTER',
                        'id' => 'widget-1',
                        'visibility' => [
                            'state' => 'VISIBLE',
                        ],
                        'eventActions' => [
                            [
                                'type' => 'CLICK',
                            ],
                        ],
                        'dividerStyle' => 'SOLID_DIVIDER',
                    ],
                ],
            ],
            $section->toArray()
        );
    }
}
