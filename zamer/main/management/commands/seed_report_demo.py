from django.core.management.base import BaseCommand
from django.contrib.auth import get_user_model
from django.utils import timezone
from decimal import Decimal
from datetime import datetime

from main.models import EntranceDoorMeasurement, InteriorDoorMeasurement, MoneyTransfer


class Command(BaseCommand):
    help = 'Создаёт демо-данные для отчёта: 5 входных, 5 межкомнатных, 2 перевода (июль 2024)'

    def handle(self, *args, **options):
        User = get_user_model()
        user, _ = User.objects.get_or_create(username='demo', defaults={
            'email': 'demo@example.com'
        })

        def mkdt(s: str):
            return datetime.strptime(s, '%Y-%m-%d')

        # Очистку не делаем, создаём поверх
        data_entrance = [
            # (date, total, predoplata, payment_method, status)
            ('2024-07-03', Decimal('120000'), Decimal('20000'), 'Наличными', 'Успешный'),
            ('2024-07-05', Decimal('85000'), Decimal('15000'), 'Картой', 'Успешный'),
            ('2024-07-10', Decimal('99000'), Decimal('0'), 'Наличными', 'Неуспешный'),
            ('2024-07-15', Decimal('145000'), Decimal('30000'), 'Безналичный расчет', 'Успешный'),
            ('2024-07-22', Decimal('68000'), Decimal('10000'), 'Наличными', 'Успешный'),
        ]

        for i, (d, total, pre, pay, status) in enumerate(data_entrance, start=1):
            EntranceDoorMeasurement.objects.create(
                address=f'Москва, ул. Пушкина, д.{i}',
                price=total,
                measurer=user,
                type='Входная',
                model='DEMO-E',
                door_model='DEMO-E',
                contract_number=f'E-{7000+i}',
                contract_date=d,
                client_name='Иванов Иван',
                client_phone='+7 900 000-00-00',
                door_price=total,
                total=total,
                predoplata=pre,
                payment_method=pay,
                contract_status=status,
                created_at=mkdt(d)
            )

        data_interior = [
            ('2024-07-04', Decimal('45000'), Decimal('5000'), 'Наличными', 'Успешный'),
            ('2024-07-07', Decimal('52000'), Decimal('10000'), 'Картой', 'Успешный'),
            ('2024-07-12', Decimal('38000'), Decimal('0'), 'Наличными', 'Неуспешный'),
            ('2024-07-18', Decimal('61000'), Decimal('12000'), 'Безналичный расчет', 'Успешный'),
            ('2024-07-27', Decimal('57000'), Decimal('7000'), 'Наличными', 'Успешный'),
        ]

        for i, (d, total, pre, pay, status) in enumerate(data_interior, start=1):
            InteriorDoorMeasurement.objects.create(
                address=f'Москва, пр-т Мира, д.{i}',
                price=total,
                measurer=user,
                door_model='DEMO-I',
                contract_number=f'I-{8000+i}',
                contract_date=d,
                client_name='Петров Петр',
                client_phone='+7 901 000-00-00',
                door_price=total,
                total=total,
                predoplata=pre,
                payment_method=pay,
                contract_status=status,
                created_at=mkdt(d)
            )

        MoneyTransfer.objects.create(amount=Decimal('15000'), date=mkdt('2024-07-20'))
        MoneyTransfer.objects.create(amount=Decimal('10000'), date=mkdt('2024-07-28'))

        self.stdout.write(self.style.SUCCESS('Демо-данные созданы. Период: 2024-07-01..2024-07-31'))

