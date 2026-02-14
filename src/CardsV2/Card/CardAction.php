<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Card;

use T0date\GoogleChat\CardsV2\Action\OnClick;

class CardAction
{
    private ?OnClick $onClick = null;

    public function __construct(private readonly string $actionLabel)
    {
    }

    public function setOnClick(?OnClick $onClick): self
    {
        $this->onClick = $onClick;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
            'actionLabel' => $this->actionLabel,
        ];

        if ($this->onClick !== null) {
            $payload['onClick'] = $this->onClick->toArray();
        }

        return $payload;
    }
}
