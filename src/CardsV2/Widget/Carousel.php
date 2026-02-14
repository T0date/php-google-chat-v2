<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

class Carousel implements WidgetInterface
{
    /**
     * @var array<int, CarouselCard>
     */
    private array $cards = [];

    public function widgetKey(): string
    {
        return 'carousel';
    }

    public function addCard(CarouselCard $card): self
    {
        $this->cards[] = $card;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'carouselCards' => array_map(
                static fn (CarouselCard $card): array => $card->toArray(),
                $this->cards
            ),
        ];
    }
}
