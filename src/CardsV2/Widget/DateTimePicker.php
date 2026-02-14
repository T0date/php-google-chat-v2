<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget;

use T0date\GoogleChat\CardsV2\Action\Action;
use T0date\GoogleChat\CardsV2\Widget\DateTimePicker\DateTimePickerType;

class DateTimePicker implements WidgetInterface
{
    private ?int $valueMsEpoch = null;
    private ?int $timezoneOffsetDate = null;
    private ?Action $onChangeAction = null;

    public function __construct(
        private readonly string $name,
        private readonly string $label,
        private readonly DateTimePickerType $type,
    ) {
    }

    public function widgetKey(): string
    {
        return 'dateTimePicker';
    }

    public function setValueMsEpoch(?int $valueMsEpoch): self
    {
        $this->valueMsEpoch = $valueMsEpoch;

        return $this;
    }

    public function setTimezoneOffsetDate(?int $timezoneOffsetDate): self
    {
        $this->timezoneOffsetDate = $timezoneOffsetDate;

        return $this;
    }

    public function setOnChangeAction(?Action $onChangeAction): self
    {
        $this->onChangeAction = $onChangeAction;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
            'name' => $this->name,
            'label' => $this->label,
            'type' => $this->type->value,
        ];

        if ($this->valueMsEpoch !== null) {
            $payload['valueMsEpoch'] = $this->valueMsEpoch;
        }

        if ($this->timezoneOffsetDate !== null) {
            $payload['timezoneOffsetDate'] = $this->timezoneOffsetDate;
        }

        if ($this->onChangeAction !== null) {
            $payload['onChangeAction'] = $this->onChangeAction->toArray();
        }

        return $payload;
    }
}
