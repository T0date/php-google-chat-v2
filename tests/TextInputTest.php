<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Action\Action;
use T0date\GoogleChat\CardsV2\Widget\SuggestionItem;
use T0date\GoogleChat\CardsV2\Widget\Suggestions;
use T0date\GoogleChat\CardsV2\Widget\TextInput;
use T0date\GoogleChat\CardsV2\Widget\TextInput\TextInputType;

class TextInputTest extends TestCase
{
    public function testTextInputToArray(): void
    {
        $suggestions = (new Suggestions())
            ->addItem(new SuggestionItem('alpha'))
            ->addItem(new SuggestionItem('beta'));

        $textInput = (new TextInput('ticket_title'))
            ->setLabel('Title')
            ->setHintText('Enter title')
            ->setValue('Bug report')
            ->setType(TextInputType::SINGLE_LINE)
            ->setOnChangeAction(new Action('onTitleChanged'))
            ->setInitialSuggestions($suggestions);

        self::assertSame('textInput', $textInput->widgetKey());
        self::assertSame(
            [
                'name' => 'ticket_title',
                'label' => 'Title',
                'hintText' => 'Enter title',
                'value' => 'Bug report',
                'type' => 'SINGLE_LINE',
                'onChangeAction' => [
                    'function' => 'onTitleChanged',
                ],
                'initialSuggestions' => [
                    'items' => [
                        ['text' => 'alpha'],
                        ['text' => 'beta'],
                    ],
                ],
            ],
            $textInput->toArray()
        );
    }
}
