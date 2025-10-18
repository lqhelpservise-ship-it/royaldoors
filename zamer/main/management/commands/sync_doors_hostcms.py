"""
Django команда для синхронизации каталога дверей с основным сайтом royaldoors.shop
Использует API HostCMS для получения актуальных данных
"""

import requests
import json
from datetime import datetime
from django.core.management.base import BaseCommand, CommandError
from django.db import transaction
from django.utils import timezone
from main.models import DoorCatalog


class Command(BaseCommand):
    help = 'Синхронизация каталога дверей с основным сайтом royaldoors.shop'

    def add_arguments(self, parser):
        parser.add_argument(
            '--hostcms-url',
            type=str,
            default='https://royaldoors.shop',
            help='URL основного сайта HostCMS'
        )
        parser.add_argument(
            '--full-sync',
            action='store_true',
            help='Полная синхронизация (получение всех товаров)'
        )
        parser.add_argument(
            '--article',
            type=str,
            help='Синхронизировать конкретный артикул'
        )

    def handle(self, *args, **options):
        hostcms_url = options['hostcms_url'].rstrip('/')
        api_url = f"{hostcms_url}/api_doors.php"
        
        self.stdout.write(
            self.style.SUCCESS(f'🔄 Начало синхронизации с {hostcms_url}')
        )

        if options['article']:
            # Синхронизация конкретного артикула
            self.sync_single_door(api_url, options['article'])
        elif options['full_sync']:
            # Полная синхронизация
            self.sync_all_doors(hostcms_url)
        else:
            # Обновление существующих записей
            self.update_existing_doors(api_url)

    def sync_single_door(self, api_url, article):
        """Синхронизация одной двери по артикулу"""
        try:
            response = requests.get(api_url, params={'article': article}, timeout=10)
            response.raise_for_status()
            
            data = response.json()
            if data.get('success'):
                door_data = data['data']
                door, created = self.update_or_create_door(door_data)
                
                action = "создана" if created else "обновлена"
                self.stdout.write(
                    self.style.SUCCESS(f'✅ Дверь {article} {action}')
                )
            else:
                self.stdout.write(
                    self.style.ERROR(f'❌ Дверь {article} не найдена: {data.get("error")}')
                )
                
        except requests.RequestException as e:
            self.stdout.write(
                self.style.ERROR(f'❌ Ошибка при запросе {article}: {e}')
            )

    def update_existing_doors(self, api_url):
        """Обновление существующих дверей в Django"""
        doors = DoorCatalog.objects.filter(is_active=True)
        total = doors.count()
        updated = 0
        errors = 0
        
        self.stdout.write(f'📊 Найдено {total} дверей для обновления')
        
        for i, door in enumerate(doors, 1):
            try:
                response = requests.get(
                    api_url, 
                    params={'article': door.article}, 
                    timeout=5
                )
                response.raise_for_status()
                
                data = response.json()
                if data.get('success'):
                    door_data = data['data']
                    self.update_door_from_data(door, door_data)
                    updated += 1
                    
                    if i % 10 == 0:
                        self.stdout.write(f'📈 Обработано {i}/{total}')
                        
            except Exception as e:
                errors += 1
                self.stdout.write(
                    self.style.WARNING(f'⚠️ Ошибка обновления {door.article}: {e}')
                )
                continue
        
        self.stdout.write(
            self.style.SUCCESS(
                f'✅ Обновление завершено: {updated} обновлено, {errors} ошибок'
            )
        )

    def sync_all_doors(self, hostcms_url):
        """Полная синхронизация через парсинг каталога"""
        self.stdout.write('🔍 Начинаем полное сканирование каталога...')
        
        # Получаем список всех дверей из каталога
        door_articles = self.parse_catalog_pages(hostcms_url)
        
        total = len(door_articles)
        self.stdout.write(f'📊 Найдено {total} артикулов для синхронизации')
        
        api_url = f"{hostcms_url}/api_doors.php"
        created = 0
        updated = 0
        errors = 0
        
        for i, article in enumerate(door_articles, 1):
            try:
                response = requests.get(
                    api_url, 
                    params={'article': article}, 
                    timeout=5
                )
                response.raise_for_status()
                
                data = response.json()
                if data.get('success'):
                    door_data = data['data']
                    door, was_created = self.update_or_create_door(door_data)
                    
                    if was_created:
                        created += 1
                    else:
                        updated += 1
                        
                    if i % 50 == 0:
                        self.stdout.write(f'📈 Обработано {i}/{total}')
                        
            except Exception as e:
                errors += 1
                continue
        
        self.stdout.write(
            self.style.SUCCESS(
                f'✅ Полная синхронизация завершена: '
                f'{created} создано, {updated} обновлено, {errors} ошибок'
            )
        )

    def parse_catalog_pages(self, hostcms_url):
        """Парсинг страниц каталога для получения всех артикулов"""
        articles = set()
        
        # Парсим входные двери
        articles.update(self.parse_category_pages(f"{hostcms_url}/shop/dveri/"))
        
        # Парсим межкомнатные двери  
        articles.update(self.parse_category_pages(f"{hostcms_url}/shop/77/"))
        
        return list(articles)

    def parse_category_pages(self, category_url):
        """Парсинг страниц категории"""
        articles = set()
        page = 1
        
        while True:
            try:
                if page == 1:
                    url = category_url
                else:
                    url = f"{category_url}page-{page}/"
                
                response = requests.get(url, timeout=10)
                response.raise_for_status()
                
                # Простой парсинг кодов товаров из HTML
                import re
                # Ищем артикулы в формате кода товара
                article_matches = re.findall(r'[LA]\d{6}|[EФШЭ]\d{4}|A\d{6}', response.text)
                
                if not article_matches:
                    break
                    
                articles.update(article_matches)
                page += 1
                
                # Ограничение на количество страниц для безопасности
                if page > 100:
                    break
                    
            except Exception as e:
                self.stdout.write(
                    self.style.WARNING(f'⚠️ Ошибка парсинга страницы {page}: {e}')
                )
                break
        
        return articles

    def update_or_create_door(self, door_data):
        """Создание или обновление двери"""
        with transaction.atomic():
            door, created = DoorCatalog.objects.update_or_create(
                article=door_data['article'],
                defaults={
                    'model': door_data['model'],
                    'door_type': door_data['door_type'],
                    'price': door_data['price'],
                    'color_out': door_data.get('color_out', ''),
                    'color_in': door_data.get('color_in', ''),
                    'width': door_data.get('width', ''),
                    'height': door_data.get('height', ''),
                    'description': door_data.get('description', ''),
                    'image_url': door_data.get('image_url', ''),
                    'is_active': True,
                    'last_sync_at': timezone.now()
                }
            )
        return door, created

    def update_door_from_data(self, door, door_data):
        """Обновление существующей двери"""
        door.model = door_data['model']
        door.price = door_data['price']
        door.color_out = door_data.get('color_out', '')
        door.color_in = door_data.get('color_in', '')
        door.width = door_data.get('width', '')
        door.height = door_data.get('height', '')
        door.description = door_data.get('description', '')
        door.image_url = door_data.get('image_url', '')
        door.last_sync_at = timezone.now()
        door.save(update_fields=[
            'model', 'price', 'color_out', 'color_in', 
            'width', 'height', 'description', 'image_url', 'updated_at', 'last_sync_at'
        ])