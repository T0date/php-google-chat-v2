<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\CardsV2\Icon\CustomIcon;
use T0date\GoogleChat\CardsV2\Icon\ImageType;
use T0date\GoogleChat\CardsV2\Icon\KnownIcon;
use T0date\GoogleChat\CardsV2\Icon\KnownIconType;
use T0date\GoogleChat\CardsV2\Icon\MaterialIcon;

class IconTest extends TestCase
{
    /**
     * Verifies KnownIcon outputs knownIcon payload by enum value.
     */
    public function testKnownIconToArray(): void
    {
        $icon = new KnownIcon(KnownIconType::MULTIPLE_PEOPLE);

        self::assertSame(
            ['knownIcon' => 'MULTIPLE_PEOPLE'],
            $icon->toArray()
        );
    }

    /**
     * Verifies MaterialIcon outputs required and optional fields.
     */
    public function testMaterialIconToArrayWithOptionalFields(): void
    {
        $icon = new MaterialIcon('check_box', false, 300, 200);

        self::assertSame(
            [
                'materialIcon' => [
                    'name' => 'check_box',
                    'fill' => false,
                    'weight' => 300,
                    'grade' => 200,
                ],
            ],
            $icon->toArray()
        );
    }

    /**
     * Verifies MaterialIcon omits optional fields when they are null.
     */
    public function testMaterialIconToArrayWithoutOptionalFields(): void
    {
        $icon = new MaterialIcon('check_box');

        self::assertSame(
            [
                'materialIcon' => [
                    'name' => 'check_box',
                ],
            ],
            $icon->toArray()
        );
    }

    /**
     * Verifies CustomIcon outputs iconUrl payload.
     */
    public function testCustomIconToArray(): void
    {
        $icon = new CustomIcon('https://developers.google.com/workspace/chat/images/quickstart-app-avatar.png');

        self::assertSame(
            [
                'iconUrl' => 'https://developers.google.com/workspace/chat/images/quickstart-app-avatar.png',
            ],
            $icon->toArray()
        );
    }

    /**
     * Verifies Icon common optional fields are serialized.
     */
    public function testIconCommonFieldsToArray(): void
    {
        $icon = (new KnownIcon(KnownIconType::STAR))
            ->setAltText('Star icon')
            ->setImageType(ImageType::CIRCLE);

        self::assertSame(
            [
                'knownIcon' => 'STAR',
                'altText' => 'Star icon',
                'imageType' => 'CIRCLE',
            ],
            $icon->toArray()
        );
    }
}
