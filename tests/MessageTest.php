<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use PHPUnit\Framework\TestCase;
use T0date\GoogleChat\Message;
use T0date\GoogleChat\SimpleTextMessage;
use T0date\GoogleChat\Thread;

class MessageTest extends TestCase
{
    /**
     * Verifies SimpleTextMessage delegates payload creation to Message.
     */
    public function testSimpleTextMessageDelegatesToMessage(): void
    {
        $simple = new SimpleTextMessage('hello');
        $message = (new Message())->setText('hello');

        self::assertSame($message->toArray(), $simple->toArray());
    }

    /**
     * Verifies fallbackText is included in payload when set.
     */
    public function testMessageCanIncludeFallbackText(): void
    {
        $message = (new Message())
            ->setFallbackText('fallback')
            ->setCardsV2([
                [
                    'cardId' => 'sample-card',
                    'card' => ['sections' => []],
                ],
            ]);

        self::assertSame('fallback', $message->toArray()['fallbackText'] ?? null);
    }

    /**
     * Verifies thread is included in payload when set.
     */
    public function testMessageCanIncludeThread(): void
    {
        $message = (new Message())
            ->setText('hello')
            ->setThread(
                (new Thread())
                    ->setThreadKey('sample-thread')
            );

        self::assertSame(
            [
                'text' => 'hello',
                'thread' => [
                    'threadKey' => 'sample-thread',
                ],
            ],
            $message->toArray()
        );
    }

    /**
     * Verifies temporary extraFields support and reserved key protection.
     */
    public function testMessageCanIncludeExtraFields(): void
    {
        $message = (new Message())
            ->setText('hello')
            ->setExtraFields([
                'privateMessageViewer' => [
                    'name' => 'users/123',
                ],
                'text' => 'overridden',
            ]);

        self::assertSame(
            [
                'text' => 'hello',
                'privateMessageViewer' => [
                    'name' => 'users/123',
                ],
            ],
            $message->toArray()
        );
    }
}
