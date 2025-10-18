import requests
from django.http import JsonResponse
from django.views.decorators.http import require_GET, require_POST
from django.views.decorators.csrf import csrf_exempt
from django.conf import settings
from django.utils import timezone
from datetime import timedelta
from django.core.cache import cache
from .models import DoorCatalog
import logging
import time
import json
import hashlib
import hmac

logger = logging.getLogger(__name__)

@require_GET
def get_door_info(request):
    """Получение информации о двери по артикулу
    
    Сначала ищет в локальной базе Django, если не найдено - 
    запрашивает с основного сайта royaldoors.shop через API
    """
    # Принимаем и 'art' и 'article' для совместимости
    article = request.GET.get('art') or request.GET.get('article')
    if not article:
        return JsonResponse({'error': 'Артикул не указан'}, status=400)
    
    # Сначала пытаемся найти в локальной базе
    try:
        door = DoorCatalog.objects.get(article=article, is_active=True)
        return JsonResponse({
            'success': True,
            'source': 'local',
            'data': {
                'article': door.article,
                'model': door.model,
                'price': str(door.price),
                'color_out': door.color_out,
                'color_in': door.color_in,
                'width': door.width,
                'height': door.height,
                'description': door.description
            }
        })
    except DoorCatalog.DoesNotExist:
        # Если не найдено локально, запрашиваем с основного сайта
        return get_door_from_hostcms(article)

