PORT ?= 8000
PGHOST ?= 127.0.0.1
PGPORT ?= 5432
DB_NAME ?= page_analyzer

setup: ## Install dependencies, build CSS, and create the local env file
	composer install
	npm ci
	npm run build
	@test -f .env || cp .env.example .env

build: ## Production build called by the Dockerfile
	composer install --no-dev --optimize-autoloader
	npm ci
	npm run build

assets: ## Build Tailwind CSS into public/css/app.css
	npm run build

assets-watch: ## Rebuild Tailwind CSS on template changes
	npm run watch

start: ## Run the app on http://localhost:$(PORT)
	PHP_CLI_SERVER_WORKERS=5 php -S 0.0.0.0:$(PORT) -t public public/index.php

db-create: ## Create the local database (createdb from PATH)
	createdb -h $(PGHOST) -p $(PGPORT) $(DB_NAME) || echo "база $(DB_NAME) уже существует"

db-drop: ## Drop the local database
	dropdb -h $(PGHOST) -p $(PGPORT) --if-exists $(DB_NAME)

db-psql: ## Open psql on the local database
	psql -h $(PGHOST) -p $(PGPORT) -d $(DB_NAME)

db-docker-start: ## Fallback: PostgreSQL 16 in Docker instead of a local server
	docker compose up -d db

db-docker-stop: ## Stop the Docker database
	docker compose down

lint: ## Check the code style (PSR-12)
	./vendor/bin/phpcs --standard=phpcs.xml

lint-fix: ## Fix the code style automatically
	./vendor/bin/phpcbf --standard=phpcs.xml

.PHONY: setup build assets assets-watch start db-create db-drop db-psql db-docker-start db-docker-stop lint lint-fix
