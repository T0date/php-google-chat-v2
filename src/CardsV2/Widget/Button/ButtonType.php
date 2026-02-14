<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Widget\Button;

enum ButtonType: string
{
    case TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
    case OUTLINED = 'OUTLINED';
    case FILLED = 'FILLED';
    case FILLED_TONAL = 'FILLED_TONAL';
    case BORDERLESS = 'BORDERLESS';
}
