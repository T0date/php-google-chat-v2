<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Action\Action;
use T0date\GoogleChat\CardsV2\Widget\DateTimePicker;
use T0date\GoogleChat\CardsV2\Widget\DateTimePicker\DateTimePickerType;

class DateTimePickerTest extends TestCase
{
    public function testDateTimePickerToArray(): void
    {
        $picker = (new DateTimePicker('deadline', 'Deadline', DateTimePickerType::DATE_AND_TIME))
            ->setValueMsEpoch(1735689600000)
            ->setTimezoneOffsetDate(540)
            ->setOnChangeAction(new Action('onDeadlineChanged'));

        self::assertSame('dateTimePicker', $picker->widgetKey());
        self::assertSame(
            [
                'name' => 'deadline',
                'label' => 'Deadline',
                'type' => 'DATE_AND_TIME',
                'valueMsEpoch' => 1735689600000,
                'timezoneOffsetDate' => 540,
                'onChangeAction' => [
                    'function' => 'onDeadlineChanged',
                ],
            ],
            $picker->toArray()
        );
    }
}
