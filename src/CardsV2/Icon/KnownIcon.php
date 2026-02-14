<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Icon;

class KnownIcon extends Icon
{
    public function __construct(private readonly KnownIconType $type)
    {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->withCommonFields([
            'knownIcon' => $this->type->value,
        ]);
    }
}
