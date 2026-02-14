<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget\DecoratedText\Control;

use T0date\GoogleChat\CardsV2\Widget\Button;

class DecoratedTextButtonControl extends DecoratedTextControl
{
    public function __construct(private readonly Button $button)
    {
    }

    /**
     * @return array{button: array<string, mixed>}
     */
    public function toArray(): array
    {
        return [
            'button' => $this->button->toArray(),
        ];
    }
}
