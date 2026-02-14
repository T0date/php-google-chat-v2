<?php

declare(strict_types=1);

namespace T0date\GoogleChat;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use RuntimeException;
use T0date\GoogleChat\Contracts\ChatMessageInterface;
use Throwable;

class GoogleChatSender
{
    /**
     * @param ClientInterface $client HTTP client used for webhook requests.
     * @param MessageReplyOption|null $messageReplyOption Reply behavior for threadKey-based posting.
     */
    public function __construct(
        private readonly ClientInterface $client = new Client(),
        private readonly ?MessageReplyOption $messageReplyOption = null
    ) {
    }

    /**
     * Sends a message payload to a Google Chat incoming webhook URL.
     *
     * @param string $webhookUrl Incoming webhook endpoint URL.
     * @param ChatMessageInterface $message Message payload object.
     * @param string|null $requestId Idempotency key for create requests.
     * @param string|null $messageId Client-defined message ID.
     * @throws RuntimeException
     */
    public function send(
        string $webhookUrl,
        ChatMessageInterface $message,
        ?string $requestId = null,
        ?string $messageId = null
    ): void {
        $requestData = $this->buildRequestData($webhookUrl, $message, $requestId, $messageId);

        try {
            $response = $this->client->request('POST', $requestData['url'], [
                'json' => $requestData['json'],
                'headers' => [
                    'Content-Type' => 'application/json; charset=UTF-8',
                ],
                'timeout' => 10,
            ]);
        } catch (Throwable $e) {
            throw new RuntimeException('Failed to send request to Google Chat.', 0, $e);
        }

        if ($response->getStatusCode() >= 400) {
            throw new RuntimeException(
                sprintf('Google Chat returned status code %d.', $response->getStatusCode())
            );
        }
    }

    /**
     * Builds final request URL and JSON body for inspection before sending.
     *
     * @param string $webhookUrl Incoming webhook endpoint URL.
     * @param ChatMessageInterface $message Message payload object.
     * @param string|null $requestId Idempotency key for create requests.
     * @param string|null $messageId Client-defined message ID.
     * @return array{url: string, json: array<string, mixed>}
     */
    public function buildRequestData(
        string $webhookUrl,
        ChatMessageInterface $message,
        ?string $requestId = null,
        ?string $messageId = null
    ): array {
        $queryParams = [];

        if ($this->messageReplyOption !== null) {
            $queryParams['messageReplyOption'] = $this->messageReplyOption->value;
        }

        if ($requestId !== null && $requestId !== '') {
            $queryParams['requestId'] = $requestId;
        }

        if ($messageId !== null && $messageId !== '') {
            $queryParams['messageId'] = $messageId;
        }

        $requestUrl = $queryParams === []
            ? $webhookUrl
            : $this->appendQueryParams($webhookUrl, $queryParams);

        return [
            'url' => $requestUrl,
            'json' => $message->toArray(),
        ];
    }

    /**
     * @param array<string, string> $queryParams
     */
    private function appendQueryParams(string $webhookUrl, array $queryParams): string
    {
        $separator = str_contains($webhookUrl, '?') ? '&' : '?';

        return $webhookUrl . $separator . http_build_query($queryParams);
    }
}
