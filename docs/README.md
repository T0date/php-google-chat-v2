# Screenshots

## 01. Simple Text Message (`examples/simple_text_message.php`)
![01_simple_text_message](images/01_simple_text_message.png)

```php
(new Message())->setText('Hello from examples/simple_text_message.php');
```

## 02. Thread Message (`examples/thread_message.php`)
![02_thread](images/02_thread.png)

```php
$sender = new GoogleChatSender(messageReplyOption: MessageReplyOption::REPLY_MESSAGE_FALLBACK_TO_NEW_THREAD);
$threadKey = 'sample-thread-key-' . time();

$firstMessage = (new Message())
    ->setText('First message in thread')
    ->setThread((new Thread())->setThreadKey($threadKey));

$secondMessage = (new Message())
    ->setText('Second message in same thread')
    ->setThread((new Thread())->setThreadKey($threadKey));
```

## 03. Card & Icons (`examples/card.php`)
![03_card](images/03_card.png)

```php
$cardsV2 = [
    (new CardV2(
        (new Card())
            ->setHeader(
                (new CardHeader('php-google-chat-v2'))
                    ->setSubtitle('cardsV2 example')
                    ->setImageUrl('https://cdn.jsdelivr.net/npm/tabler-icons/icons-png/alert-triangle.png')
                    ->setImageType(CardHeaderImageType::SQUARE)
            )
            ->addSection(
                (new Section())
                    ->addWidget(new TextParagraph('Hello from examples/card.php'))
            )
            ->addSection(
                (new Section())
                    ->setHeader('params')
                    ->addWidget(
                        (new DecoratedText('[required]'))
                            ->setStartIcon(new MaterialIcon('check_box', false, 300))
                            ->setTopLabel('<font color="#ff0000">[nullable]</font>')
                            ->setBottomLabel('<font color="#0000ff">[nullable]</font>')
                    )
                    ->addWidget(
                        (new DecoratedText('[required]'))
                            ->setStartIcon(new KnownIcon(KnownIconType::MULTIPLE_PEOPLE))
                            ->setTopLabel('<font color="#ff0000">[nullable]</font>')
                            ->setBottomLabel('<font color="#0000ff">[nullable]</font>')
                    )
                    ->addWidget(
                        (new DecoratedText('[required]'))
                            ->setStartIcon(new CustomIcon('https://developers.google.com/workspace/chat/images/quickstart-app-avatar.png'))
                            ->setTopLabel('<font color="#ff0000">[nullable]</font>')
                            ->setBottomLabel('<font color="#0000ff">[nullable]</font>')
                    )
            )
    ))
        ->setCardId('sample-card')
        ->toArray(),
];

$message = (new Message())
    ->setCardsV2($cardsV2)
    ->setFallbackText('Fallback text for cardsV2 clients');
```

## 04. Divider (`examples/divider.php`)
![04_divider](images/04_divider.png)

```php
$cardsV2 = [
    (new CardV2(
        (new Card())
            ->setHeader((new CardHeader('divider widget example'))->setSubtitle('Text + Divider + Text'))
            ->addSection(
                (new Section())
                    ->addWidget(new TextParagraph('Top block'))
                    ->addWidget(new Divider())
                    ->addWidget(new TextParagraph('Bottom block'))
            )
    ))
        ->setCardId('divider-widget-card')
        ->toArray(),
];

$message = (new Message())
    ->setCardsV2($cardsV2)
    ->setFallbackText('divider widget example');
```

## 05. Collapse Control (`examples/collapse_control.php`)
![05_collapse_control](images/05_collapse_control.png)

```php
$cardsV2 = [
    (new CardV2(
        (new Card())
            ->setHeader((new CardHeader('collapseControl example'))->setSubtitle('Section expand/collapse UI'))
            ->addSection(
                (new Section())
                    ->setId('collapse-section')
                    ->setHeader('Details')
                    ->setCollapsible(true)
                    ->setUncollapsibleWidgetsCount(1)
                    ->setCollapseControl(
                        (new CollapseControl())
                            ->setExpandButton(new Button('Show more'))
                            ->setCollapseButton(new Button('Show less'))
                            ->setHorizontalAlignment(HorizontalAlignment::END)
                    )
                    ->addWidget(new TextParagraph('Always visible line'))
                    ->addWidget(new TextParagraph('Collapsed/expanded line 1'))
                    ->addWidget(new TextParagraph('Collapsed/expanded line 2'))
            )
    ))
        ->setCardId('collapse-control-card')
        ->toArray(),
];

$message = (new Message())
    ->setCardsV2($cardsV2)
    ->setFallbackText('collapseControl example');
```

## 06. Button (`examples/button.php`)
![06_button](images/06_button.png)

```php
$cardsV2 = [
    (new CardV2(
        (new Card())
            ->setHeader((new CardHeader('button example'))->setSubtitle('DecoratedText button control'))
            ->addSection(
                (new Section())
                    ->addWidget(
                        (new DecoratedText('Open Google from button control'))
                            ->setTopLabel('Button control')
                            ->setControl(
                                new DecoratedTextButtonControl(
                                    (new Button('Open'))
                                        ->setIcon(new MaterialIcon('open_in_new'))
                                        ->setType(ButtonType::FILLED_TONAL)
                                        ->setColor(Color::fromHex('#1a66e6'))
                                        ->setAltText('Open website')
                                        ->setDisabled(false)
                                        ->setOnClick(new OnClick(new OpenLink('https://google.com')))
                                )
                            )
                    )
            )
    ))
        ->setCardId('button-control-card')
        ->toArray(),
];

$message = (new Message())
    ->setCardsV2($cardsV2)
    ->setFallbackText('Open: https://google.com');
```

