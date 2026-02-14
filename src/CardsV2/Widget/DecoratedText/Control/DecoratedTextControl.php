<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget\DecoratedText\Control;

abstract class DecoratedTextControl
{
    /**
     * @return array<string, mixed>
     */
    abstract public function toArray(): array;
}
