<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

class TextParagraph implements WidgetInterface
{
    public function __construct(private readonly string $text)
    {
    }

    public function widgetKey(): string
    {
        return 'textParagraph';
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
