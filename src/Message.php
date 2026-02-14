<?php

declare(strict_types=1);

namespace T0date\GoogleChat;

use T0date\GoogleChat\Contracts\ChatMessageInterface;

class Message implements ChatMessageInterface
{
    private ?string $text = null;
    private ?string $fallbackText = null;
    /** @var array<int, array<string, mixed>>|null */
    private ?array $cardsV2 = null;
    private ?Thread $thread = null;
    /**
     * Temporary escape hatch for unsupported Message input fields.
     * Prefer typed setters when stable support is added.
     *
     * @var array<string, mixed>
     */
    private array $extraFields = [];

    /**
     * Creates an empty message object.
     */
    public function __construct()
    {
    }

    /**
     * Sets plain text content.
     *
     * @param string|null $text Plain text body.
     * @return self
     */
    public function setText(?string $text): self
    {
        $this->text = $text;

        return $this;
    }

    /**
     * Sets fallback text for clients that cannot render rich content.
     *
     * @param string|null $fallbackText Fallback text.
     * @return self
     */
    public function setFallbackText(?string $fallbackText): self
    {
        $this->fallbackText = $fallbackText;

        return $this;
    }

    /**
     * Sets cardsV2 rich content.
     *
     * @param array<int, array<string, mixed>> $cardsV2
     * @return self
     */
    public function setCardsV2(?array $cardsV2): self
    {
        $this->cardsV2 = $cardsV2;

        return $this;
    }

    public function setThread(?Thread $thread): self
    {
        $this->thread = $thread;

        return $this;
    }

    /**
     * Temporary support for unimplemented Message input fields.
     * Keys that are already managed by typed setters are ignored to avoid accidental overrides.
     *
     * @param array<string, mixed> $extraFields
     * @return self
     */
    public function setExtraFields(array $extraFields): self
    {
        $reservedKeys = [
            'text',
            'fallbackText',
            'cardsV2',
            'thread',
        ];

        foreach ($reservedKeys as $reservedKey) {
            unset($extraFields[$reservedKey]);
        }

        $this->extraFields = $extraFields;

        return $this;
    }

    /**
     * Converts message fields into Google Chat API payload.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [];

        if ($this->text !== null && $this->text !== '') {
            $payload['text'] = $this->text;
        }

        if ($this->fallbackText !== null && $this->fallbackText !== '') {
            $payload['fallbackText'] = $this->fallbackText;
        }

        if ($this->cardsV2 !== null && $this->cardsV2 !== []) {
            $payload['cardsV2'] = $this->cardsV2;
        }

        if ($this->thread !== null) {
            $payload['thread'] = $this->thread->toArray();
        }

        if ($this->extraFields !== []) {
            $payload = array_merge($payload, $this->extraFields);
        }

        return $payload;
    }
}
