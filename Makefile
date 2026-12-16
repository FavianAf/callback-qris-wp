.PHONY: build up down restart logs ps migrate shell key routes deploy

build:
	docker compose build

up:
	docker compose up -d

down:
	docker compose down

restart:
	docker compose restart app

logs:
	docker compose logs -f app

ps:
	docker compose ps

migrate:
	docker compose exec app php artisan migrate --force

shell:
	docker compose exec app sh

# Buat APP_KEY (salin hasilnya ke .env)
key:
	docker compose run --rm --no-deps --entrypoint php app artisan key:generate --show

routes:
	docker compose exec app php artisan route:list

deploy:
	git pull
	docker compose build app
	docker compose up -d app
	docker compose exec app php artisan migrate --force