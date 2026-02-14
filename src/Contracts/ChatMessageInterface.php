<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Contracts;

interface ChatMessageInterface
{
    /**
     * Converts message fields into Google Chat API payload.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array;
}
