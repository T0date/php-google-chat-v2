<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

class Divider implements WidgetInterface
{
    public function widgetKey(): string
    {
        return 'divider';
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [];
    }
}
