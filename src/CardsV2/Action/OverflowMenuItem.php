<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Action;

use T0date\GoogleChat\CardsV2\Icon\Icon;

class OverflowMenuItem
{
    private ?Icon $startIcon = null;
    private ?OnClick $onClick = null;
    private ?bool $disabled = null;

    public function __construct(private readonly string $text)
    {
    }

    public function setStartIcon(?Icon $startIcon): self
    {
        $this->startIcon = $startIcon;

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

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
            'text' => $this->text,
        ];

        if ($this->startIcon !== null) {
            $payload['startIcon'] = $this->startIcon->toArray();
        }

        if ($this->onClick !== null) {
            $payload['onClick'] = $this->onClick->toArray();
        }

        if ($this->disabled !== null) {
            $payload['disabled'] = $this->disabled;
        }

        return $payload;
    }
}
