PORT ?= 8000
PGHOST ?= 127.0.0.1
PGPORT ?= 5432
DB_NAME ?= page_analyzer

install: ## Install PHP and npm dependencies
	composer install
	npm ci

build-css: ## Build Tailwind CSS into public/assets/css/main.css
	npm run build:css

setup: install build-css ## Prepare the app for the tests
	@test -f .env || cp .env.example .env

build: install build-css ## Build the image on render

start: db-schema ## Run the app on http://localhost:$(PORT)
	PHP_CLI_SERVER_WORKERS=5 php -S 0.0.0.0:$(PORT) -t public public/index.php

db-create: ## Create the local database (createdb from PATH)
	createdb -h $(PGHOST) -p $(PGPORT) $(DB_NAME) || echo "база $(DB_NAME) уже существует"

db-schema: ## Apply database.sql through PDO (no psql needed, works on Render)
	@set -a; \
	if [ -z "$${DATABASE_URL}" ] && [ -f .env ]; then . ./.env; fi; \
	set +a; \
	php -r 'require "vendor/autoload.php"; App\Database::connect()->exec(file_get_contents("database.sql"));'
	@echo "schema applied from database.sql"

db-load: ## Load the database schema from database.sql
	@set -a; . ./.env; set +a; psql -a -d "$$DATABASE_URL" -f database.sql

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

.PHONY: install build-css setup build start db-create db-schema db-load db-drop db-psql db-docker-start db-docker-stop lint lint-fix
