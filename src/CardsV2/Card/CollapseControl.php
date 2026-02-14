<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Card;

use T0date\GoogleChat\CardsV2\Widget\Button;

class CollapseControl
{
    private ?Button $expandButton = null;
    private ?Button $collapseButton = null;
    private ?HorizontalAlignment $horizontalAlignment = null;

    public function setExpandButton(?Button $expandButton): self
    {
        $this->expandButton = $expandButton;

        return $this;
    }

    public function setCollapseButton(?Button $collapseButton): self
    {
        $this->collapseButton = $collapseButton;

        return $this;
    }

    public function setHorizontalAlignment(?HorizontalAlignment $horizontalAlignment): self
    {
        $this->horizontalAlignment = $horizontalAlignment;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [];

        if ($this->expandButton !== null) {
            $payload['expandButton'] = $this->expandButton->toArray();
        }

        if ($this->collapseButton !== null) {
            $payload['collapseButton'] = $this->collapseButton->toArray();
        }

        if ($this->horizontalAlignment !== null) {
            $payload['horizontalAlignment'] = $this->horizontalAlignment->value;
        }

        return $payload;
    }
}
