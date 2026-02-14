<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Action\OnClose;
use T0date\GoogleChat\CardsV2\Action\OpenAs;
use T0date\GoogleChat\CardsV2\Action\OpenLink;

class OpenLinkTest extends TestCase
{
    public function testOpenLinkToArrayWithOptionalFields(): void
    {
        $openLink = (new OpenLink('https://example.test'))
            ->setOpenAs(OpenAs::OVERLAY)
            ->setOnClose(OnClose::RELOAD);

        self::assertSame(
            [
                'url' => 'https://example.test',
                'openAs' => 'OVERLAY',
                'onClose' => 'RELOAD',
            ],
            $openLink->toArray()
        );
    }
}
