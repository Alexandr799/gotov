## Быстрый старт

### Развернуть проект
1) Установить зависимости (в контейнере php):
```bash
docker-compose exec php composer install
```
2) Применить миграции и сиды:
```bash
docker-compose exec php php artisan migrate --seed
```
3) Запустить проект (nginx на 8080):
```bash
docker-compose up -d
```

### Документация API (Scramble)
- UI: `http://localhost:8080/docs/api#/`
- JSON: `storage/api-docs/api-docs.json`

### Тесты
- Все тесты:
```bash
docker-compose exec php php artisan test
```
- Конкретный класс:
```bash
docker-compose exec php php artisan test tests/Feature/CharityProjectApiTest.php
```
- Подробнее о тестах и покрытии: `TESTING.md`.
