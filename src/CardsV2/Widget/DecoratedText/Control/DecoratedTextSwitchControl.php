<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget\DecoratedText\Control;

use T0date\GoogleChat\CardsV2\Widget\DecoratedText\SwitchControl;

class DecoratedTextSwitchControl extends DecoratedTextControl
{
    public function __construct(private readonly SwitchControl $switchControl)
    {
    }

    /**
     * @return array{switchControl: array<string, mixed>}
     */
    public function toArray(): array
    {
        return [
            'switchControl' => $this->switchControl->toArray(),
        ];
    }
}
