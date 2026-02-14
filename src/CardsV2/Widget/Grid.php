<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

use T0date\GoogleChat\CardsV2\Action\OnClick;

class Grid implements WidgetInterface
{
    /**
     * @var array<int, GridItem>
     */
    private array $items = [];
    private ?string $title = null;
    private ?int $columnCount = null;
    private ?OnClick $onClick = null;

    public function widgetKey(): string
    {
        return 'grid';
    }

    public function setTitle(?string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function addItem(GridItem $item): self
    {
        $this->items[] = $item;

        return $this;
    }

    public function setColumnCount(?int $columnCount): self
    {
        $this->columnCount = $columnCount;

        return $this;
    }

    public function setOnClick(?OnClick $onClick): self
    {
        $this->onClick = $onClick;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [];

        if ($this->title !== null && $this->title !== '') {
            $payload['title'] = $this->title;
        }

        if ($this->items !== []) {
            $payload['items'] = array_map(
                static fn (GridItem $item): array => $item->toArray(),
                $this->items
            );
        }

        if ($this->columnCount !== null) {
            $payload['columnCount'] = $this->columnCount;
        }

        if ($this->onClick !== null) {
            $payload['onClick'] = $this->onClick->toArray();
        }

        return $payload;
    }
}
