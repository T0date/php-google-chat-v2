<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Action;

class OverflowMenu
{
    /**
     * @var array<int, OverflowMenuItem>
     */
    private array $items = [];

    public function addItem(OverflowMenuItem $item): self
    {
        $this->items[] = $item;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'items' => array_map(
                static fn (OverflowMenuItem $item): array => $item->toArray(),
                $this->items
            ),
        ];
    }
}
