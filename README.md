# Laravel Books CRUD

Простое CRUD-приложение на Laravel: книги и авторы (связь `belongsTo` / `hasMany`).

## Запуск

```bash
cp .env.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
```

Открыть в браузере: http://localhost/books

## Структура

- `Author` — автор (имя, страна)
- `Book` — книга (название, год, описание, автор)
- `BookSeeder` — 5 авторов и 10 книг

Чистый PHP + Blade, без JS-фреймворков и препроцессоров.
