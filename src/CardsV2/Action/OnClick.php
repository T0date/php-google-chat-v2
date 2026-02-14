<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Action;

use InvalidArgumentException;
use T0date\GoogleChat\CardsV2\Card\Card;

class OnClick
{
    private ?OpenLink $openLink = null;
    private ?Action $action = null;
    private ?Action $openDynamicLinkAction = null;
    private ?Card $card = null;
    private ?OverflowMenu $overflowMenu = null;

    public function __construct(?OpenLink $openLink = null)
    {
        $this->openLink = $openLink;
    }

    public function setOpenLink(?OpenLink $openLink): self
    {
        $this->openLink = $openLink;
        $this->action = null;
        $this->openDynamicLinkAction = null;
        $this->card = null;
        $this->overflowMenu = null;

        return $this;
    }

    public function setAction(?Action $action): self
    {
        $this->openLink = null;
        $this->action = $action;
        $this->openDynamicLinkAction = null;
        $this->card = null;
        $this->overflowMenu = null;

        return $this;
    }

    public function setOpenDynamicLinkAction(?Action $openDynamicLinkAction): self
    {
        $this->openLink = null;
        $this->action = null;
        $this->openDynamicLinkAction = $openDynamicLinkAction;
        $this->card = null;
        $this->overflowMenu = null;

        return $this;
    }

    public function setCard(?Card $card): self
    {
        $this->openLink = null;
        $this->action = null;
        $this->openDynamicLinkAction = null;
        $this->card = $card;
        $this->overflowMenu = null;

        return $this;
    }

    public function setOverflowMenu(?OverflowMenu $overflowMenu): self
    {
        $this->openLink = null;
        $this->action = null;
        $this->openDynamicLinkAction = null;
        $this->card = null;
        $this->overflowMenu = $overflowMenu;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        if ($this->openLink !== null) {
            return [
                'openLink' => $this->openLink->toArray(),
            ];
        }

        if ($this->action !== null) {
            return [
                'action' => $this->action->toArray(),
            ];
        }

        if ($this->openDynamicLinkAction !== null) {
            return [
                'openDynamicLinkAction' => $this->openDynamicLinkAction->toArray(),
            ];
        }

        if ($this->card !== null) {
            return [
                'card' => $this->card->toArray(),
            ];
        }

        if ($this->overflowMenu !== null) {
            return [
                'overflowMenu' => $this->overflowMenu->toArray(),
            ];
        }

        throw new InvalidArgumentException(
            'OnClick requires exactly one target: openLink, action, openDynamicLinkAction, card, or overflowMenu.'
        );
    }
}
