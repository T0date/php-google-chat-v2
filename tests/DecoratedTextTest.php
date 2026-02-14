<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Action\OnClick;
use T0date\GoogleChat\CardsV2\Action\OpenLink;
use T0date\GoogleChat\CardsV2\Icon\KnownIcon;
use T0date\GoogleChat\CardsV2\Icon\KnownIconType;
use T0date\GoogleChat\CardsV2\Icon\MaterialIcon;
use T0date\GoogleChat\CardsV2\Widget\Button;
use T0date\GoogleChat\CardsV2\Widget\DecoratedText;
use T0date\GoogleChat\CardsV2\Widget\DecoratedText\Control\DecoratedTextButtonControl;
use T0date\GoogleChat\CardsV2\Widget\DecoratedText\Control\DecoratedTextEndIconControl;
use T0date\GoogleChat\CardsV2\Widget\DecoratedText\Control\DecoratedTextSwitchControl;
use T0date\GoogleChat\CardsV2\Widget\DecoratedText\ControlType;
use T0date\GoogleChat\CardsV2\Widget\DecoratedText\SwitchControl;
use T0date\GoogleChat\CardsV2\Widget\DecoratedText\VerticalAlignment;
use T0date\GoogleChat\CardsV2\Widget\TextParagraph;

class DecoratedTextTest extends TestCase
{
    /**
     * Verifies DecoratedText outputs core and optional fields.
     */
    public function testDecoratedTextToArray(): void
    {
        $decoratedText = (new DecoratedText('[required]'))
            ->setStartIcon(new MaterialIcon('check_box', false, 300, 200))
            ->setStartIconVerticalAlignment(VerticalAlignment::MIDDLE)
            ->setTopLabel('[top]')
            ->setTopLabelText(new TextParagraph('top paragraph'))
            ->setContentText(new TextParagraph('content paragraph'))
            ->setWrapText(true)
            ->setBottomLabel('[bottom]')
            ->setBottomLabelText(new TextParagraph('bottom paragraph'))
            ->setOnClick(new OnClick(new OpenLink('https://example.test')))
            ->setControl(
                new DecoratedTextEndIconControl(new KnownIcon(KnownIconType::STAR))
            );

        self::assertSame(
            [
                'text' => '[required]',
                'startIcon' => [
                    'materialIcon' => [
                        'name' => 'check_box',
                        'fill' => false,
                        'weight' => 300,
                        'grade' => 200,
                    ],
                ],
                'startIconVerticalAlignment' => 'MIDDLE',
                'topLabel' => '[top]',
                'topLabelText' => [
                    'text' => 'top paragraph',
                ],
                'contentText' => [
                    'text' => 'content paragraph',
                ],
                'wrapText' => true,
                'bottomLabel' => '[bottom]',
                'bottomLabelText' => [
                    'text' => 'bottom paragraph',
                ],
                'onClick' => [
                    'openLink' => [
                        'url' => 'https://example.test',
                    ],
                ],
                'endIcon' => [
                    'knownIcon' => 'STAR',
                ],
            ],
            $decoratedText->toArray()
        );
    }

    /**
     * Verifies button and switch controls are serialized with their union keys.
     */
    public function testDecoratedTextControlWrappers(): void
    {
        $buttonControl = new DecoratedTextButtonControl(
            (new Button('Open'))
                ->setOnClick(new OnClick(new OpenLink('https://example.test')))
        );

        $switchControl = new DecoratedTextSwitchControl(
            (new SwitchControl('sample', ControlType::SWITCH))
                ->setSelected(true)
                ->setValue('yes')
                ->setOnChangeAction([
                    'function' => 'onToggle',
                ])
        );

        self::assertSame(
            [
                'button' => [
                    'text' => 'Open',
                    'onClick' => [
                        'openLink' => [
                            'url' => 'https://example.test',
                        ],
                    ],
                ],
            ],
            $buttonControl->toArray()
        );

        self::assertSame(
            [
                'switchControl' => [
                    'name' => 'sample',
                    'controlType' => 'SWITCH',
                    'selected' => true,
                    'onChangeAction' => [
                        'function' => 'onToggle',
                    ],
                    'value' => 'yes',
                ],
            ],
            $switchControl->toArray()
        );
    }
}
