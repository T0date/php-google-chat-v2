<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

use T0date\GoogleChat\CardsV2\Action\OnClick;
use T0date\GoogleChat\CardsV2\Icon\Icon;
use T0date\GoogleChat\CardsV2\Widget\DecoratedText\Control\DecoratedTextControl;
use T0date\GoogleChat\CardsV2\Widget\DecoratedText\VerticalAlignment;

class DecoratedText implements WidgetInterface
{
    private ?Icon $startIcon = null;
    private ?VerticalAlignment $startIconVerticalAlignment = null;
    private ?string $topLabel = null;
    private ?TextParagraph $topLabelText = null;
    private ?bool $wrapText = null;
    private ?string $bottomLabel = null;
    private ?TextParagraph $bottomLabelText = null;
    private ?OnClick $onClick = null;
    private ?DecoratedTextControl $control = null;

    public function __construct(
        private readonly string $text,
        private ?TextParagraph $contentText = null,
    ) {
    }

    public function widgetKey(): string
    {
        return 'decoratedText';
    }

    public function setStartIcon(?Icon $startIcon): self
    {
        $this->startIcon = $startIcon;

        return $this;
    }

    public function setStartIconVerticalAlignment(?VerticalAlignment $alignment): self
    {
        $this->startIconVerticalAlignment = $alignment;

        return $this;
    }

    public function setTopLabel(?string $topLabel): self
    {
        $this->topLabel = $topLabel;

        return $this;
    }

    public function setTopLabelText(?TextParagraph $topLabelText): self
    {
        $this->topLabelText = $topLabelText;

        return $this;
    }

    public function setContentText(?TextParagraph $contentText): self
    {
        $this->contentText = $contentText;

        return $this;
    }

    public function setWrapText(?bool $wrapText): self
    {
        $this->wrapText = $wrapText;

        return $this;
    }

    public function setBottomLabel(?string $bottomLabel): self
    {
        $this->bottomLabel = $bottomLabel;

        return $this;
    }

    public function setBottomLabelText(?TextParagraph $bottomLabelText): self
    {
        $this->bottomLabelText = $bottomLabelText;

        return $this;
    }

    public function setOnClick(?OnClick $onClick): self
    {
        $this->onClick = $onClick;

        return $this;
    }

    public function setControl(?DecoratedTextControl $control): self
    {
        $this->control = $control;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
            'text' => $this->text,
        ];

        if ($this->startIcon !== null) {
            $payload['startIcon'] = $this->startIcon->toArray();
        }

        if ($this->startIconVerticalAlignment !== null) {
            $payload['startIconVerticalAlignment'] = $this->startIconVerticalAlignment->value;
        }

        if ($this->topLabel !== null && $this->topLabel !== '') {
            $payload['topLabel'] = $this->topLabel;
        }

        if ($this->topLabelText !== null) {
            $payload['topLabelText'] = $this->topLabelText->toArray();
        }

        if ($this->contentText !== null) {
            $payload['contentText'] = $this->contentText->toArray();
        }

        if ($this->wrapText !== null) {
            $payload['wrapText'] = $this->wrapText;
        }

        if ($this->bottomLabel !== null && $this->bottomLabel !== '') {
            $payload['bottomLabel'] = $this->bottomLabel;
        }

        if ($this->bottomLabelText !== null) {
            $payload['bottomLabelText'] = $this->bottomLabelText->toArray();
        }

        if ($this->onClick !== null) {
            $payload['onClick'] = $this->onClick->toArray();
        }

        if ($this->control !== null) {
            $payload += $this->control->toArray();
        }

        return $payload;
    }
}
