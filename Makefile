SHELL := /bin/bash

FILE ?= simple_text_message.php

.PHONY: setup test lint fix stan cs example

setup:
	docker compose run --rm php composer install

test:
	docker compose run --rm php composer test

lint:
	docker compose run --rm php composer lint

fix:
	docker compose run --rm php composer fix

stan:
	docker compose run --rm php composer stan

cs:
	docker compose run --rm php composer cs

example:
	docker compose run --rm -e GOOGLE_CHAT_WEBHOOK_URL php php examples/$(FILE).php
