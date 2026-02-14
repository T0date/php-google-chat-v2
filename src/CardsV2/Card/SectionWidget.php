<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Card;

use stdClass;
use T0date\GoogleChat\CardsV2\Widget\WidgetInterface;

class SectionWidget
{
    private ?HorizontalAlignment $horizontalAlignment = null;
    private ?string $id = null;
    /**
     * @var array<string, mixed>|null
     */
    private ?array $visibility = null;
    /**
     * @var array<int, array<string, mixed>>
     */
    private array $eventActions = [];
    private ?DividerStyle $dividerStyle = null;

    public function __construct(private readonly WidgetInterface $widget)
    {
    }

    public function setHorizontalAlignment(?HorizontalAlignment $horizontalAlignment): self
    {
        $this->horizontalAlignment = $horizontalAlignment;

        return $this;
    }

    public function setId(?string $id): self
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @param array<string, mixed>|null $visibility
     */
    public function setVisibility(?array $visibility): self
    {
        $this->visibility = $visibility;

        return $this;
    }

    /**
     * @param array<string, mixed> $eventAction
     */
    public function addEventAction(array $eventAction): self
    {
        $this->eventActions[] = $eventAction;

        return $this;
    }

    public function setDividerStyle(?DividerStyle $dividerStyle): self
    {
        $this->dividerStyle = $dividerStyle;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $widgetKey = $this->widget->widgetKey();
        $widgetPayload = $this->widget->toArray();

        // Google Chat expects divider payload as an empty object ({}) rather than an empty array ([]).
        if ($widgetKey === 'divider' && $widgetPayload === []) {
            $widgetPayload = new stdClass();
        }

        $payload = [
            $widgetKey => $widgetPayload,
        ];

        if ($this->horizontalAlignment !== null) {
            $payload['horizontalAlignment'] = $this->horizontalAlignment->value;
        }

        if ($this->id !== null && $this->id !== '') {
            $payload['id'] = $this->id;
        }

        if ($this->visibility !== null) {
            $payload['visibility'] = $this->visibility;
        }

        if ($this->eventActions !== []) {
            $payload['eventActions'] = $this->eventActions;
        }

        if ($this->dividerStyle !== null) {
            $payload['dividerStyle'] = $this->dividerStyle->value;
        }

        return $payload;
    }
}
