# Интеграция с HostCMS - Руководство по настройке

## Обзор

Система интеграции обеспечивает автоматическое обновление каталога дверей между основным сайтом HostCMS (royaldoors.shop) и Django системой замеров. Интеграция работает в двух направлениях:

1. **Django → HostCMS**: Запросы данных о дверях в реальном времени
2. **HostCMS → Django**: Уведомления о новых/измененных дверях через webhook

## Архитектура интеграции

```
┌─────────────────┐    API запросы    ┌─────────────────┐
│                 │ ←──────────────── │                 │
│   HostCMS       │                   │   Django        │
│ (royaldoors.shop│ ──────────────→   │   (замеры)      │
│                 │   Webhook         │                 │
└─────────────────┘    уведомления    └─────────────────┘
```

### Компоненты интеграции

1. **API эндпоинт** (`/api/door-info/`) - получение данных о дверях
2. **Webhook эндпоинт** (`/api/hostcms-webhook/`) - получение уведомлений об изменениях
3. **Команда синхронизации** (`sync_doors_hostcms`) - пакетная синхронизация
4. **Кеширование** - Redis/Memcached для ускорения запросов
5. **Локальная база** (`DoorCatalog`) - кеш каталога дверей

## Настройка Django системы

### 1. Переменные окружения (.env)

```bash
# HostCMS интеграция
HOSTCMS_API_URL=https://royaldoors.shop/api_doors.php
HOSTCMS_SYNC_ENABLED=True
HOSTCMS_TIMEOUT=5
HOSTCMS_WEBHOOK_SECRET=your_secret_key_here

# Кеширование (рекомендуется Redis)
CACHE_URL=redis://127.0.0.1:6379/1
```

### 2. Применение миграций

```bash
python manage.py migrate
```

### 3. Настройка автоматической синхронизации

#### Windows (Task Scheduler):
```powershell
# Запуск скрипта настройки
.\setup_sync_task.ps1
```

#### Linux (cron):
```bash
# Добавить в crontab:
0 */1 * * * /path/to/your/venv/bin/python /path/to/your/project/sync_doors_cron.py
```

## Настройка HostCMS

### 1. Загрузка файлов webhook

Скопировать файл `webhook_notify.php` в корневую директорию HostCMS:
```
/path/to/hostcms/www/royaldoors.shop/webhook_notify.php
```

### 2. Настройка секретного ключа

В файле `webhook_notify.php` установить тот же секретный ключ:
```php
$webhook_secret = 'your_secret_key_here'; // Должен совпадать с Django
```

### 3. Регистрация webhook хуков

Добавить в конфигурацию HostCMS (зависит от версии):

#### HostCMS 6+:
```php
// В modules/shop/config/config.php или аналогичном файле
Core_Event::attach('shop_item.onAfterRedeclaredInsert', 'onShopItemCreate');
Core_Event::attach('shop_item.onAfterRedeclaredUpdate', 'onShopItemUpdate'); 
Core_Event::attach('shop_item.onBeforeRedeclaredDelete', 'onShopItemDelete');
```

### 4. Тестирование webhook

Перейти по URL:
```
https://royaldoors.shop/webhook_notify.php?test_webhook=true
```

## Использование

### Автозаполнение в формах

После настройки интеграции автозаполнение работает автоматически:

1. Пользователь вводит артикул двери
2. JavaScript отправляет запрос на `/api/door-info/`
3. API сначала проверяет локальную базу Django
4. Если не найдено - запрашивает с HostCMS
5. Новые данные сохраняются в локальную базу
6. Форма автоматически заполняется

### Мониторинг интеграции

#### Статистика кеша:
```
GET /api/cache-stats/
```

#### Ручная синхронизация:
```bash
# Синхронизация одной двери
python manage.py sync_doors_hostcms --article A001002

# Полная синхронизация
python manage.py sync_doors_hostcms --full-sync

# Обновление существующих
python manage.py sync_doors_hostcms
```

#### Тестирование интеграции:
```bash
python test_integration.py
```

## Workflow обработки новых дверей

### Когда администратор добавляет новую дверь в HostCMS:

1. **HostCMS** создает новый товар
2. **Webhook** автоматически уведомляет Django систему
3. **Django** получает уведомление и сохраняет дверь в локальную базу
4. **Кеш** автоматически очищается для этого артикула
5. **Пользователи** сразу могут найти новую дверь через автозаполнение

### Если webhook недоступен:

1. **Django** запрашивает данные напрямую из HostCMS API
2. **Автоматически** сохраняет новую дверь в локальную базу
3. **Кеширует** результат на 5 минут

### Резервная синхронизация:

- **Каждый час** запускается автоматическая синхронизация
- **Обновляет** все существующие двери
- **Добавляет** новые двери, пропущенные webhook'ом

## Безопасность

### Подпись webhook

Все webhook запросы подписываются HMAC-SHA256:
```
X-HostCMS-Signature: sha256=<hash>
```

### Защита от спама

- **Кеширование** неуспешных запросов (1 час)
- **Rate limiting** через кеш
- **Таймауты** для внешних запросов (5 сек)

### CORS настройки

В `api_doors.php` настроены заголовки для Django:
```php
header('Access-Control-Allow-Origin: http://127.0.0.1:8000');
```

## Мониторинг и отладка

### Логирование

Логи интеграции записываются в:
- Django: `logs/django.log`
- Синхронизация: `logs/sync_doors.log`
- HostCMS: стандартные логи ошибок PHP

### Диагностические команды

```bash
# Проверка связи с HostCMS API
curl "https://royaldoors.shop/api_doors.php?article=A001002"

# Проверка Django API
curl "http://127.0.0.1:8000/api/door-info/?art=A001002"

# Проверка webhook
curl -X POST "http://127.0.0.1:8000/api/hostcms-webhook/" \
  -H "Content-Type: application/json" \
  -d '{"event_type":"door_created","data":{"article":"TEST123"}}'

# Статистика кеша (нужна авторизация)
curl "http://127.0.0.1:8000/api/cache-stats/" \
  -H "Authorization: Bearer <token>"
```

### Частые проблемы

1. **Webhook не работает**
   - Проверить настройки файрвола
   - Убедиться что Django сервер доступен из интернета
   - Проверить секретный ключ

2. **Медленные запросы**
   - Настроить Redis для кеширования
   - Проверить подключение к HostCMS
   - Увеличить таймауты

3. **Дублирование дверей**
   - Проверить уникальность артикулов
   - Очистить локальную базу и пересинхронизировать

## Производительность

### Рекомендации

1. **Используйте Redis** для кеширования вместо database cache
2. **Настройте индексы** на поле `article` в таблице `DoorCatalog`
3. **Мониторьте** время ответа HostCMS API
4. **Регулярно очищайте** устаревшие записи кеша

### Метрики для мониторинга

- Время ответа API эндпоинтов
- Количество запросов к HostCMS vs локальной базе
- Процент попаданий в кеш
- Частота срабатывания webhook'ов
- Размер локальной базы дверей

## Обновления и миграции

При обновлении системы:

1. **Остановить** синхронизацию
2. **Применить** миграции Django
3. **Обновить** файлы HostCMS если нужно
4. **Протестировать** интеграцию
5. **Возобновить** синхронизацию