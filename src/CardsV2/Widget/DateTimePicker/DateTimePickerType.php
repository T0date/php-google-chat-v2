<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget\DateTimePicker;

enum DateTimePickerType: string
{
    case DATE_AND_TIME = 'DATE_AND_TIME';
    case DATE_ONLY = 'DATE_ONLY';
    case TIME_ONLY = 'TIME_ONLY';
}
