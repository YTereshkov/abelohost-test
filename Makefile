.PHONY: dcomposer up down install schema seed setup logs css

dcomposer:
	docker compose exec -e HOME=/tmp -u "$$(id -u):$$(id -g)" app composer $(CMD)

up:
	docker compose up -d --build

down:
	docker compose down

install:
	docker compose exec -e HOME=/tmp -u "$$(id -u):$$(id -g)" app composer install --no-interaction

schema:
	docker compose exec -T db sh -c 'exec mysql -u"$$MYSQL_USER" -p"$$MYSQL_PASSWORD" "$$MYSQL_DATABASE"' < database/schema.sql

seed:
	docker compose exec -T app php scripts/seed.php

setup: up install schema seed

logs:
	docker compose logs -f --tail=80

css:
	npm run build:css
