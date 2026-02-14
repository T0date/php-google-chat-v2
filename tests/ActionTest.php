<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Action\Action;
use T0date\GoogleChat\CardsV2\Action\ActionParameter;
use T0date\GoogleChat\CardsV2\Action\Interaction;
use T0date\GoogleChat\CardsV2\Action\LoadIndicator;

class ActionTest extends TestCase
{
    /**
     * Verifies Action serializes function and parameters.
     */
    public function testActionToArray(): void
    {
        $action = (new Action('execute'))
            ->addParameter(new ActionParameter('k1', 'v1'))
            ->addParameter(new ActionParameter('k2', 'v2'))
            ->setLoadIndicator(LoadIndicator::SPINNER)
            ->setPersistValues(true)
            ->setInteraction(Interaction::OPEN_DIALOG)
            ->addRequiredWidget('status')
            ->setAllWidgetsAreRequired(false);

        self::assertSame(
            [
                'function' => 'execute',
                'parameters' => [
                    [
                        'key' => 'k1',
                        'value' => 'v1',
                    ],
                    [
                        'key' => 'k2',
                        'value' => 'v2',
                    ],
                ],
                'loadIndicator' => 'SPINNER',
                'persistValues' => true,
                'interaction' => 'OPEN_DIALOG',
                'requiredWidgets' => ['status'],
                'allWidgetsAreRequired' => false,
            ],
            $action->toArray()
        );
    }
}
