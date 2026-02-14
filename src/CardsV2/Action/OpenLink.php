<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Action;

class OpenLink
{
    private ?OpenAs $openAs = null;
    private ?OnClose $onClose = null;

    public function __construct(private readonly string $url)
    {
    }

    public function setOpenAs(?OpenAs $openAs): self
    {
        $this->openAs = $openAs;

        return $this;
    }

    public function setOnClose(?OnClose $onClose): self
    {
        $this->onClose = $onClose;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
            'url' => $this->url,
        ];

        if ($this->openAs !== null) {
            $payload['openAs'] = $this->openAs->value;
        }

        if ($this->onClose !== null) {
            $payload['onClose'] = $this->onClose->value;
        }

        return $payload;
    }
}
