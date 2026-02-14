<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

use T0date\GoogleChat\CardsV2\Widget\ChipList\Layout;

class ChipList implements WidgetInterface
{
    /**
     * @var array<int, Chip>
     */
    private array $chips = [];
    private ?Layout $layout = null;

    public function widgetKey(): string
    {
        return 'chipList';
    }

    public function addChip(Chip $chip): self
    {
        $this->chips[] = $chip;

        return $this;
    }

    public function setLayout(?Layout $layout): self
    {
        $this->layout = $layout;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [];

        if ($this->chips !== []) {
            $payload['chips'] = array_map(
                static fn (Chip $chip): array => $chip->toArray(),
                $this->chips
            );
        }

        if ($this->layout !== null) {
            $payload['layout'] = $this->layout->value;
        }

        return $payload;
    }
}
