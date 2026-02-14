<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Card;

use T0date\GoogleChat\CardsV2\Widget\WidgetInterface;

class Section
{
    private ?string $id = null;
    private ?string $header = null;
    private ?bool $collapsible = null;
    private ?int $uncollapsibleWidgetsCount = null;
    private ?CollapseControl $collapseControl = null;

    /**
     * @var array<int, SectionWidget>
     */
    private array $widgets = [];

    public function setId(?string $id): self
    {
        $this->id = $id;

        return $this;
    }

    public function setHeader(?string $header): self
    {
        $this->header = $header;

        return $this;
    }

    public function setCollapsible(?bool $collapsible): self
    {
        $this->collapsible = $collapsible;

        return $this;
    }

    public function setUncollapsibleWidgetsCount(?int $count): self
    {
        $this->uncollapsibleWidgetsCount = $count;

        return $this;
    }

    public function setCollapseControl(?CollapseControl $collapseControl): self
    {
        $this->collapseControl = $collapseControl;

        return $this;
    }

    public function addWidget(WidgetInterface $widget): self
    {
        $this->widgets[] = new SectionWidget($widget);

        return $this;
    }

    public function addSectionWidget(SectionWidget $sectionWidget): self
    {
        $this->widgets[] = $sectionWidget;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [];

        $payload['widgets'] = array_map(
            static fn (SectionWidget $widget): array => $widget->toArray(),
            $this->widgets
        );

        if ($this->header !== null && $this->header !== '') {
            $payload['header'] = $this->header;
        }

        if ($this->id !== null && $this->id !== '') {
            $payload['id'] = $this->id;
        }

        if ($this->collapsible !== null) {
            $payload['collapsible'] = $this->collapsible;
        }

        if ($this->uncollapsibleWidgetsCount !== null) {
            $payload['uncollapsibleWidgetsCount'] = $this->uncollapsibleWidgetsCount;
        }

        if ($this->collapseControl !== null) {
            $payload['collapseControl'] = $this->collapseControl->toArray();
        }

        return $payload;
    }
}
