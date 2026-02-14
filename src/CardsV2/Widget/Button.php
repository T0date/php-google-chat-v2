<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

use T0date\GoogleChat\CardsV2\Action\OnClick;
use T0date\GoogleChat\CardsV2\Icon\Icon;
use T0date\GoogleChat\CardsV2\Widget\Button\ButtonType;

class Button
{
    private ?OnClick $onClick = null;
    private ?Icon $icon = null;
    private ?ButtonType $type = null;
    private ?Color $color = null;
    private ?bool $disabled = null;
    private ?string $altText = null;

    public function __construct(private readonly string $text)
    {
    }

    public function setOnClick(?OnClick $onClick): self
    {
        $this->onClick = $onClick;

        return $this;
    }

    public function setIcon(?Icon $icon): self
    {
        $this->icon = $icon;

        return $this;
    }

    public function setType(?ButtonType $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function setColor(?Color $color): self
    {
        $this->color = $color;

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
        $payload = [
            'text' => $this->text,
        ];

        if ($this->onClick !== null) {
            $payload['onClick'] = $this->onClick->toArray();
        }

        if ($this->icon !== null) {
            $payload['icon'] = $this->icon->toArray();
        }

        if ($this->type !== null) {
            $payload['type'] = $this->type->value;
        }

        if ($this->color !== null) {
            $payload['color'] = $this->color->toArray();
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
