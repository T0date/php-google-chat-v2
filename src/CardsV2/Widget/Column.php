<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

use T0date\GoogleChat\CardsV2\Card\HorizontalAlignment;
use T0date\GoogleChat\CardsV2\Widget\Columns\HorizontalSizeStyle;
use T0date\GoogleChat\CardsV2\Widget\Columns\VerticalAlignment;

class Column
{
    private ?HorizontalSizeStyle $horizontalSizeStyle = null;
    private ?HorizontalAlignment $horizontalAlignment = null;
    private ?VerticalAlignment $verticalAlignment = null;

    /**
     * @var array<int, WidgetInterface>
     */
    private array $widgets = [];

    public function setHorizontalSizeStyle(?HorizontalSizeStyle $horizontalSizeStyle): self
    {
        $this->horizontalSizeStyle = $horizontalSizeStyle;

        return $this;
    }

    public function setHorizontalAlignment(?HorizontalAlignment $horizontalAlignment): self
    {
        $this->horizontalAlignment = $horizontalAlignment;

        return $this;
    }

    public function setVerticalAlignment(?VerticalAlignment $verticalAlignment): self
    {
        $this->verticalAlignment = $verticalAlignment;

        return $this;
    }

    public function addWidget(WidgetInterface $widget): self
    {
        $this->widgets[] = $widget;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [];

        if ($this->horizontalSizeStyle !== null) {
            $payload['horizontalSizeStyle'] = $this->horizontalSizeStyle->value;
        }

        if ($this->horizontalAlignment !== null) {
            $payload['horizontalAlignment'] = $this->horizontalAlignment->value;
        }

        if ($this->verticalAlignment !== null) {
            $payload['verticalAlignment'] = $this->verticalAlignment->value;
        }

        if ($this->widgets !== []) {
            $payload['widgets'] = array_map(
                static fn (WidgetInterface $widget): array => [
                    $widget->widgetKey() => $widget->toArray(),
                ],
                $this->widgets
            );
        }

        return $payload;
    }
}
