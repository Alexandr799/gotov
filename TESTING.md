# Тестирование

## Используемые инструменты

- **PHPUnit** - стандартный фреймворк для тестирования в Laravel
- **RefreshDatabase** - трейт для очистки базы данных перед каждым тестом
- **Feature-тесты** - тестирование API endpoints через HTTP запросы

## Структура тестов

Тесты находятся в директории `tests/Feature/`:

- `CharityProjectApiTest.php` - тесты для API проектов благотворительности
- `DonationApiTest.php` - тесты для API пожертвований

## Запуск тестов

### Запуск всех тестов

```bash
docker-compose exec php php artisan test
```

или

```bash
docker-compose exec php vendor/bin/phpunit
```

### Запуск конкретного тестового класса

```bash
docker-compose exec php php artisan test tests/Feature/CharityProjectApiTest.php
```

### Запуск конкретного теста

```bash
docker-compose exec php php artisan test --filter test_can_get_list_of_active_projects
```

### Запуск с покрытием кода (если настроено)

```bash
docker-compose exec php php artisan test --coverage
```

## Покрытие тестами

### CharityProjectApiTest

- ✅ Получение списка активных проектов (по умолчанию)
- ✅ Фильтрация по статусу
- ✅ Фильтрация по дате запуска
- ✅ Сортировка проектов
- ✅ Пагинация (по умолчанию 3, максимум 10)
- ✅ Получение проекта по slug
- ✅ Обработка несуществующих проектов (404)
- ✅ Черновики не показываются в публичном API

### DonationApiTest

- ✅ Создание пожертвования
- ✅ Создание пожертвования с комментарием
- ✅ Создание пожертвования с датой
- ✅ Валидация обязательных полей
- ✅ Валидация суммы (должна быть положительной)
- ✅ Валидация существования проекта
- ✅ Валидация даты (не может быть в будущем)
- ✅ Валидация длины комментария
- ✅ Автоматическое обновление общей суммы проекта
- ✅ Автоматическая установка даты пожертвования

## Стандартный подход

Используем стандартный подход Laravel для Feature-тестов:

1. **TestCase** - базовый класс для всех тестов
2. **RefreshDatabase** - очистка БД перед каждым тестом
3. **getJson() / postJson()** - методы для отправки HTTP запросов к API
4. **assertStatus()** - проверка HTTP статуса ответа
5. **assertJson()** - проверка структуры и содержимого JSON ответа
6. **assertDatabaseHas()** - проверка данных в базе данных

## Пример теста

```php
public function test_can_get_list_of_active_projects(): void
{
    $project = CharityProject::factory()->create(['status' => 'active']);

    $response = $this->getJson('/api/charity-projects');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => ['name', 'slug', 'short_description', 'status', 'start_date']
            ]
        ]);
}
```

