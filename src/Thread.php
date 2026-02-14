<?php

declare(strict_types=1);

namespace T0date\GoogleChat;

class Thread
{
    private ?string $threadKey = null;

    public function __construct(private readonly ?string $name = null)
    {
    }

    public function setThreadKey(?string $threadKey): self
    {
        $this->threadKey = $threadKey;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [];

        if ($this->name !== null && $this->name !== '') {
            $payload['name'] = $this->name;
        }

        if ($this->threadKey !== null && $this->threadKey !== '') {
            $payload['threadKey'] = $this->threadKey;
        }

        return $payload;
    }
}
