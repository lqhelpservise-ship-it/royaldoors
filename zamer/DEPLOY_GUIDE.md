# 🚀 Инструкция по развертыванию Django на хостинге

## 📋 Предварительные требования

- ✅ Хостинг с поддержкой Python 3.8+
- ✅ cPanel или аналогичная панель управления
- ✅ FTP доступ для загрузки файлов
- ✅ Возможность создания MySQL баз данных
- ✅ SSH доступ (желательно)

---

## 🗂️ ЭТАП 1: Подготовка файлов

### Список файлов для загрузки:

```
zamer_django/
├── main/                    # Django приложение
├── templates/               # HTML шаблоны  
├── static/                  # CSS, JS, изображения
├── zamersite/              # Настройки Django
├── manage.py               # Управление Django
├── requirements.txt        # Python зависимости
├── .env                    # Настройки (создать из .env.production)
├── gunicorn.conf.py       # Конфигурация сервера
└── deploy_prepare.py      # Скрипт настройки
```

### Файлы НЕ загружать:
- ❌ `db.sqlite3` (локальная база)
- ❌ `venv/` (виртуальное окружение)
- ❌ `__pycache__/` (кеш Python)
- ❌ `.git/` (история git)
- ❌ `node_modules/` (зависимости npm)

---

## 🗄️ ЭТАП 2: Настройка MySQL базы данных

### 2.1 Создание базы через cPanel:

1. **Зайти в cPanel** → раздел "Databases" → "MySQL Databases"

2. **Создать новую базу:**
   ```
   Имя базы: u1558472_zamer
   ```

3. **Создать пользователя:**
   ```
   Имя пользователя: u1558472_admin
   Пароль: [сгенерировать надежный пароль]
   ```

4. **Привязать пользователя к базе** с полными правами (ALL PRIVILEGES)

5. **Записать данные подключения:**
   ```
   Хост: localhost
   Порт: 3306
   База: u1558472_zamer
   Пользователь: u1558472_admin
   Пароль: [ваш пароль]
   ```

---

## 📁 ЭТАП 3: Загрузка файлов через FTP

### 3.1 Подключение к FTP:
```
Хост: ftp.yourdomain.com (или IP хоста)
Логин: [ваш FTP логин]
Пароль: [ваш FTP пароль]
Порт: 21 (или 22 для SFTP)
```

### 3.2 Структура папок на хосте:
```
public_html/
├── zamer/                  # Папка Django приложения
│   ├── main/
│   ├── templates/
│   ├── static/
│   ├── manage.py
│   └── [остальные файлы]
└── [другие сайты]
```

### 3.3 Загрузка:
1. Создать папку `public_html/zamer/`
2. Загрузить все файлы Django в эту папку
3. Убедиться что права на папки 755, на файлы 644

---

## ⚙️ ЭТАП 4: Настройка .env файла

### 4.1 Создать файл `.env` на хосте:

```bash
# DJANGO ПРОДАКШЕН НАСТРОЙКИ
DJANGO_SECRET_KEY=your_super_secret_key_here_50_plus_characters_random_string
DJANGO_DEBUG=False
DJANGO_ALLOWED_HOSTS=zamer.royaldoors.shop,royaldoors.shop,localhost
DJANGO_CSRF_TRUSTED_ORIGINS=https://zamer.royaldoors.shop,https://royaldoors.shop

# БЕЗОПАСНОСТЬ HTTPS
SECURE_SSL_REDIRECT=True
SECURE_HSTS_SECONDS=31536000
SESSION_COOKIE_SECURE=True
CSRF_COOKIE_SECURE=True

# БАЗА ДАННЫХ MYSQL (заменить на ваши данные)
DATABASE_ENGINE=mysql
DATABASE_NAME=u1558472_zamer
DATABASE_USER=u1558472_admin
DATABASE_PASSWORD=ваш_пароль_от_БД
DATABASE_HOST=localhost
DATABASE_PORT=3306

# ИНТЕГРАЦИЯ С HOSTCMS
HOSTCMS_API_URL=https://royaldoors.shop/api_doors.php
HOSTCMS_SYNC_ENABLED=True
HOSTCMS_TIMEOUT=10
HOSTCMS_WEBHOOK_SECRET=your_webhook_secret_key

# ПОЧТОВЫЕ НАСТРОЙКИ
EMAIL_BACKEND=django.core.mail.backends.smtp.EmailBackend
EMAIL_HOST=smtp.yandex.ru
EMAIL_PORT=587
EMAIL_HOST_USER=noreply@royaldoors.shop
EMAIL_HOST_PASSWORD=ваш_email_пароль
EMAIL_USE_TLS=True
DEFAULT_FROM_EMAIL=noreply@royaldoors.shop
```

