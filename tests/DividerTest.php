<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use stdClass;
use T0date\GoogleChat\CardsV2\Card\Section;
use T0date\GoogleChat\CardsV2\Widget\Divider;

class DividerTest extends TestCase
{
    public function testDividerToArray(): void
    {
        $divider = new Divider();

        self::assertSame('divider', $divider->widgetKey());
        self::assertSame([], $divider->toArray());
    }

    public function testDividerIsSerializedAsEmptyObjectInSection(): void
    {
        $section = (new Section())
            ->addWidget(new Divider());

        self::assertEquals(
            [
                'widgets' => [
                    [
                        'divider' => new stdClass(),
                    ],
                ],
            ],
            $section->toArray()
        );
    }
}
