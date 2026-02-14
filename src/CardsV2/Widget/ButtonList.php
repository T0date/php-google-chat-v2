<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

class ButtonList implements WidgetInterface
{
    /**
     * @var array<int, Button>
     */
    private array $buttons = [];

    public function widgetKey(): string
    {
        return 'buttonList';
    }

    public function addButton(Button $button): self
    {
        $this->buttons[] = $button;

        return $this;
    }

    /**
     * @return array{buttons: array<int, array<string, mixed>>}
     */
    public function toArray(): array
    {
        return [
            'buttons' => array_map(
                static fn (Button $button): array => $button->toArray(),
                $this->buttons
            ),
        ];
    }
}
