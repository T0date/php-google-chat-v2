<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Icon;

class CustomIcon extends Icon
{
    public function __construct(private readonly string $iconUrl)
    {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->withCommonFields([
            'iconUrl' => $this->iconUrl,
        ]);
    }
}
