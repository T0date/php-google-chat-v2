<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Action\Action;
use T0date\GoogleChat\CardsV2\Action\ActionParameter;
use T0date\GoogleChat\CardsV2\Widget\SelectionInput;
use T0date\GoogleChat\CardsV2\Widget\SelectionInput\SelectionType;
use T0date\GoogleChat\CardsV2\Widget\SelectionItem;

class SelectionInputTest extends TestCase
{
    /**
     * Verifies SelectionInput serializes static items and optional fields.
     */
    public function testSelectionInputToArray(): void
    {
        $selectionInput = (new SelectionInput('status', 'Status', SelectionType::DROPDOWN))
            ->addItem(
                (new SelectionItem('Open', 'open'))
                    ->setSelected(true)
                    ->setBottomText('Primary status')
                    ->setStartIconUri('https://example.test/open.png')
            )
            ->addItem(new SelectionItem('Closed', 'closed'))
            ->setOnChangeAction(
                (new Action('onStatusChanged'))
                    ->addParameter(new ActionParameter('source', 'example'))
            )
            ->setMultiSelectMinQueryLength(2)
            ->setMultiSelectMaxSelectedItems(3)
            ->setHintText('Choose a status');

        self::assertSame('selectionInput', $selectionInput->widgetKey());
        self::assertSame(
            [
                'name' => 'status',
                'label' => 'Status',
                'type' => 'DROPDOWN',
                'items' => [
                    [
                        'text' => 'Open',
                        'value' => 'open',
                        'selected' => true,
                        'bottomText' => 'Primary status',
                        'startIconUri' => 'https://example.test/open.png',
                    ],
                    [
                        'text' => 'Closed',
                        'value' => 'closed',
                    ],
                ],
                'onChangeAction' => [
                    'function' => 'onStatusChanged',
                    'parameters' => [
                        [
                            'key' => 'source',
                            'value' => 'example',
                        ],
                    ],
                ],
                'multiSelectMinQueryLength' => 2,
                'multiSelectMaxSelectedItems' => 3,
                'hintText' => 'Choose a status',
            ],
            $selectionInput->toArray()
        );
    }
}
