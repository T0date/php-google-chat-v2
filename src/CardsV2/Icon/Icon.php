<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Icon;

abstract class Icon
{
    private ?string $altText = null;
    private ?ImageType $imageType = null;

    public function setAltText(?string $altText): static
    {
        $this->altText = $altText;

        return $this;
    }

    public function setImageType(?ImageType $imageType): static
    {
        $this->imageType = $imageType;

        return $this;
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    final protected function withCommonFields(array $payload): array
    {
        if ($this->altText !== null && $this->altText !== '') {
            $payload['altText'] = $this->altText;
        }

        if ($this->imageType !== null) {
            $payload['imageType'] = $this->imageType->value;
        }

        return $payload;
    }

    /**
     * Converts icon settings into Google Chat API icon payload.
     *
     * @return array<string, mixed>
     */
    abstract public function toArray(): array;
}