def get_door_from_hostcms(article, use_cache=True):
    """Получение данных двери с основного сайта HostCMS с улучшенным кешированием"""
    
    # Проверяем кеш на недавние неуспешные запросы (избегаем спам запросов)
    cache_key_failed = f'door_failed_{article}'
    if use_cache and cache.get(cache_key_failed):
        return JsonResponse({
            'success': False,
            'error': 'Дверь недавно не найдена, попробуйте позже'
        }, status=404)
    
    # Кеш успешных запросов на короткое время (5 минут)
    cache_key_success = f'door_success_{article}'
    cached_response = cache.get(cache_key_success) if use_cache else None
    if cached_response:
        return JsonResponse(cached_response)
    
    max_retries = 3
    timeout_seconds = getattr(settings, 'HOSTCMS_TIMEOUT', 5)
    
    for attempt in range(max_retries):
        try:
            # URL API на основном сайте
            hostcms_api_url = getattr(settings, 'HOSTCMS_API_URL', 'https://royaldoors.shop/api_doors.php')
            
            logger.info(f"Requesting door {article} from HostCMS (attempt {attempt + 1}/{max_retries})")
            
            response = requests.get(
                hostcms_api_url,
                params={'article': article},
                timeout=timeout_seconds,
                headers={
                    'User-Agent': 'DoorSystem/1.0',
                    'Accept': 'application/json'
                }
            )
            response.raise_for_status()
            
            data = response.json()
            
            if data.get('success'):
                # Сохраняем новую дверь в локальной базе для кеширования
                door_data = data['data']
                try:
                    door, created = DoorCatalog.objects.update_or_create(
                        article=door_data['article'],
                        defaults={
                            'model': door_data['model'],
                            'door_type': door_data.get('door_type', 'entrance'),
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
                    logger.info(f"Door {article} {'created' if created else 'updated'} from HostCMS")
                except Exception as e:
                    logger.error(f"Error saving door {article}: {e}")
                
                response_data = {
                    'success': True,
                    'source': 'hostcms',
                    'data': {
                        'article': door_data['article'],
                        'model': door_data['model'],
                        'price': door_data['price'],
                        'color_out': door_data.get('color_out', ''),
                        'color_in': door_data.get('color_in', ''),
                        'width': door_data.get('width', ''),
                        'height': door_data.get('height', ''),
                        'description': door_data.get('description', '')
                    }
                }
                
                # Кешируем успешный ответ
                if use_cache:
                    cache.set(cache_key_success, response_data, 300)  # 5 минут
                
                return JsonResponse(response_data)
            else:
                # Кешируем неуспешный запрос на 1 час
                if use_cache:
                    cache.set(cache_key_failed, True, 3600)
                    
                return JsonResponse({
                    'success': False,
                    'error': data.get('error', 'Дверь не найдена на основном сайте')
                }, status=404)
                
        except requests.Timeout:
            logger.warning(f"Timeout for door {article} (attempt {attempt + 1}/{max_retries})")
            if attempt < max_retries - 1:
                time.sleep(1)  # Короткая пауза перед повтором
                continue
        except requests.ConnectionError:
            logger.warning(f"Connection error for door {article} (attempt {attempt + 1}/{max_retries})")
            if attempt < max_retries - 1:
                time.sleep(2)
                continue
        except requests.RequestException as e:
            logger.error(f"HostCMS API error for {article} (attempt {attempt + 1}): {e}")
            if attempt < max_retries - 1:
                time.sleep(1)
                continue
        except Exception as e:
            logger.error(f"Unexpected error for {article}: {e}")
            break
    
    # Все попытки неуспешны
    if use_cache:
        cache.set(cache_key_failed, True, 1800)  # 30 минут для полных ошибок
    
    return JsonResponse({
        'success': False,
        'error': 'Ошибка подключения к основному сайту'
    }, status=503)


@csrf_exempt
@require_POST 
def hostcms_webhook(request):
    """
    Webhook для получения уведомлений о изменениях в каталоге HostCMS
    Позволяет мгновенно обновлять локальную базу когда на основном сайте
    добавляются/изменяются двери
    """
    try:
        # Проверяем подпись webhook'а для безопасности
        webhook_secret = getattr(settings, 'HOSTCMS_WEBHOOK_SECRET', None)
        if webhook_secret:
            signature = request.META.get('HTTP_X_HOSTCMS_SIGNATURE')
            if not signature or not verify_webhook_signature(request.body, signature, webhook_secret):
                logger.warning(f"Invalid webhook signature from {request.META.get('REMOTE_ADDR')}")
                return JsonResponse({'error': 'Invalid signature'}, status=403)
        
        # Парсим данные
        data = json.loads(request.body)
        event_type = data.get('event_type')
        door_data = data.get('data', {})
        
        logger.info(f"Received webhook: {event_type} for article {door_data.get('article')}")
        
        if event_type in ['door_created', 'door_updated']:
            # Создаем или обновляем дверь
            article = door_data.get('article')
            if article:
                door, created = DoorCatalog.objects.update_or_create(
                    article=article,
                    defaults={
                        'model': door_data.get('model', ''),
                        'door_type': door_data.get('door_type', 'entrance'),
                        'price': door_data.get('price', 0),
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
                
                # Очищаем связанные кеши
                cache.delete_many([
                    f'door_success_{article}',
                    f'door_failed_{article}'
                ])
                
                action = 'created' if created else 'updated'
                logger.info(f"Webhook: Door {article} {action}")
                
                return JsonResponse({
                    'success': True,
                    'action': action,
                    'article': article
                })
        
        elif event_type == 'door_deleted':
            # Деактивируем дверь
            article = door_data.get('article')
            if article:
                DoorCatalog.objects.filter(article=article).update(
                    is_active=False,
                    updated_at=timezone.now()
                )
                
                # Очищаем кеши
                cache.delete_many([
                    f'door_success_{article}',
                    f'door_failed_{article}'
                ])
                
                logger.info(f"Webhook: Door {article} deactivated")
                
                return JsonResponse({
                    'success': True,
                    'action': 'deactivated',
                    'article': article
                })
        
        return JsonResponse({'success': False, 'error': 'Unknown event type'}, status=400)
        
    except json.JSONDecodeError:
        logger.error("Invalid JSON in webhook request")
        return JsonResponse({'error': 'Invalid JSON'}, status=400)
    except Exception as e:
        logger.error(f"Webhook error: {e}")
        return JsonResponse({'error': 'Internal server error'}, status=500)


def verify_webhook_signature(payload, signature, secret):
    """
    Проверяем подпись webhook'а для безопасности
    """
    try:
        expected_signature = hmac.new(
            secret.encode('utf-8'),
            payload,
            hashlib.sha256
        ).hexdigest()
        
        return hmac.compare_digest(f"sha256={expected_signature}", signature)
    except Exception:
        return False


@require_GET
def cache_stats(request):
    """
    Эндпоинт для мониторинга состояния кеша (для отладки)
    """
    if not request.user.is_staff:
        return JsonResponse({'error': 'Access denied'}, status=403)
    
    # Получаем статистику кеша
    stats = {
        'cache_backend': str(cache.__class__.__name__),
        'local_doors_count': DoorCatalog.objects.filter(is_active=True).count(),
        'last_sync': DoorCatalog.objects.filter(
            is_active=True, 
            last_sync_at__isnull=False
        ).order_by('-last_sync_at').first()
    }
    
    if stats['last_sync']:
        stats['last_sync'] = stats['last_sync'].last_sync_at.isoformat()
    
    return JsonResponse(stats) 