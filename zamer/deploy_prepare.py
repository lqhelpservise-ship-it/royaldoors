#!/usr/bin/env python
"""
Скрипт подготовки к деплою на продакшен
Выполняет все необходимые операции перед загрузкой на хост
"""

import os
import sys
import django

# Настройка Django окружения
os.environ.setdefault('DJANGO_SETTINGS_MODULE', 'zamersite.settings')
django.setup()

from django.core.management import call_command
from django.conf import settings

def main():
    print("🚀 Подготовка к деплою на продакшен...")
    
    # 1. Проверка настроек
    print("\n1️⃣ Проверка настроек Django...")
    try:
        call_command('check', '--deploy')
        print("✅ Проверка пройдена!")
    except Exception as e:
        print(f"❌ Ошибка проверки: {e}")
        return False
    
    # 2. Сбор статических файлов
    print("\n2️⃣ Сбор статических файлов...")
    try:
        call_command('collectstatic', '--noinput', '--clear')
        print("✅ Статические файлы собраны!")
    except Exception as e:
        print(f"❌ Ошибка сбора статики: {e}")
        return False
    
    # 3. Проверка миграций
    print("\n3️⃣ Проверка миграций...")
    try:
        call_command('showmigrations')
        print("✅ Миграции проверены!")
    except Exception as e:
        print(f"❌ Ошибка миграций: {e}")
        return False
    
    print("\n🎉 Подготовка завершена успешно!")
    print("\n📋 Следующие шаги:")
    print("1. Скопировать .env.production в .env на сервере")
    print("2. Настроить данные БД в .env")
    print("3. Запустить: python manage.py migrate")
    print("4. Создать суперпользователя: python manage.py createsuperuser")
    print("5. Настроить веб-сервер (Nginx + Gunicorn)")
    
    return True

if __name__ == '__main__':
    success = main()
    sys.exit(0 if success else 1)