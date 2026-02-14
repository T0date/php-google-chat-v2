<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Action\OnClick;
use T0date\GoogleChat\CardsV2\Action\OpenLink;
use T0date\GoogleChat\CardsV2\Widget\Image;

class ImageTest extends TestCase
{
    /**
     * Verifies Image serializes required and optional fields.
     */
    public function testImageToArray(): void
    {
        $image = (new Image('https://example.test/image.png'))
            ->setAltText('sample image')
            ->setOnClick(new OnClick(new OpenLink('https://example.test')));

        self::assertSame('image', $image->widgetKey());
        self::assertSame(
            [
                'imageUrl' => 'https://example.test/image.png',
                'altText' => 'sample image',
                'onClick' => [
                    'openLink' => [
                        'url' => 'https://example.test',
                    ],
                ],
            ],
            $image->toArray()
        );
    }
}
