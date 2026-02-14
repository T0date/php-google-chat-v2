<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Card;

use InvalidArgumentException;
use T0date\GoogleChat\CardsV2\Widget\Button;

class FixedFooter
{
    private ?Button $primaryButton = null;
    private ?Button $secondaryButton = null;

    public function setPrimaryButton(?Button $primaryButton): self
    {
        $this->primaryButton = $primaryButton;

        return $this;
    }

    public function setSecondaryButton(?Button $secondaryButton): self
    {
        $this->secondaryButton = $secondaryButton;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        if ($this->secondaryButton !== null && $this->primaryButton === null) {
            throw new InvalidArgumentException(
                'If secondaryButton is set, primaryButton must also be set.'
            );
        }

        $payload = [];

        if ($this->primaryButton !== null) {
            $payload['primaryButton'] = $this->primaryButton->toArray();
        }

        if ($this->secondaryButton !== null) {
            $payload['secondaryButton'] = $this->secondaryButton->toArray();
        }

        return $payload;
    }
}
