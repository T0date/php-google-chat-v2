<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

use T0date\GoogleChat\CardsV2\Widget\Grid\GridItemLayout;

class GridItem
{
    private ?string $id = null;
    private ?ImageComponent $image = null;
    private ?string $title = null;
    private ?string $subtitle = null;
    private ?GridItemLayout $layout = null;

    public function setId(?string $id): self
    {
        $this->id = $id;

        return $this;
    }

    public function setImage(?ImageComponent $image): self
    {
        $this->image = $image;

        return $this;
    }

    public function setTitle(?string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function setSubtitle(?string $subtitle): self
    {
        $this->subtitle = $subtitle;

        return $this;
    }

    public function setLayout(?GridItemLayout $layout): self
    {
        $this->layout = $layout;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [];

        if ($this->id !== null && $this->id !== '') {
            $payload['id'] = $this->id;
        }

        if ($this->image !== null) {
            $payload['image'] = $this->image->toArray();
        }

        if ($this->title !== null && $this->title !== '') {
            $payload['title'] = $this->title;
        }

        if ($this->subtitle !== null && $this->subtitle !== '') {
            $payload['subtitle'] = $this->subtitle;
        }

        if ($this->layout !== null) {
            $payload['layout'] = $this->layout->value;
        }

        return $payload;
    }
}
