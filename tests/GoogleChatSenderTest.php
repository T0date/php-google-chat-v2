<?php

declare(strict_types=1);

namespace T0date\GoogleChat\Tests;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use T0date\GoogleChat\GoogleChatSender;
use T0date\GoogleChat\Message;
use T0date\GoogleChat\MessageReplyOption;

class GoogleChatSenderTest extends TestCase
{
    /**
     * Verifies that send() issues a POST request with expected JSON payload.
     */
    public function testSendRequestsPostWithJsonPayload(): void
    {
        $client = $this->createMock(ClientInterface::class);
        $client->expects(self::once())
            ->method('request')
            ->with(
                'POST',
                'https://example.test/webhook',
                self::callback(static function (array $options): bool {
                    return isset($options['json']['text']) && $options['json']['text'] === 'hello';
                })
            )
            ->willReturn(new Response(200));

        $sender = new GoogleChatSender($client);
        $sender->send('https://example.test/webhook', (new Message())->setText('hello'));
    }

    /**
     * Verifies that send() throws RuntimeException on HTTP error status.
     */
    public function testSendThrowsRuntimeExceptionOnHttpErrorStatus(): void
    {
        $client = $this->createMock(ClientInterface::class);
        $client->method('request')->willReturn(new Response(500));

        $sender = new GoogleChatSender($client);

        $this->expectException(RuntimeException::class);
        $sender->send('https://example.test/webhook', (new Message())->setText('hello'));
    }

    /**
     * Verifies that send() appends messageReplyOption query parameter when provided.
     */
    public function testSendCanAppendMessageReplyOption(): void
    {
        $client = $this->createMock(ClientInterface::class);
        $client->expects(self::once())
            ->method('request')
            ->with(
                'POST',
                'https://example.test/webhook?messageReplyOption=REPLY_MESSAGE_FALLBACK_TO_NEW_THREAD',
                self::callback(static function (array $options): bool {
                    return isset($options['json']['text']) && $options['json']['text'] === 'hello';
                })
            )
            ->willReturn(new Response(200));

        $sender = new GoogleChatSender($client, MessageReplyOption::REPLY_MESSAGE_FALLBACK_TO_NEW_THREAD);
        $sender->send('https://example.test/webhook', (new Message())->setText('hello'));
    }

    /**
     * Verifies query parameter is appended with "&" when webhook URL already has a query string.
     */
    public function testSendCanAppendMessageReplyOptionToUrlWithExistingQuery(): void
    {
        $client = $this->createMock(ClientInterface::class);
        $client->expects(self::once())
            ->method('request')
            ->with(
                'POST',
                'https://example.test/webhook?key=abc&messageReplyOption=REPLY_MESSAGE_OR_FAIL',
                self::callback(static function (array $options): bool {
                    return isset($options['json']['text']) && $options['json']['text'] === 'hello';
                })
            )
            ->willReturn(new Response(200));

        $sender = new GoogleChatSender($client, MessageReplyOption::REPLY_MESSAGE_OR_FAIL);
        $sender->send('https://example.test/webhook?key=abc', (new Message())->setText('hello'));
    }

    /**
     * Verifies that send() appends requestId and messageId query parameters when provided.
     */
    public function testSendCanAppendRequestIdAndMessageId(): void
    {
        $client = $this->createMock(ClientInterface::class);
        $client->expects(self::once())
            ->method('request')
            ->with(
                'POST',
                'https://example.test/webhook?requestId=req-123&messageId=client-message-1',
                self::callback(static function (array $options): bool {
                    return isset($options['json']['text']) && $options['json']['text'] === 'hello';
                })
            )
            ->willReturn(new Response(200));

        $sender = new GoogleChatSender($client);
        $sender->send(
            'https://example.test/webhook',
            (new Message())->setText('hello'),
            'req-123',
            'client-message-1'
        );
    }

    /**
     * Verifies that send() appends all configured query parameters together.
     */
    public function testSendCanAppendReplyOptionAndPerRequestIdsTogether(): void
    {
        $client = $this->createMock(ClientInterface::class);
        $client->expects(self::once())
            ->method('request')
            ->with(
                'POST',
                'https://example.test/webhook?messageReplyOption=REPLY_MESSAGE_OR_FAIL&requestId=req-123&messageId=client-message-1',
                self::callback(static function (array $options): bool {
                    return isset($options['json']['text']) && $options['json']['text'] === 'hello';
                })
            )
            ->willReturn(new Response(200));

        $sender = new GoogleChatSender($client, MessageReplyOption::REPLY_MESSAGE_OR_FAIL);
        $sender->send(
            'https://example.test/webhook',
            (new Message())->setText('hello'),
            'req-123',
            'client-message-1'
        );
    }

    /**
     * Verifies request data can be inspected before sending.
     */
    public function testBuildRequestData(): void
    {
        $sender = new GoogleChatSender(
            $this->createMock(ClientInterface::class),
            MessageReplyOption::REPLY_MESSAGE_OR_FAIL
        );

        $requestData = $sender->buildRequestData(
            'https://example.test/webhook',
            (new Message())->setText('hello'),
            'req-123',
            'client-message-1'
        );

        self::assertSame(
            'https://example.test/webhook?messageReplyOption=REPLY_MESSAGE_OR_FAIL&requestId=req-123&messageId=client-message-1',
            $requestData['url']
        );
        self::assertSame(['text' => 'hello'], $requestData['json']);
    }
}
