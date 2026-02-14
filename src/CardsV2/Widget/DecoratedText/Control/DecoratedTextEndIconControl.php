<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget\DecoratedText\Control;

use T0date\GoogleChat\CardsV2\Icon\Icon;

class DecoratedTextEndIconControl extends DecoratedTextControl
{
    public function __construct(private readonly Icon $icon)
    {
    }

    /**
     * @return array{endIcon: array<string, mixed>}
     */
    public function toArray(): array
    {
        return [
            'endIcon' => $this->icon->toArray(),
        ];
    }
}
