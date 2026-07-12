# WordPress Company Catalog

Тестовый WordPress-проект: каталог компаний с фильтрацией по стране и виду деятельности.

## Архитектура

Проект разделён на две независимые части:

- `company-catalog` — плагин с бизнес-логикой: CPT, таксономии, ACF-поля и фильтрация основного архивного запроса;
- `company-directory` — тема с шаблонами, карточками, адаптивными стилями и Vite-сборкой.

Так данные каталога не зависят от активной темы, а отображение можно менять отдельно.

## Требования

- Docker Desktop и Docker Compose;
- Node.js 20.19+ или 22.12+ и npm;
- PHP 8.1+ и Composer 2 — только для локальной проверки PHP-кода.

## Быстрый запуск

```bash
cp .env.example .env
./bin/setup.sh
```

После установки:

- сайт: `http://localhost:8080`;
- админка: `http://localhost:8080/wp-admin`;
- логин: `admin`;
- пароль: `admin`.

Значения можно изменить в `.env` до запуска.

Для добавления демонстрационных компаний:

```bash
./bin/create-demo-content.sh
```

## Ручной запуск

```bash
cp .env.example .env
docker compose up -d
```

Затем завершите стандартную установку WordPress в браузере и активируйте:

1. плагин **Advanced Custom Fields**;
2. плагин **Company Catalog**;
3. тему **Company Directory**.

ACF не включён в репозиторий из-за внешней лицензии и устанавливается отдельно. Для задания достаточно бесплатной версии ACF.

## Frontend

Исходники темы:

```text
wp-content/themes/company-directory/resources/
├── js/app.js
└── scss/app.scss
```

Установка зависимостей:

```bash
npm install
```

Dev-сборка с отслеживанием изменений:

```bash
npm run dev
```

Production-сборка:

```bash
npm run build
```

Тема читает Vite manifest и подключает собранные файлы из `assets/dist`. Production-ассеты уже включены в репозиторий, поэтому тема отображается корректно сразу после активации.

Для подключения Vite dev server добавьте в `wp-config.php`:

```php
define( 'COMPANY_DIRECTORY_VITE_DEV_SERVER', 'http://localhost:5173' );
```

## Проверка качества кода

Установка PHP-зависимостей:

```bash
composer install
```

Проверка WordPress Coding Standards:

```bash
composer lint
```

Автоматическое исправление части нарушений:

```bash
composer fix:php
```

Проверка JavaScript:

```bash
npm run lint
```

Полная локальная проверка:

```bash
composer lint && npm run lint && npm run build
```

## Функциональность

После активации плагина в админке появляется раздел **Компании**.

Для компании доступны:

- название;
- логотип;
- описание;
- официальный сайт;
- страна;
- один или несколько видов деятельности.

Архив каталога доступен по адресу:

```text
/companies/
```

Фильтрация работает через GET-параметры:

```text
/companies/?country=germany&activity=technology
```

Это сохраняет доступность без JavaScript, позволяет делиться URL и корректно работает с пагинацией.

## Безопасность

- входные GET-параметры очищаются через WordPress API;
- текст, URL и HTML-атрибуты экранируются при выводе;
- архив изменяется только через основной `WP_Query`;
- внешний URL открывается с `rel="noopener noreferrer"`;
- ACF-поля регистрируются программно и воспроизводимы между окружениями.

## Полезные команды

```bash
docker compose up -d
docker compose down
docker compose down -v
docker compose logs -f wordpress
```

Команда `docker compose down -v` удаляет локальную базу и файлы WordPress из Docker volumes.
