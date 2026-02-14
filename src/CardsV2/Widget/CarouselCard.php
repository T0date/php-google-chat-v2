<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

class CarouselCard
{
    /**
     * @var array<int, WidgetInterface>
     */
    private array $widgets = [];

    /**
     * @var array<int, WidgetInterface>
     */
    private array $footerWidgets = [];

    public function addWidget(WidgetInterface $widget): self
    {
        $this->widgets[] = $widget;

        return $this;
    }

    public function addFooterWidget(WidgetInterface $widget): self
    {
        $this->footerWidgets[] = $widget;

        return $this;
    }

    public function addFooterButton(Button $button): self
    {
        $buttonList = (new ButtonList())
            ->addButton($button);

        $this->footerWidgets[] = $buttonList;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [];

        if ($this->widgets !== []) {
            $payload['widgets'] = array_map(
                static fn (WidgetInterface $widget): array => [
                    $widget->widgetKey() => $widget->toArray(),
                ],
                $this->widgets
            );
        }

        if ($this->footerWidgets !== []) {
            $payload['footerWidgets'] = array_map(
                static fn (WidgetInterface $widget): array => [
                    $widget->widgetKey() => $widget->toArray(),
                ],
                $this->footerWidgets
            );
        }

        return $payload;
    }
}
