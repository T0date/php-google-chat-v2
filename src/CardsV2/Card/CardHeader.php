<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Card;

class CardHeader
{
    private ?string $subtitle = null;
    private ?string $imageUrl = null;
    private ?CardHeaderImageType $imageType = null;
    private ?string $imageAltText = null;

    public function __construct(private readonly string $title)
    {
    }

    public function setSubtitle(?string $subtitle): self
    {
        $this->subtitle = $subtitle;

        return $this;
    }

    public function setImageUrl(?string $imageUrl): self
    {
        $this->imageUrl = $imageUrl;

        return $this;
    }

    public function setImageType(?CardHeaderImageType $imageType): self
    {
        $this->imageType = $imageType;

        return $this;
    }

    public function setImageAltText(?string $imageAltText): self
    {
        $this->imageAltText = $imageAltText;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
            'title' => $this->title,
        ];

        if ($this->subtitle !== null && $this->subtitle !== '') {
            $payload['subtitle'] = $this->subtitle;
        }

        if ($this->imageUrl !== null && $this->imageUrl !== '') {
            $payload['imageUrl'] = $this->imageUrl;
        }

        if ($this->imageType !== null) {
            $payload['imageType'] = $this->imageType->value;
        }

        if ($this->imageAltText !== null && $this->imageAltText !== '') {
            $payload['imageAltText'] = $this->imageAltText;
        }

        return $payload;
    }
}
