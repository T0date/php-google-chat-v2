<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

use T0date\GoogleChat\CardsV2\Action\Action;
use T0date\GoogleChat\CardsV2\Widget\SelectionInput\SelectionType;

class SelectionInput implements WidgetInterface
{
    /**
     * @var array<int, SelectionItem>
     */
    private array $items = [];
    private ?Action $onChangeAction = null;
    private ?int $multiSelectMinQueryLength = null;
    private ?int $multiSelectMaxSelectedItems = null;
    private ?string $hintText = null;

    public function __construct(
        private readonly string $name,
        private readonly string $label,
        private readonly SelectionType $type,
    ) {
    }

    public function widgetKey(): string
    {
        return 'selectionInput';
    }

    public function addItem(SelectionItem $item): self
    {
        $this->items[] = $item;

        return $this;
    }

    public function setOnChangeAction(?Action $onChangeAction): self
    {
        $this->onChangeAction = $onChangeAction;

        return $this;
    }

    public function setMultiSelectMinQueryLength(?int $multiSelectMinQueryLength): self
    {
        $this->multiSelectMinQueryLength = $multiSelectMinQueryLength;

        return $this;
    }

    public function setMultiSelectMaxSelectedItems(?int $multiSelectMaxSelectedItems): self
    {
        $this->multiSelectMaxSelectedItems = $multiSelectMaxSelectedItems;

        return $this;
    }

    public function setHintText(?string $hintText): self
    {
        $this->hintText = $hintText;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
            'name' => $this->name,
            'label' => $this->label,
            'type' => $this->type->value,
        ];

        if ($this->items !== []) {
            $payload['items'] = array_map(
                static fn (SelectionItem $item): array => $item->toArray(),
                $this->items
            );
        }

        if ($this->onChangeAction !== null) {
            $payload['onChangeAction'] = $this->onChangeAction->toArray();
        }

        if ($this->multiSelectMinQueryLength !== null) {
            $payload['multiSelectMinQueryLength'] = $this->multiSelectMinQueryLength;
        }

        if ($this->multiSelectMaxSelectedItems !== null) {
            $payload['multiSelectMaxSelectedItems'] = $this->multiSelectMaxSelectedItems;
        }

        if ($this->hintText !== null && $this->hintText !== '') {
            $payload['hintText'] = $this->hintText;
        }

        return $payload;
    }
}
