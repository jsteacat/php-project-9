# Анализатор страниц (PHP)

[![hexlet-check](https://github.com/jsteacat/php-project-9/actions/workflows/hexlet-check.yml/badge.svg)](https://github.com/jsteacat/php-project-9/actions)
[![lint](https://github.com/jsteacat/php-project-9/actions/workflows/lint.yml/badge.svg)](https://github.com/jsteacat/php-project-9/actions/workflows/lint.yml)

Создадите полноценное веб-приложение, которое выполняет запросы по сети и сохраняет данные в базу данных. Настроите CI и выполните деплой.

Учебный проект Хекслета: https://ru.hexlet.io/programs/php
Как это должно работать: https://files.hexlet.app/a/tefi04

Живой деплой: https://page-analyzer-bosf.onrender.com/

## Стек

- PHP 8.4+ (в Docker-образе — `php:8.4-cli`)
- Slim 4 + PSR-7 (`slim/psr7`) + PHP-DI + `slim/php-view` (MVC, шаблонизатор)
- PostgreSQL через `PDO` (`pdo_pgsql`)
- Guzzle + Symfony DomCrawler — загрузка и разбор проверяемых страниц
- PHP_CodeSniffer (PSR-12) для линта
- Tailwind CSS 4 (`@tailwindcss/cli` + `@tailwindcss/forms`, CSS — `public/assets/css/main.css`) — вёрстка утилитарными классами

## Установка

```bash
git clone https://github.com/jsteacat/php-project-9.git
cd php-project-9
```

Локальный PostgreSQL 18 (Postgres.app) — бинарники в `PATH`:

```bash
export PATH="/Applications/Postgres.app/Contents/Versions/18/bin:$PATH"
```

Дальше:

```bash
make setup       # composer install, сборка CSS, .env из .env.example
make db-create   # создаёт базу page_analyzer (createdb)
```

Переменные окружения — в `.env` (шаблон: `.env.example`):

| Переменная | Назначение |
|---|---|
| `APP_DEBUG` | подробные ошибки в ответе |
| `PORT` | порт встроенного сервера (по умолчанию `8000`) |
| `APP_URL` | базовый адрес приложения |
| `DATABASE_URL` | строка подключения в формате `postgresql://user:password@host:port/dbname` |

Формат `DATABASE_URL` одинаковый локально, в Docker и на Render: значение разбирается в DSN для `PDO`. В `.env.example` хост — `db` (сервис из `docker-compose.yml`, пользователь `hexlet`). Автопроверка копирует пример в `.env` и подключается из контейнера приложения. Локальный файл `.env` уже есть и не перезаписывается: для Postgres.app там остаётся `127.0.0.1`. Если `.env` создаётся заново через `make setup`, хост в нём нужно заменить на `127.0.0.1`. Внешний адрес Render (база → Connections → External Database URL) требует `?sslmode=require`, внутренний (Internal Database URL) — нет.

## Использование

```bash
make start        # http://localhost:8000
make build-css    # собрать Tailwind CSS в public/assets/css/main.css
npx tailwindcss --input assets/css/source.css --output public/assets/css/main.css --watch  # пересборка на каждое сохранение шаблона
make lint         # проверка стиля PSR-12
make lint-fix     # автоисправление стиля
make db-psql      # psql на локальной базе
make db-drop      # удалить локальную базу
make db-load      # применить database.sql (таблица urls)
```
Базу создаёт `make db-create`, схему таблицы `urls` — `make db-load`.

База в Docker вместо локального сервера: `make db-docker-start` / `make db-docker-stop`.

Стиль проверяется и в CI: workflow `.github/workflows/lint.yml` запускает `composer lint` на PHP 8.4 при push в любую ветку и в pull request. Без `make` те же проверки доступны как `composer lint` / `composer lint:fix`.

## Деплой на Render

Деплой ручной, Blueprint не используется: в дашборде создаются два ресурса — managed PostgreSQL и Docker web service из `Dockerfile` этого репозитория.

Живой деплой: https://page-analyzer-bosf.onrender.com/

1. **New → Postgres**: база на плане Free, регион запомнить. На странице базы → **Connections** скопировать **Internal Database URL**.
2. **New → Web Service**: этот репозиторий, ветка `main`, Language **Docker**, Dockerfile Path `./Dockerfile`, Instance Type **Free**, регион — тот же, что у базы (Internal URL работает только внутри одного региона).
3. Environment Variables: `DATABASE_URL` — Internal Database URL целиком, `APP_DEBUG` = `false`, `APP_URL` = адрес сервиса (`https://page-analyzer-bosf.onrender.com`). `PORT` не задавать: Render передаёт его сам (по умолчанию `10000`), `make start` слушает `0.0.0.0:$PORT`.
4. Advanced: Health Check Path `/`, Auto-Deploy **On Commit**.
5. Деплой идёт из ветки `main`.

---

<details>
<summary>Автоматические тесты Хекслета</summary>

Тесты запускаются на каждый коммит. За запуск отвечает файл `.github/workflows/hexlet-check.yml` — не удаляйте и не переименовывайте ни его, ни репозиторий.

</details>

## О Хекслете

[Хекслет](https://ru.hexlet.io/) — школа программирования: авторские программы обучения с практикой, поддержкой наставников и реальными проектами, которые остаются в резюме. Этот репозиторий — один из таких проектов.
