<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

use T0date\GoogleChat\CardsV2\Action\OnClick;

class Image implements WidgetInterface
{
    private ?string $altText = null;
    private ?OnClick $onClick = null;

    public function __construct(private readonly string $imageUrl)
    {
    }

    public function widgetKey(): string
    {
        return 'image';
    }

    public function setAltText(?string $altText): self
    {
        $this->altText = $altText;

        return $this;
    }

    public function setOnClick(?OnClick $onClick): self
    {
        $this->onClick = $onClick;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
            'imageUrl' => $this->imageUrl,
        ];

        if ($this->altText !== null && $this->altText !== '') {
            $payload['altText'] = $this->altText;
        }

        if ($this->onClick !== null) {
            $payload['onClick'] = $this->onClick->toArray();
        }

        return $payload;
    }
}
