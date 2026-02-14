<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Action\OnClick;
use T0date\GoogleChat\CardsV2\Action\OpenLink;
use T0date\GoogleChat\CardsV2\Card\Card;
use T0date\GoogleChat\CardsV2\Card\CardHeader;
use T0date\GoogleChat\CardsV2\Card\CardHeaderImageType;
use T0date\GoogleChat\CardsV2\Card\CollapseControl;
use T0date\GoogleChat\CardsV2\Card\DisplayStyle;
use T0date\GoogleChat\CardsV2\Card\DividerStyle;
use T0date\GoogleChat\CardsV2\Card\FixedFooter;
use T0date\GoogleChat\CardsV2\Card\HorizontalAlignment;
use T0date\GoogleChat\CardsV2\Card\Section;
use T0date\GoogleChat\CardsV2\CardV2;
use T0date\GoogleChat\CardsV2\Widget\Button;
use T0date\GoogleChat\CardsV2\Widget\DecoratedText;
use T0date\GoogleChat\CardsV2\Widget\TextParagraph;

class CardsV2BuilderTest extends TestCase
{
    /**
     * Verifies CardV2/Card/Section builders serialize into cardsV2 payload shape.
     */
    public function testCardsV2BuildersToArray(): void
    {
        $cardV2 = (new CardV2(
            (new Card())
                ->setHeader(
                    (new CardHeader('title'))
                        ->setSubtitle('subtitle')
                        ->setImageUrl('https://example.test/icon.png')
                        ->setImageType(CardHeaderImageType::SQUARE)
                )
                ->setName('sample-card-name')
                ->setPeekCardHeader(
                    (new CardHeader('peek-title'))
                        ->setSubtitle('peek-subtitle')
                )
                ->addSection(
                    (new Section())
                        ->setId('section-1')
                        ->setHeader('section')
                        ->addWidget(new TextParagraph('hello'))
                        ->addWidget(new DecoratedText('text'))
                        ->setCollapseControl(
                            (new CollapseControl())
                                ->setExpandButton(
                                    (new Button('Expand'))
                                        ->setOnClick(new OnClick(new OpenLink('https://example.test/expand')))
                                )
                                ->setCollapseButton(
                                    (new Button('Collapse'))
                                        ->setOnClick(new OnClick(new OpenLink('https://example.test/collapse')))
                                )
                                ->setHorizontalAlignment(HorizontalAlignment::END)
                        )
                )
                ->setDisplayStyle(DisplayStyle::PEEK)
                ->setSectionDividerStyle(DividerStyle::SOLID_DIVIDER)
                ->setFixedFooter(
                    (new FixedFooter())
                        ->setPrimaryButton(
                            (new Button('Primary'))
                                ->setOnClick(new OnClick(new OpenLink('https://example.test/primary')))
                        )
                        ->setSecondaryButton(
                            (new Button('Secondary'))
                                ->setOnClick(new OnClick(new OpenLink('https://example.test/secondary')))
                        )
                )
        ))
            ->setCardId('sample-card');

        self::assertSame(
            [
                'card' => [
                    'header' => [
                        'title' => 'title',
                        'subtitle' => 'subtitle',
                        'imageUrl' => 'https://example.test/icon.png',
                        'imageType' => 'SQUARE',
                    ],
                    'name' => 'sample-card-name',
                    'peekCardHeader' => [
                        'title' => 'peek-title',
                        'subtitle' => 'peek-subtitle',
                    ],
                    'sections' => [
                        [
                            'widgets' => [
                                [
                                    'textParagraph' => [
                                        'text' => 'hello',
                                    ],
                                ],
                                [
                                    'decoratedText' => [
                                        'text' => 'text',
                                    ],
                                ],
                            ],
                            'header' => 'section',
                            'id' => 'section-1',
                            'collapseControl' => [
                                'expandButton' => [
                                    'text' => 'Expand',
                                    'onClick' => [
                                        'openLink' => [
                                            'url' => 'https://example.test/expand',
                                        ],
                                    ],
                                ],
                                'collapseButton' => [
                                    'text' => 'Collapse',
                                    'onClick' => [
                                        'openLink' => [
                                            'url' => 'https://example.test/collapse',
                                        ],
                                    ],
                                ],
                                'horizontalAlignment' => 'END',
                            ],
                        ],
                    ],
                    'displayStyle' => 'PEEK',
                    'sectionDividerStyle' => 'SOLID_DIVIDER',
                    'fixedFooter' => [
                        'primaryButton' => [
                            'text' => 'Primary',
                            'onClick' => [
                                'openLink' => [
                                    'url' => 'https://example.test/primary',
                                ],
                            ],
                        ],
                        'secondaryButton' => [
                            'text' => 'Secondary',
                            'onClick' => [
                                'openLink' => [
                                    'url' => 'https://example.test/secondary',
                                ],
                            ],
                        ],
                    ],
                ],
                'cardId' => 'sample-card',
            ],
            $cardV2->toArray()
        );
    }

    /**
     * Verifies FixedFooter throws when only secondaryButton is set.
     */
    public function testFixedFooterRequiresPrimaryButtonWhenSecondaryExists(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new FixedFooter())
            ->setSecondaryButton(
                (new Button('Secondary'))
                    ->setOnClick(new OnClick(new OpenLink('https://example.test/secondary')))
            )
            ->toArray();
    }
}
