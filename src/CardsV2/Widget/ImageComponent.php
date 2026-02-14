<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

class ImageComponent
{
    private ?string $altText = null;

    public function __construct(private readonly string $imageUri)
    {
    }

    public function setAltText(?string $altText): self
    {
        $this->altText = $altText;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
            'imageUri' => $this->imageUri,
        ];

        if ($this->altText !== null && $this->altText !== '') {
            $payload['altText'] = $this->altText;
        }

        return $payload;
    }
}
