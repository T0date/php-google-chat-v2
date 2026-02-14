<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

use T0date\GoogleChat\CardsV2\Action\OnClick;
use T0date\GoogleChat\CardsV2\Icon\Icon;

class Chip
{
    private ?Icon $icon = null;
    private ?OnClick $onClick = null;
    private ?bool $disabled = null;
    private ?string $altText = null;

    public function __construct(private readonly ?string $label = null)
    {
    }

    public function setIcon(?Icon $icon): self
    {
        $this->icon = $icon;

        return $this;
    }

    public function setOnClick(?OnClick $onClick): self
    {
        $this->onClick = $onClick;

        return $this;
    }

    public function setDisabled(?bool $disabled): self
    {
        $this->disabled = $disabled;

        return $this;
    }

    public function setAltText(?string $altText): self
    {
        $this->altText = $altText;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [];

        if ($this->icon !== null) {
            $payload['icon'] = $this->icon->toArray();
        }

        if ($this->label !== null && $this->label !== '') {
            $payload['label'] = $this->label;
        }

        if ($this->onClick !== null) {
            $payload['onClick'] = $this->onClick->toArray();
        }

        if ($this->disabled !== null) {
            $payload['disabled'] = $this->disabled;
        }

        if ($this->altText !== null && $this->altText !== '') {
            $payload['altText'] = $this->altText;
        }

        return $payload;
    }
}
