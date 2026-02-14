<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Widget\Color;

class ColorTest extends TestCase
{
    /**
     * Verifies Color::fromHex serializes RGB values.
     */
    public function testColorFromHexToArray(): void
    {
        $color = Color::fromHex('#1a66e6', 0.5);
        $actual = $color->toArray();

        self::assertEquals(0x1a / 255, $actual['red']);
        self::assertEquals(0x66 / 255, $actual['green']);
        self::assertEquals(0xe6 / 255, $actual['blue']);
        self::assertEquals(0.5, $actual['alpha'] ?? null);
    }

    /**
     * Verifies Color::fromHex supports shorthand format.
     */
    public function testColorFromShortHexToArray(): void
    {
        $color = Color::fromHex('#abc');
        $actual = $color->toArray();

        self::assertEquals(0xaa / 255, $actual['red']);
        self::assertEquals(0xbb / 255, $actual['green']);
        self::assertEquals(0xcc / 255, $actual['blue']);
        self::assertArrayNotHasKey('alpha', $actual);
    }

    /**
     * Verifies invalid hex format throws InvalidArgumentException.
     */
    public function testColorFromHexThrowsOnInvalidFormat(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Color::fromHex('invalid');
    }
}