**⚠️ ВАЖНО:** Замените все значения `ваш_*` на реальные данные!

---

## 🔧 ЭТАП 5: Установка зависимостей

### 5.1 Через SSH (если доступен):

```bash
cd public_html/zamer
python3 -m pip install --user -r requirements.txt
```

### 5.2 Если SSH недоступен:
Обратиться в техподдержку хостера с просьбой установить пакеты из `requirements.txt`

---

## 🚀 ЭТАП 6: Инициализация Django

### 6.1 Запуск миграций:

```bash
cd public_html/zamer
python3 manage.py migrate
```

### 6.2 Сбор статических файлов:

```bash
python3 manage.py collectstatic --noinput
```

### 6.3 Создание суперпользователя:

```bash
python3 manage.py createsuperuser
```

### 6.4 Тестирование:

```bash
python3 manage.py check --deploy
```

---

## 🌐 ЭТАП 7: Настройка веб-сервера

### 7.1 Создать .htaccess в корне домена:

```apache
RewriteEngine On
RewriteCond %{REQUEST_URI} ^/zamer
RewriteRule ^zamer/(.*)$ /cgi-bin/django.cgi/$1 [QSA,L]
```

### 7.2 Создать CGI скрипт (если нужен):

```python
#!/usr/bin/env python3
import os
import sys

# Добавить путь к Django приложению
sys.path.insert(0, '/home/username/public_html/zamer')
os.environ.setdefault('DJANGO_SETTINGS_MODULE', 'zamersite.settings')

from django.core.wsgi import get_wsgi_application
application = get_wsgi_application()
```

---

## 🔍 ЭТАП 8: Проверка работоспособности

### 8.1 Проверить доступность:
```
https://yourdomain.com/zamer/
```

### 8.2 Проверить API:
```
https://yourdomain.com/zamer/api/door-info/?art=A001002
```

### 8.3 Проверить админку:
```
https://yourdomain.com/zamer/admin/
```

---

## 🐛 Устранение проблем

### Python версия:
```bash
python3 --version  # Должен быть 3.8+
```

### Права доступа:
```bash
chmod 755 public_html/zamer
chmod -R 644 public_html/zamer/*
chmod 755 public_html/zamer/manage.py
```

### Логи ошибок:
- Проверить логи в cPanel
- Проверить `logs/django.log`
- Добавить DEBUG=True временно для отладки

---

## 📞 Контакты техподдержки

Если возникли проблемы:
1. **Проверить версию Python** на хосте
2. **Установить зависимости** из requirements.txt
3. **Настроить WSGI/CGI** для Django
4. **Настроить домен/поддомен** для приложения

---

## ✅ Чек-лист готовности:

- [ ] База MySQL создана и настроена
- [ ] Файлы загружены через FTP
- [ ] .env файл настроен с реальными данными
- [ ] Python зависимости установлены
- [ ] Миграции Django выполнены
- [ ] Статические файлы собраны
- [ ] Веб-сервер настроен
- [ ] Сайт доступен по URL
- [ ] API возвращает данные
- [ ] Админка работает