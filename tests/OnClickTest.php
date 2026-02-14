<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Action\Action;
use T0date\GoogleChat\CardsV2\Action\ActionParameter;
use T0date\GoogleChat\CardsV2\Action\OnClick;
use T0date\GoogleChat\CardsV2\Action\OpenLink;
use T0date\GoogleChat\CardsV2\Action\OverflowMenu;
use T0date\GoogleChat\CardsV2\Action\OverflowMenuItem;
use T0date\GoogleChat\CardsV2\Card\Card;
use T0date\GoogleChat\CardsV2\Card\Section;
use T0date\GoogleChat\CardsV2\Icon\KnownIcon;
use T0date\GoogleChat\CardsV2\Icon\KnownIconType;
use T0date\GoogleChat\CardsV2\Widget\TextParagraph;

class OnClickTest extends TestCase
{
    /**
     * Verifies OnClick serializes openLink payload.
     */
    public function testOnClickToArray(): void
    {
        $onClick = new OnClick(new OpenLink('https://example.test'));

        self::assertSame(
            [
                'openLink' => [
                    'url' => 'https://example.test',
                ],
            ],
            $onClick->toArray()
        );
    }

    /**
     * Verifies OnClick serializes action payload.
     */
    public function testOnClickWithActionToArray(): void
    {
        $action = (new Action('openDialog'))
            ->addParameter(new ActionParameter('id', '123'));

        $onClick = (new OnClick())
            ->setAction($action);

        self::assertSame(
            [
                'action' => [
                    'function' => 'openDialog',
                    'parameters' => [
                        [
                            'key' => 'id',
                            'value' => '123',
                        ],
                    ],
                ],
            ],
            $onClick->toArray()
        );
    }

    /**
     * Verifies OnClick serializes openDynamicLinkAction payload.
     */
    public function testOnClickWithOpenDynamicLinkActionToArray(): void
    {
        $dynamicLinkAction = (new Action('resolveDynamicLink'))
            ->addParameter(new ActionParameter('name', 'sample'));

        $onClick = (new OnClick())
            ->setOpenDynamicLinkAction($dynamicLinkAction);

        self::assertSame(
            [
                'openDynamicLinkAction' => [
                    'function' => 'resolveDynamicLink',
                    'parameters' => [
                        [
                            'key' => 'name',
                            'value' => 'sample',
                        ],
                    ],
                ],
            ],
            $onClick->toArray()
        );
    }

    /**
     * Verifies OnClick serializes overflowMenu payload.
     */
    public function testOnClickWithOverflowMenuToArray(): void
    {
        $menu = (new OverflowMenu())
            ->addItem(
                (new OverflowMenuItem('Open docs'))
                    ->setStartIcon(new KnownIcon(KnownIconType::DESCRIPTION))
                    ->setOnClick(new OnClick(new OpenLink('https://example.test/docs')))
                    ->setDisabled(false)
            );

        $onClick = (new OnClick())
            ->setOverflowMenu($menu);

        self::assertSame(
            [
                'overflowMenu' => [
                    'items' => [
                        [
                            'text' => 'Open docs',
                            'startIcon' => [
                                'knownIcon' => 'DESCRIPTION',
                            ],
                            'onClick' => [
                                'openLink' => [
                                    'url' => 'https://example.test/docs',
                                ],
                            ],
                            'disabled' => false,
                        ],
                    ],
                ],
            ],
            $onClick->toArray()
        );
    }

    /**
     * Verifies OnClick serializes card payload.
     */
    public function testOnClickWithCardToArray(): void
    {
        $card = (new Card())
            ->addSection(
                (new Section())
                    ->addWidget(new TextParagraph('hello'))
            );

        $onClick = (new OnClick())
            ->setCard($card);

        self::assertSame(
            [
                'card' => [
                    'sections' => [
                        [
                            'widgets' => [
                                [
                                    'textParagraph' => [
                                        'text' => 'hello',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            $onClick->toArray()
        );
    }

    /**
     * Verifies OnClick throws when no target is set.
     */
    public function testOnClickThrowsWhenNoTargetIsSet(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new OnClick())->toArray();
    }
}
