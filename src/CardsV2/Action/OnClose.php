<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Action;

enum OnClose: string
{
    case NOTHING = 'NOTHING';
    case RELOAD = 'RELOAD';
}
