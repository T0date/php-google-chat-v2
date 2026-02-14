<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

use InvalidArgumentException;

class Color
{
    public function __construct(
        private readonly float $red,
        private readonly float $green,
        private readonly float $blue,
        private readonly ?float $alpha = null,
    ) {
    }

    public static function fromHex(string $hex, ?float $alpha = null): self
    {
        $normalized = ltrim($hex, '#');

        if (preg_match('/^[0-9a-fA-F]{3}$/', $normalized) === 1) {
            $normalized = sprintf(
                '%s%s%s%s%s%s',
                $normalized[0],
                $normalized[0],
                $normalized[1],
                $normalized[1],
                $normalized[2],
                $normalized[2]
            );
        }

        if (preg_match('/^[0-9a-fA-F]{6}$/', $normalized) !== 1) {
            throw new InvalidArgumentException('Hex color must be in #RGB or #RRGGBB format.');
        }

        return new self(
            hexdec(substr($normalized, 0, 2)) / 255,
            hexdec(substr($normalized, 2, 2)) / 255,
            hexdec(substr($normalized, 4, 2)) / 255,
            $alpha,
        );
    }

    /**
     * @return array{red: float, green: float, blue: float, alpha?: float}
     */
    public function toArray(): array
    {
        $payload = [
            'red' => $this->red,
            'green' => $this->green,
            'blue' => $this->blue,
        ];

        if ($this->alpha !== null) {
            $payload['alpha'] = $this->alpha;
        }

        return $payload;
    }
}
