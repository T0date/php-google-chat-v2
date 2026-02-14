<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Action;

class Action
{
    /**
     * @var array<int, ActionParameter>
     */
    private array $parameters = [];
    private ?LoadIndicator $loadIndicator = null;
    private ?bool $persistValues = null;
    private ?Interaction $interaction = null;
    /**
     * @var array<int, string>
     */
    private array $requiredWidgets = [];
    private ?bool $allWidgetsAreRequired = null;

    public function __construct(private readonly string $function)
    {
    }

    public function addParameter(ActionParameter $actionParameter): self
    {
        $this->parameters[] = $actionParameter;

        return $this;
    }

    public function setLoadIndicator(?LoadIndicator $loadIndicator): self
    {
        $this->loadIndicator = $loadIndicator;

        return $this;
    }

    public function setPersistValues(?bool $persistValues): self
    {
        $this->persistValues = $persistValues;

        return $this;
    }

    public function setInteraction(?Interaction $interaction): self
    {
        $this->interaction = $interaction;
        return $this;
    }

    public function addRequiredWidget(string $requiredWidget): self
    {
        $this->requiredWidgets[] = $requiredWidget;
        return $this;
    }

    public function setAllWidgetsAreRequired(?bool $allWidgetsAreRequired): self
    {
        $this->allWidgetsAreRequired = $allWidgetsAreRequired;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
            'function' => $this->function,
        ];

        if ($this->parameters !== []) {
            $payload['parameters'] = array_map(
                static fn (ActionParameter $actionParameter): array => $actionParameter->toArray(),
                $this->parameters
            );
        }

        if ($this->loadIndicator !== null) {
            $payload['loadIndicator'] = $this->loadIndicator->value;
        }

        if ($this->persistValues !== null) {
            $payload['persistValues'] = $this->persistValues;
        }

        if ($this->interaction !== null) {
            $payload['interaction'] = $this->interaction->value;
        }

        if ($this->requiredWidgets !== []) {
            $payload['requiredWidgets'] = $this->requiredWidgets;
        }

        if ($this->allWidgetsAreRequired !== null) {
            $payload['allWidgetsAreRequired'] = $this->allWidgetsAreRequired;
        }

        return $payload;
    }
}
