<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use T0date\GoogleChat\GoogleChatSender;
use T0date\GoogleChat\Message;
use T0date\GoogleChat\MessageReplyOption;
use T0date\GoogleChat\Thread;

$webhookUrl = getenv('GOOGLE_CHAT_WEBHOOK_URL');

if ($webhookUrl === false || $webhookUrl === '') {
    fwrite(STDERR, "GOOGLE_CHAT_WEBHOOK_URL is not set.\n");
    exit(1);
}

$sender = new GoogleChatSender(messageReplyOption: MessageReplyOption::REPLY_MESSAGE_FALLBACK_TO_NEW_THREAD);
$threadKey = 'sample-thread-key-' . time();

$sender->send(
    $webhookUrl,
    (new Message())
        ->setText('First message in thread')
        ->setThread((new Thread())->setThreadKey($threadKey))
);

$sender->send(
    $webhookUrl,
    (new Message())
        ->setText('Second message in same thread')
        ->setThread((new Thread())->setThreadKey($threadKey))
);

echo "Messages sent.\n";
