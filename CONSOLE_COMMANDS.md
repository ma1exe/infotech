# Консольные команды Yii2

## SMS команды

### Помощь
```bash
php yii help sms
php yii help sms/test
```

### Тестовая отправка SMS
```bash
# С параметрами по умолчанию
php yii sms/test

# С кастомными параметрами
php yii sms/test "+79991234567" "Ваше сообщение"
```

**Пример:**
```bash
docker-compose exec php php /app/yii sms/test "+79991234567" "Привет!"
```

### Проверка подписок
Отправит тестовые SMS всем подписчикам:
```bash
php yii sms/check-subscriptions
```

### Просмотр логов SMS
```bash
# Последние 20 логов (по умолчанию)
php yii sms/logs

# Последние 50 логов
php yii sms/logs 50
```

### Статистика SMS
Показывает количество отправленных SMS, распределение по номерам:
```bash
php yii sms/stats
```

## Миграции

### Применить миграции
```bash
php yii migrate
```

### Откатить миграцию
```bash
php yii migrate/down
```

### Создать новую миграцию
```bash
php yii migrate/create название_миграции
```

## Стандартные команды Yii2

### Очистка кеша
```bash
php yii cache/flush-all
```

### Список всех команд
```bash
php yii help
```

## Использование в Docker

Все команды нужно запускать через `docker-compose exec php`:

```bash
docker-compose exec php php /app/yii sms/test
docker-compose exec php php /app/yii sms/stats
docker-compose exec php php /app/yii sms/logs
docker-compose exec php php /app/yii migrate
```

## Примеры использования

### Проверить работу SMS после добавления подписки
```bash
# 1. Проверить наличие подписок
docker-compose exec php php /app/yii sms/stats

# 2. Отправить тестовые уведомления
docker-compose exec php php /app/yii sms/check-subscriptions

# 3. Посмотреть логи
docker-compose exec php php /app/yii sms/logs
```

### Отладка SMS
```bash
# Отправить тестовое SMS
docker-compose exec php php /app/yii sms/test "+79991234567" "Test"

# Посмотреть что отправилось
docker-compose exec php php /app/yii sms/logs 5
```
