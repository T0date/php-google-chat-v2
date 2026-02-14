<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

class SuggestionItem
{
    public function __construct(private readonly string $text)
    {
    }

    /**
     * @return array{text: string}
     */
    public function toArray(): array
    {
        return [
            'text' => $this->text,
        ];
    }
}
