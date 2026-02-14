<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Action;

class ActionParameter
{
    public function __construct(
        private readonly string $key,
        private readonly string $value,
    ) {
    }

    /**
     * @return array{key: string, value: string}
     */
    public function toArray(): array
    {
        return [
            'key' => $this->key,
            'value' => $this->value,
        ];
    }
}
