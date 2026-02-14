<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

interface WidgetInterface
{
    public function widgetKey(): string;

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array;
}
