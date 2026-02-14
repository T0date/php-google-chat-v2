<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Widget\DecoratedText;
use T0date\GoogleChat\CardsV2\Widget\TextParagraph;
use T0date\GoogleChat\CardsV2\Widget\WidgetInterface;

class WidgetInterfaceTest extends TestCase
{
    /**
     * Verifies widget classes implement WidgetInterface.
     */
    public function testWidgetClassesImplementInterface(): void
    {
        $decoratedText = new DecoratedText('sample');
        $textParagraph = new TextParagraph('sample');

        self::assertInstanceOf(WidgetInterface::class, $decoratedText);
        self::assertInstanceOf(WidgetInterface::class, $textParagraph);
        self::assertSame('decoratedText', $decoratedText->widgetKey());
        self::assertSame('textParagraph', $textParagraph->widgetKey());
    }
}
