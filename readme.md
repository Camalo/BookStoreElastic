Консольное приложение для поиска и отображения книг с использованием **Elasticsearch**.  
Проект построен по принципам **Чистой архитектуры** и разделён на слои: `Domain`, `Application`, `Infrastructure`, `Presentation`.

---

## 🚀 Возможности

- Поиск книг по названию (с поддержкой нечёткого поиска).
- Фильтрация по:
  - категории,
  - минимальной цене,
  - максимальной цене,
  - наличию на складе.
- Отображение результатов в виде таблицы в консоли.
- Загрузка данных в Elasticsearch из JSON.

---

## 📂 Структура проекта

```
src/
Domain/ # Доменные модели (Book, Stock, StockCollection, Sku)
Application/ # Сценарии (UseCase) и DTO
Infrastructure/ # Репозитории и провайдеры данных
Presentation/ # CLI-команды, парсинг аргументов и рендеринг
index.php # Точка входа
books.json # Источник данных
```

---

## ⚙️ Установка

1. Установите зависимости:

```bash
composer install
```

2. Настройте переменные окружения в .env (пример):

```
ELASTIC_HOST=elasticsearch:9200
ELASTIC_INDEX=products
SEARCH_SIZE=100
```

Используйте то же названия для индекса, что и в books.json. Также не форматируйте books.json.

3. Поднимите контейнеры (если используете Docker):

```bash
docker-compose up -d
```

## Поиск книг

Минимальный пример (обязательный параметр — --query):

``` bash
php src/index.php --query="рыцори"
```

Дополнительные параметры

- `--category="Исторический роман"`
- `--minPrice=500`
- `--maxPrice=2000`

Пример комплексного запроса:

``` bash
php src/index.php --query="рыцори" --category="Исторический роман" --minPrice=500 --maxPrice=2000
```

🛠️ Используемые технологии

- PHP 8.4
- Elasticsearch (через официальный клиент elastic/elasticsearch)