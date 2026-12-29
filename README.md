# docker-compose-training

Лабораторная работа по Docker Compose. В проекте развёрнут PHP-сайт, MySQL,
phpMyAdmin и добавлен собственный образ PostgreSQL с начальными данными.
Веб-приложение читает обе базы и выводит их на одной странице.

## Состав стека

| Сервис | Образ / сборка | Назначение | Порт на хосте |
|---|---|---|---:|
| `www` | `Dockerfile`, `php:8.2-apache` | PHP 8.2, расширения mysqli, pdo_mysql, pgsql, pdo_pgsql | 8001 |
| `db` | `mysql:8.0` | MySQL, база `myDb`, таблица `Person` из `dump/myDb.sql` | 3306 |
| `phpmyadmin` | `phpmyadmin:latest` | веб-интерфейс администрирования MySQL | 8000 |
| `postgresql` | `ghcr.io/d1nya09/docker-lab-postgres:1.0` | PostgreSQL 16 с таблицей `employees`, собран по `postgres/Dockerfile` | 5432 |

`www` запускается только после успешной проверки состояния обеих СУБД.
MySQL и PostgreSQL работают в общей сети `backend`, данные сохраняются в именованных
томах `persistent` и `pgdata`. Контейнеры имеют политику `restart: unless-stopped`.

Исходное приложение и дамп MySQL оставлены в проекте. В `Dockerfile` обновлена
версия PHP и добавлены драйверы для двух баз. В `www/index.php` сохранён прежний
вывод MySQL, а ниже добавлен безопасный вывод строк PostgreSQL.

## Данные PostgreSQL

Образ `postgres/Dockerfile` основан на `postgres:16-alpine`. При первой инициализации
контейнера выполняется `postgres/init/01_init.sql`: создаётся таблица `employees`
(`id`, `name`, `position`) и добавляются сотрудники Алексей Волков, Мария Соколова,
Иван Петров. Данные не лежат в общем томе MySQL и существуют только в PostgreSQL.

Имя образа в `docker-compose.yml` соответствует опубликованному в GitHub Container
Registry. В сервисе также указан контекст `./postgres`, поэтому образ можно собрать
локально той же командой:

```bash
docker compose build postgresql
```

## Запуск

Нужен Docker Desktop с запущенным Docker Engine и плагином Compose v2.
Из корня репозитория:

```bash
docker compose up -d --build
docker compose ps
```

После первой сборки скачиваются базовые образы и устанавливаются расширения PHP.
После запуска доступны:

- приложение — <http://localhost:8001>;
- phpMyAdmin — <http://localhost:8000>;
- MySQL — `127.0.0.1:3306`, база `myDb`, пользователь `user`, пароль `test`;
- PostgreSQL — `127.0.0.1:5432`, база `labdb`, пользователь `labuser`, пароль `labpass`.

В phpMyAdmin логин можно не указывать: сервер `db` и пользователь `user` заданы
переменными окружения. Учётные данные и пароли в репозитории — учебные; это не
production-конфигурация.

## Проверка

```bash
docker compose ps
docker compose logs --tail=40 www postgresql
curl -sS http://localhost:8001/ | grep -E 'MySQL|PostgreSQL|Сотрудники|Алексей|William'
docker exec docker-lab-postgresql-1 psql -U labuser -d labdb -c 'TABLE employees;'
docker exec docker-lab-www-1 php -m | grep -E 'mysqli|pgsql|PDO'
```

На странице должны одновременно присутствовать зелёные сообщения о подключении к
MySQL и PostgreSQL, таблица `Person` с William, Marc, John и таблица `employees`
с тремя сотрудниками. Конкретные имена контейнеров можно узнать в `docker compose ps`.

Остановить проект:

```bash
docker compose down
```

Удалить также тома и при следующем запуске заново инициализировать обе базы:

```bash
docker compose down -v
docker compose up -d --build
```

## Файлы

```text
.
├── docker-compose.yml
├── Dockerfile
├── dump/myDb.sql
├── postgres/
│   ├── Dockerfile
│   └── init/01_init.sql
├── www/index.php
└── .github/workflows/docker.yml
```

`docker.yml` при каждом push собирает стек в Ubuntu runner, запускает все четыре
контейнера, ждёт HTTP 200 на порту приложения, проверяет наличие данных из обеих
БД, сохраняет журналы и публикует образ PostgreSQL в GHCR.
