# Products Catalog API + UI

Тестовый проект на Laravel с каталогом товаров, фильтрацией, сортировкой и пагинацией.

## Что реализовано

- Таблицы `categories` и `products` (с внешним ключом `products.category_id`).
- HTTP endpoint `GET /api/products` с фильтрами и сортировкой.
- Web-страница `GET /products` с теми же фильтрами, таблицей товаров и пагинацией.
- Seeder `ProductCatalogSeeder`, который заполняет БД случайными данными.

## Структура товара

Поля `products`:

- `id`
- `name` (индексировано)
- `price` (`decimal(10,2)`)
- `category_id` (FK на `categories.id`)
- `in_stock` (`boolean`)
- `rating` (`float`, диапазон 0..5)
- `created_at`
- `updated_at`

## API: `GET /api/products`

### Query-параметры фильтрации

- `q` — поиск по подстроке в `name` (`LIKE %q%`)
- `price_from`
- `price_to`
- `category_id`
- `in_stock` (`true/false`, `1/0`)
- `rating_from`

### Сортировка (`sort`)

Допустимые значения:

- `price_asc`
- `price_desc`
- `rating_desc`
- `newest` (по `created_at desc`, значение по умолчанию)

### Пагинация

- `per_page` — размер страницы (1..100, по умолчанию 15)
- `page` — номер страницы (стандартный параметр Laravel)

Пример запроса:

```http
GET /api/products?q=phone&price_from=100&price_to=1000&category_id=1&in_stock=1&rating_from=4&sort=price_asc&per_page=20&page=1
```

## Web-интерфейс

Откройте:

- `GET /products`

На странице доступны:

- все фильтры из API,
- выбор сортировки,
- выбор количества элементов на страницу,
- таблица результатов + пагинация.

## Установка и запуск

1. Установить зависимости:

```bash
composer install
```

2. Настроить окружение:

```bash
cp .env.example .env
php artisan key:generate
```

3. Настроить БД в `.env`.

4. Выполнить миграции и сиды:

```bash
php artisan migrate --seed
```

5. Запустить приложение:

```bash
php artisan serve
```

## Сидер

Основной сидер:

- `Database\Seeders\ProductCatalogSeeder`

Что делает:

- создает набор категорий,
- генерирует 300 случайных товаров через `ProductFactory`.

Можно запустить отдельно:

```bash
php artisan db:seed --class=ProductCatalogSeeder
```
