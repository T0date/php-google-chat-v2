<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Card;

class Card
{
    private ?CardHeader $header = null;
    private ?CardHeader $peekCardHeader = null;
    private ?string $name = null;
    private ?DisplayStyle $displayStyle = null;
    private ?DividerStyle $sectionDividerStyle = null;
    private ?FixedFooter $fixedFooter = null;
    /**
     * @var array<int, CardAction>
     */
    private array $cardActions = [];

    /**
     * @var array<int, Section>
     */
    private array $sections = [];

    public function setHeader(?CardHeader $header): self
    {
        $this->header = $header;

        return $this;
    }

    public function addSection(Section $section): self
    {
        $this->sections[] = $section;

        return $this;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function setPeekCardHeader(?CardHeader $peekCardHeader): self
    {
        $this->peekCardHeader = $peekCardHeader;

        return $this;
    }

    public function setDisplayStyle(?DisplayStyle $displayStyle): self
    {
        $this->displayStyle = $displayStyle;

        return $this;
    }

    public function setSectionDividerStyle(?DividerStyle $sectionDividerStyle): self
    {
        $this->sectionDividerStyle = $sectionDividerStyle;

        return $this;
    }

    public function setFixedFooter(?FixedFooter $fixedFooter): self
    {
        $this->fixedFooter = $fixedFooter;

        return $this;
    }

    public function addCardAction(CardAction $cardAction): self
    {
        $this->cardActions[] = $cardAction;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [];

        if ($this->header !== null) {
            $payload['header'] = $this->header->toArray();
        }

        if ($this->name !== null && $this->name !== '') {
            $payload['name'] = $this->name;
        }

        if ($this->peekCardHeader !== null) {
            $payload['peekCardHeader'] = $this->peekCardHeader->toArray();
        }

        $payload['sections'] = array_map(
            static fn (Section $section): array => $section->toArray(),
            $this->sections
        );

        if ($this->displayStyle !== null) {
            $payload['displayStyle'] = $this->displayStyle->value;
        }

        if ($this->sectionDividerStyle !== null) {
            $payload['sectionDividerStyle'] = $this->sectionDividerStyle->value;
        }

        if ($this->fixedFooter !== null) {
            $payload['fixedFooter'] = $this->fixedFooter->toArray();
        }

        if ($this->cardActions !== []) {
            $payload['cardActions'] = array_map(
                static fn (CardAction $cardAction): array => $cardAction->toArray(),
                $this->cardActions
            );
        }

        return $payload;
    }
}
