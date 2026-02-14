<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

class Suggestions
{
    /**
     * @var array<int, SuggestionItem>
     */
    private array $items = [];

    public function addItem(SuggestionItem $item): self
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
                static fn (SuggestionItem $item): array => $item->toArray(),
                $this->items
            ),
        ];
    }
}
