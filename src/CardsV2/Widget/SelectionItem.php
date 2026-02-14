<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

class SelectionItem
{
    private ?bool $selected = null;
    private ?string $bottomText = null;
    private ?string $startIconUri = null;

    public function __construct(
        private readonly string $text,
        private readonly string $value,
    ) {
    }

    public function setSelected(?bool $selected): self
    {
        $this->selected = $selected;

        return $this;
    }

    public function setBottomText(?string $bottomText): self
    {
        $this->bottomText = $bottomText;

        return $this;
    }

    public function setStartIconUri(?string $startIconUri): self
    {
        $this->startIconUri = $startIconUri;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
            'text' => $this->text,
            'value' => $this->value,
        ];

        if ($this->selected !== null) {
            $payload['selected'] = $this->selected;
        }

        if ($this->bottomText !== null && $this->bottomText !== '') {
            $payload['bottomText'] = $this->bottomText;
        }

        if ($this->startIconUri !== null && $this->startIconUri !== '') {
            $payload['startIconUri'] = $this->startIconUri;
        }

        return $payload;
    }
}
