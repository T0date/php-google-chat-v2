<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2;

use T0date\GoogleChat\CardsV2\Card\Card;

class CardV2
{
    private ?string $cardId = null;

    public function __construct(private readonly Card $card)
    {
    }

    public function setCardId(?string $cardId): self
    {
        $this->cardId = $cardId;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
            'card' => $this->card->toArray(),
        ];

        if ($this->cardId !== null && $this->cardId !== '') {
            $payload['cardId'] = $this->cardId;
        }

        return $payload;
    }
}
