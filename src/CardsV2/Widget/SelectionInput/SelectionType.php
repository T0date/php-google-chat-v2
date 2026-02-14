<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget\SelectionInput;

enum SelectionType: string
{
    case CHECK_BOX = 'CHECK_BOX';
    case RADIO_BUTTON = 'RADIO_BUTTON';
    case SWITCH = 'SWITCH';
    case DROPDOWN = 'DROPDOWN';
    case MULTI_SELECT = 'MULTI_SELECT';
    case OVERFLOW_MENU = 'OVERFLOW_MENU';
}
