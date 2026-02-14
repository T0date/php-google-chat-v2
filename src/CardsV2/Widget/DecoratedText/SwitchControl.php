<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget\DecoratedText;

class SwitchControl
{
    private ?bool $selected = null;
    /** @var array<string, mixed>|null */
    private ?array $onChangeAction = null;
    private ?string $value = null;

    public function __construct(
        private readonly string $name,
        private readonly ControlType $controlType,
    ) {
    }

    public function setSelected(?bool $selected): self
    {
        $this->selected = $selected;

        return $this;
    }

    /**
     * @param array<string, mixed>|null $onChangeAction
     */
    public function setOnChangeAction(?array $onChangeAction): self
    {
        $this->onChangeAction = $onChangeAction;

        return $this;
    }

    public function setValue(?string $value): self
    {
        $this->value = $value;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
            'name' => $this->name,
            'controlType' => $this->controlType->value,
        ];

        if ($this->selected !== null) {
            $payload['selected'] = $this->selected;
        }

        if ($this->onChangeAction !== null && $this->onChangeAction !== []) {
            $payload['onChangeAction'] = $this->onChangeAction;
        }

        if ($this->value !== null && $this->value !== '') {
            $payload['value'] = $this->value;
        }

        return $payload;
    }
}
