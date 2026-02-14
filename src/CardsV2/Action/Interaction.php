<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Action;

enum Interaction: string
{
    case INTERACTION_UNSPECIFIED = 'INTERACTION_UNSPECIFIED';
    case OPEN_DIALOG = 'OPEN_DIALOG';
}