## 07. Button List (`examples/button_list.php`)
![07_button_list](images/07_button_list.png)

```php
$cardsV2 = [
    (new CardV2(
        (new Card())
            ->setHeader((new CardHeader('buttonList widget example'))->setSubtitle('Two buttons with open links'))
            ->addSection(
                (new Section())
                    ->addWidget(
                        (new ButtonList())
                            ->addButton((new Button('Open Google'))->setOnClick(new OnClick(new OpenLink('https://google.com'))))
                            ->addButton((new Button('Open OpenAI'))->setOnClick(new OnClick(new OpenLink('https://openai.com'))))
                    )
            )
    ))
        ->setCardId('button-list-widget-card')
        ->toArray(),
];

$message = (new Message())
    ->setCardsV2($cardsV2)
    ->setFallbackText('buttonList widget example');
```

## 08. Image (`examples/image.php`)
![08_image](images/08_image.png)

```php
$cardsV2 = [
    (new CardV2(
        (new Card())
            ->setHeader((new CardHeader('image widget example'))->setSubtitle('Image + onClick.openLink'))
            ->addSection(
                (new Section())
                    ->addWidget(
                        (new Image('https://picsum.photos/id/1061/480/240'))
                            ->setAltText('Lorem Picsum sample image')
                            ->setOnClick(new OnClick(new OpenLink('https://developers.google.com/workspace/chat')))
                    )
            )
    ))
        ->setCardId('image-widget-card')
        ->toArray(),
];

$message = (new Message())
    ->setCardsV2($cardsV2)
    ->setFallbackText('image widget example');
```

## 09. Columns (`examples/columns.php`)
![09_columns](images/09_columns.png)

```php
$left = (new Column())
    ->setHorizontalSizeStyle(HorizontalSizeStyle::FILL_AVAILABLE_SPACE)
    ->setHorizontalAlignment(HorizontalAlignment::START)
    ->setVerticalAlignment(VerticalAlignment::TOP)
    ->addWidget(new TextParagraph('Left column'));

$right = (new Column())
    ->setHorizontalSizeStyle(HorizontalSizeStyle::FILL_AVAILABLE_SPACE)
    ->setHorizontalAlignment(HorizontalAlignment::END)
    ->setVerticalAlignment(VerticalAlignment::TOP)
    ->addWidget(new TextParagraph('Right column'));

$columns = (new Columns())
    ->addColumnItem($left)
    ->addColumnItem($right);

$cardsV2 = [
    (new CardV2(
        (new Card())
            ->setHeader((new CardHeader('columns widget example'))->setSubtitle('Two-column text layout'))
            ->addSection((new Section())->addWidget($columns))
    ))
        ->setCardId('columns-widget-card')
        ->toArray(),
];

$message = (new Message())
    ->setCardsV2($cardsV2)
    ->setFallbackText('columns widget example');
```

## 10. Grid (`examples/grid.php`)
![10_grid](images/10_grid.png)

```php
$grid = (new Grid())
    ->setTitle('Gallery')
    ->setColumnCount(2)
    ->addItem(
        (new GridItem())
            ->setId('item-1')
            ->setTitle('Forest')
            ->setSubtitle('Lorem Picsum')
            ->setLayout(GridItemLayout::TEXT_BELOW)
            ->setImage((new ImageComponent('https://picsum.photos/id/1018/400/260'))->setAltText('Forest photo'))
    )
    ->addItem(
        (new GridItem())
            ->setId('item-2')
            ->setTitle('Lake')
            ->setSubtitle('Lorem Picsum')
            ->setLayout(GridItemLayout::TEXT_BELOW)
            ->setImage((new ImageComponent('https://picsum.photos/id/1025/400/260'))->setAltText('Lake photo'))
    );

$cardsV2 = [
    (new CardV2(
        (new Card())
            ->setHeader((new CardHeader('grid widget example'))->setSubtitle('Simple image grid'))
            ->addSection((new Section())->addWidget($grid))
    ))
        ->setCardId('grid-widget-card')
        ->toArray(),
];

$message = (new Message())
    ->setCardsV2($cardsV2)
    ->setFallbackText('grid widget example');
```

## 11. Carousel (`examples/carousel.php`)
![11_carousel](images/11_carousel.png)

```php
$carousel = (new Carousel())
    ->addCard(
        (new CarouselCard())
            ->addWidget(new TextParagraph('First slide'))
            ->addWidget((new Image('https://picsum.photos/id/1043/640/320'))->setAltText('First slide image'))
            ->addFooterButton((new Button('Open 1'))->setOnClick(new OnClick(new OpenLink('https://example.test/1'))))
    )
    ->addCard(
        (new CarouselCard())
            ->addWidget(new TextParagraph('Second slide'))
            ->addWidget((new Image('https://picsum.photos/id/1050/640/320'))->setAltText('Second slide image'))
            ->addFooterButton((new Button('Open 2'))->setOnClick(new OnClick(new OpenLink('https://example.test/2'))))
    );

$cardsV2 = [
    (new CardV2(
        (new Card())
            ->setHeader((new CardHeader('carousel widget example'))->setSubtitle('Simple two-card carousel'))
            ->addSection((new Section())->addWidget($carousel))
    ))
        ->setCardId('carousel-widget-card')
        ->toArray(),
];

$message = (new Message())
    ->setCardsV2($cardsV2)
    ->setFallbackText('carousel widget example');
```
