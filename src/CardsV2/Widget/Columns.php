<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

class Columns implements WidgetInterface
{
    /**
     * @var array<int, Column>
     */
    private array $columnItems = [];

    public function widgetKey(): string
    {
        return 'columns';
    }

    public function addColumnItem(Column $column): self
    {
        $this->columnItems[] = $column;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [];

        if ($this->columnItems !== []) {
            $payload['columnItems'] = array_map(
                static fn (Column $column): array => $column->toArray(),
                $this->columnItems
            );
        }

        return $payload;
    }
}
