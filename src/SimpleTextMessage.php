<?php

declare(strict_types=1);

namespace T0date\GoogleChat;

use T0date\GoogleChat\Contracts\ChatMessageInterface;

class SimpleTextMessage implements ChatMessageInterface
{
    private readonly Message $message;

    /**
     * @param string $text Plain text message.
     */
    public function __construct(string $text)
    {
        $this->message = (new Message())->setText($text);
    }

    /**
     * Converts wrapped message to payload.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->message->toArray();
    }
}
