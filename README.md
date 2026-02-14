# php-google-chat-v2

A PHP library template for Google Chat Incoming Webhooks.

## Requirements

- Docker
- Docker Compose

## Development Workflow

1. Install dependencies

```bash
make setup
```

2. Run tests

```bash
make test
```

3. Run static analysis and coding style checks

```bash
make lint
```

4. Apply formatting fixes (when needed)

```bash
make fix
```

## Common Commands

- `make setup`: `composer install`
- `make test`: Run PHPUnit
- `make stan`: Run PHPStan
- `make cs`: Run PHP-CS-Fixer in dry-run mode
- `make lint`: `test + stan + cs`
- `make fix`: Apply PHP-CS-Fixer fixes
- `make example FILE=simple_text_message`: Run any script under `examples/`

## Usage

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use T0date\GoogleChat\GoogleChatSender;
use T0date\GoogleChat\Message;

$sender = new GoogleChatSender();
$sender->send(
    'https://chat.googleapis.com/v1/spaces/xxx/messages?key=xxx&token=xxx',
    (new Message())->setText('Hello from php-google-chat-v2')
);
```

## Notes

- `DecoratedText.icon` is deprecated in Google Chat Cards v2. This library intentionally does not implement it.
