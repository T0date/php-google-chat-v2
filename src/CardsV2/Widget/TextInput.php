<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

use T0date\GoogleChat\CardsV2\Action\Action;
use T0date\GoogleChat\CardsV2\Widget\TextInput\TextInputType;

class TextInput implements WidgetInterface
{
    private ?string $label = null;
    private ?string $hintText = null;
    private ?string $value = null;
    private ?TextInputType $type = null;
    private ?Action $onChangeAction = null;
    private ?Suggestions $initialSuggestions = null;

    public function __construct(private readonly string $name)
    {
    }

    public function widgetKey(): string
    {
        return 'textInput';
    }

    public function setLabel(?string $label): self
    {
        $this->label = $label;

        return $this;
    }

    public function setHintText(?string $hintText): self
    {
        $this->hintText = $hintText;

        return $this;
    }

    public function setValue(?string $value): self
    {
        $this->value = $value;

        return $this;
    }

    public function setType(?TextInputType $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function setOnChangeAction(?Action $onChangeAction): self
    {
        $this->onChangeAction = $onChangeAction;

        return $this;
    }

    public function setInitialSuggestions(?Suggestions $initialSuggestions): self
    {
        $this->initialSuggestions = $initialSuggestions;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
            'name' => $this->name,
        ];

        if ($this->label !== null && $this->label !== '') {
            $payload['label'] = $this->label;
        }

        if ($this->hintText !== null && $this->hintText !== '') {
            $payload['hintText'] = $this->hintText;
        }

        if ($this->value !== null && $this->value !== '') {
            $payload['value'] = $this->value;
        }

        if ($this->type !== null) {
            $payload['type'] = $this->type->value;
        }

        if ($this->onChangeAction !== null) {
            $payload['onChangeAction'] = $this->onChangeAction->toArray();
        }

        if ($this->initialSuggestions !== null) {
            $payload['initialSuggestions'] = $this->initialSuggestions->toArray();
        }

        return $payload;
    }
}
