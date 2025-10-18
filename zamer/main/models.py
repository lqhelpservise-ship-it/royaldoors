from django.db import models
from django.contrib.auth import get_user_model
from django.core.exceptions import ValidationError

# Create your models here.

class EntranceDoorMeasurement(models.Model):
    address = models.CharField('Адрес замера', max_length=255)
    price = models.DecimalField('Стоимость', max_digits=10, decimal_places=2, default=0)
    created_at = models.DateTimeField('Добавлено', auto_now_add=True)
    updated_at = models.DateTimeField('Изменено', auto_now=True)
    measurer = models.ForeignKey(get_user_model(), verbose_name='Замерщик', on_delete=models.CASCADE)
    type = models.CharField('Тип двери', max_length=100, blank=True)
    model = models.CharField('Модель двери', max_length=100, blank=True)
    color = models.CharField('Цвет', max_length=100, blank=True)
    # --- Общие сведения для договора ---
    site = models.CharField('Сайт', max_length=100, blank=True)
    contract_number = models.CharField('Номер договора', max_length=100, blank=True)
    contract_date = models.CharField('Дата договора', max_length=100, blank=True)
    # --- Данные клиента ---
    client_name = models.CharField('ФИО', max_length=255, blank=True)
    client_phone = models.CharField('Телефон', max_length=100, blank=True)
    client_email = models.CharField('Электронная почта', max_length=100, blank=True)
    # --- Данные по двери ---
    door_kind = models.CharField('Какая дверь', max_length=100, blank=True)
    article = models.CharField('Артикул', max_length=100, blank=True)
    door_model = models.CharField('Модель двери', max_length=100, blank=True)
    door_price = models.DecimalField('Стоимость двери', max_digits=10, decimal_places=2, default=0)
    install_address = models.CharField('Адрес установки', max_length=255, blank=True)
    delivery_date = models.CharField('Дата доставки', max_length=100, blank=True)
    width = models.CharField('Ширина двери', max_length=50, blank=True)
    height = models.CharField('Высота двери', max_length=50, blank=True)
    glazok_height = models.CharField('Высота глазка', max_length=50, blank=True)
    ushi = models.CharField('Уши', max_length=100, blank=True)
    opening = models.CharField('Открывание двери', max_length=100, blank=True)
    proem_w = models.CharField('Ширина проема', max_length=50, blank=True)
    proem_h = models.CharField('Высота проема', max_length=50, blank=True)
    proem_depth = models.CharField('Глубина проема', max_length=50, blank=True)
    # --- Левая колонка (голубой блок) ---
    obnalichka = models.CharField('Обналичка', max_length=100, blank=True)
    obnalichka_type = models.CharField('Тип обналички', max_length=100, blank=True)
    metal_color = models.CharField('Цвет металла', max_length=100, blank=True)
    color_out = models.CharField('Цвет снаружи', max_length=100, blank=True)
    risunok_out = models.CharField('Рисунок снаружи', max_length=100, blank=True)
    otdeka_out = models.CharField('Отделка снаружи', max_length=100, blank=True)
    color_in = models.CharField('Цвет внутри', max_length=100, blank=True)
    risunok_in = models.CharField('Рисунок внутри', max_length=100, blank=True)
    otdeka_in = models.CharField('Отделка внутри', max_length=100, blank=True)
    zamok_top = models.CharField('Замок верхний', max_length=100, blank=True)
    zamok_bottom = models.CharField('Замок нижний', max_length=100, blank=True)
    cilindr = models.CharField('Цилиндр', max_length=100, blank=True)
    bronenakladka = models.CharField('Броненакладка нижняя', max_length=100, blank=True)
    kluchevina = models.CharField('Ключевина верхняя', max_length=100, blank=True)
    zadvijka = models.CharField('Задвижка ночная', max_length=100, blank=True)
    dovodchik = models.CharField('Доводчик', max_length=100, blank=True)
    # --- Правая колонка (розовый блок) ---
    ruchki = models.CharField('Ручки', max_length=100, blank=True)
    kruk = models.CharField('Крюк', max_length=100, blank=True)
    dobory = models.CharField('Доборы + наличник', max_length=100, blank=True)
    korobka = models.CharField('Конструкция коробки', max_length=100, blank=True)
    polotno = models.CharField('Конструкция полотна', max_length=100, blank=True)
    kontur = models.CharField('Кол-во контуров', max_length=100, blank=True)
    ustanovka = models.DecimalField('Установка', max_digits=10, decimal_places=2, default=0)
    demontaj = models.DecimalField('Демонтаж двери', max_digits=10, decimal_places=2, default=0)
    proem_expand = models.DecimalField('Расширение проема', max_digits=10, decimal_places=2, default=0)
    uteplenie = models.CharField('Утепление короба', max_length=100, blank=True)
    vrezka = models.CharField('Врезка глазка', max_length=100, blank=True)
    podem_type = models.CharField('Подъем', max_length=100, blank=True)
    podem = models.DecimalField('Стоимость подъема', max_digits=10, decimal_places=2, default=0)
    dostavka = models.DecimalField('Доставка', max_digits=10, decimal_places=2, default=0)
    # --- Дополнительные работы ---
    extra_work = models.TextField('Дополнительные работы', blank=True)
    # --- Итоговые поля ---
    skidka = models.DecimalField('Скидка', max_digits=10, decimal_places=2, default=0)
    total = models.DecimalField('Итоговая стоимость', max_digits=10, decimal_places=2, default=0)
    predoplata = models.DecimalField('Предоплата', max_digits=10, decimal_places=2, default=0)
    payment_method = models.CharField('Метод оплаты', max_length=100, blank=True)
    contract_status = models.CharField('Статус договора', max_length=100, blank=True)
    features = models.TextField('Особенности', blank=True)

    def __str__(self):
        return f'{self.address} ({self.price} руб.)'

class InteriorDoorMeasurement(models.Model):
    address = models.CharField('Адрес замера', max_length=255)
    price = models.DecimalField('Стоимость', max_digits=10, decimal_places=2)
    created_at = models.DateTimeField('Добавлено', auto_now_add=True)
    updated_at = models.DateTimeField('Изменено', auto_now=True)
    measurer = models.ForeignKey(get_user_model(), verbose_name='Замерщик', on_delete=models.CASCADE)
    # --- Общие сведения для договора ---
    site = models.CharField('Сайт', max_length=100, blank=True)
    contract_number = models.CharField('Номер договора', max_length=100, blank=True)
    contract_date = models.CharField('Дата договора', max_length=100, blank=True)
    # --- Данные клиента ---
    client_name = models.CharField('ФИО', max_length=255, blank=True)
    client_phone = models.CharField('Телефон', max_length=100, blank=True)
    client_email = models.CharField('Электронная почта', max_length=100, blank=True)
    # --- Данные по двери ---
    door_kind = models.CharField('Какая дверь', max_length=100, blank=True)
    article = models.CharField('Артикул', max_length=100, blank=True)
    door_model = models.CharField('Модель двери', max_length=100, blank=True)
    door_price = models.DecimalField('Стоимость двери', max_digits=10, decimal_places=2, default=0)
    install_address = models.CharField('Адрес установки', max_length=255, blank=True)
    delivery_date = models.CharField('Дата доставки', max_length=100, blank=True)
    width = models.CharField('Ширина двери', max_length=50, blank=True)
    height = models.CharField('Высота двери', max_length=50, blank=True)
    glazok_height = models.CharField('Высота глазка', max_length=50, blank=True)
    ushi = models.CharField('Уши', max_length=100, blank=True)
    opening = models.CharField('Открывание двери', max_length=100, blank=True)
    proem_w = models.CharField('Ширина проема', max_length=50, blank=True)
    proem_h = models.CharField('Высота проема', max_length=50, blank=True)
    proem_depth = models.CharField('Глубина проема', max_length=50, blank=True)
    # --- Левая колонка (голубой блок) ---
    obnalichka = models.CharField('Обналичка', max_length=100, blank=True)
    obnalichka_type = models.CharField('Тип обналички', max_length=100, blank=True)
    metal_color = models.CharField('Цвет металла', max_length=100, blank=True)
    color_out = models.CharField('Цвет снаружи', max_length=100, blank=True)
    risunok_out = models.CharField('Рисунок снаружи', max_length=100, blank=True)
    otdeka_out = models.CharField('Отделка снаружи', max_length=100, blank=True)
    color_in = models.CharField('Цвет внутри', max_length=100, blank=True)
    risunok_in = models.CharField('Рисунок внутри', max_length=100, blank=True)
    otdeka_in = models.CharField('Отделка внутри', max_length=100, blank=True)
    zamok_top = models.CharField('Замок верхний', max_length=100, blank=True)
    zamok_bottom = models.CharField('Замок нижний', max_length=100, blank=True)
    cilindr = models.CharField('Цилиндр', max_length=100, blank=True)
    bronenakladka = models.CharField('Броненакладка нижняя', max_length=100, blank=True)
    kluchevina = models.CharField('Ключевина верхняя', max_length=100, blank=True)
    zadvijka = models.CharField('Задвижка ночная', max_length=100, blank=True)
    dovodchik = models.CharField('Доводчик', max_length=100, blank=True)
    # --- Правая колонка (розовый блок) ---
    ruchki = models.CharField('Ручки', max_length=100, blank=True)
    kruk = models.CharField('Крюк', max_length=100, blank=True)
    dobory = models.CharField('Доборы + наличник', max_length=100, blank=True)
    korobka = models.CharField('Конструкция коробки', max_length=100, blank=True)
    polotno = models.CharField('Конструкция полотна', max_length=100, blank=True)
    kontur = models.CharField('Кол-во контуров', max_length=100, blank=True)
    ustanovka = models.DecimalField('Установка', max_digits=10, decimal_places=2, default=0)
    demontaj = models.DecimalField('Демонтаж двери', max_digits=10, decimal_places=2, default=0)
    proem_expand = models.DecimalField('Расширение проема', max_digits=10, decimal_places=2, default=0)
    uteplenie = models.CharField('Утепление короба', max_length=100, blank=True)
    vrezka = models.CharField('Врезка глазка', max_length=100, blank=True)
    podem_type = models.CharField('Подъем', max_length=100, blank=True)
    podem = models.DecimalField('Стоимость подъема', max_digits=10, decimal_places=2, default=0)
    dostavka = models.DecimalField('Доставка', max_digits=10, decimal_places=2, default=0)
    # --- Дополнительные работы ---
    extra_work = models.TextField('Дополнительные работы', blank=True)
    # --- Итоговые поля ---
    skidka = models.DecimalField('Скидка', max_digits=10, decimal_places=2, default=0)
    total = models.DecimalField('Итоговая стоимость', max_digits=10, decimal_places=2, default=0)
    predoplata = models.DecimalField('Предоплата', max_digits=10, decimal_places=2, default=0)
    payment_method = models.CharField('Метод оплаты', max_length=100, blank=True)
    contract_status = models.CharField('Статус договора', max_length=100, blank=True)
    features = models.TextField('Особенности', blank=True)

    def __str__(self):
        return f'{self.address} ({self.price} руб.)'

class MoneyTransfer(models.Model):
    number = models.AutoField('Номер перевода', primary_key=True)
    amount = models.DecimalField('Сумма перевода', max_digits=10, decimal_places=2)
    date = models.DateField('Дата перевода')
    receipt = models.FileField('Квитанция', upload_to='receipts/')

    def __str__(self):
        return f'Перевод №{self.number} — {self.amount} руб.'

def validate_image(file):
    import os
    from django.core.files.images import get_image_dimensions
    ext = os.path.splitext(file.name)[1].lower()
    valid_extensions = ['.jpg', '.jpeg', '.png', '.webp']
    if ext not in valid_extensions:
        raise ValidationError('Разрешены только изображения: jpg, jpeg, png, webp.')
    if file.size > 5 * 1024 * 1024:
        raise ValidationError('Максимальный размер файла — 5 МБ.')

class Photo(models.Model):
    measurement = models.ForeignKey(EntranceDoorMeasurement, on_delete=models.CASCADE, related_name='photos', verbose_name='Замер')
    image = models.ImageField('Фотография', upload_to='photos/', validators=[validate_image])
    uploaded_at = models.DateTimeField('Загружено', auto_now_add=True)

    def __str__(self):
        return f"Фото для замера {self.measurement.id} ({self.image.name})"

class InteriorPhoto(models.Model):
    measurement = models.ForeignKey(InteriorDoorMeasurement, on_delete=models.CASCADE, related_name='photos', verbose_name='Замер')
    image = models.ImageField('Фотография', upload_to='photos/', validators=[validate_image])
    uploaded_at = models.DateTimeField('Загружено', auto_now_add=True)

    def __str__(self):
        return f"Фото (межком.) для замера {self.measurement.id} ({self.image.name})"

class InteriorDoor(models.Model):
    measurement = models.ForeignKey(InteriorDoorMeasurement, on_delete=models.CASCADE, related_name='doors')
    article = models.CharField(max_length=100)
    place = models.CharField(max_length=100)
    width = models.CharField(max_length=20)
    height = models.CharField(max_length=20)
    door_type = models.CharField(max_length=50)
    opening = models.CharField(max_length=50)
    nalichnik = models.CharField(max_length=50)

class InteriorProduct(models.Model):
    measurement = models.ForeignKey(InteriorDoorMeasurement, on_delete=models.CASCADE, related_name='products')
    article = models.CharField(max_length=100)
    name = models.CharField(max_length=200)
    qty = models.PositiveIntegerField()
    price = models.DecimalField(max_digits=10, decimal_places=2)
    total = models.DecimalField(max_digits=10, decimal_places=2)

class InteriorFurniture(models.Model):
    measurement = models.ForeignKey(InteriorDoorMeasurement, on_delete=models.CASCADE, related_name='furniture')
    article = models.CharField(max_length=100)
    name = models.CharField(max_length=200)
    qty = models.PositiveIntegerField()
    price = models.DecimalField(max_digits=10, decimal_places=2)
    total = models.DecimalField(max_digits=10, decimal_places=2)

class InteriorWork(models.Model):
    measurement = models.ForeignKey(InteriorDoorMeasurement, on_delete=models.CASCADE, related_name='works')
    name = models.CharField(max_length=200)
    qty = models.PositiveIntegerField()
    price = models.DecimalField(max_digits=10, decimal_places=2)
    total = models.DecimalField(max_digits=10, decimal_places=2)

class DoorCatalog(models.Model):
    DOOR_TYPES = [
        ('entrance', 'Входная'),
        ('interior', 'Межкомнатная'),
    ]

    article = models.CharField('Артикул', max_length=50, unique=True)
    model = models.CharField('Модель', max_length=200)
    door_type = models.CharField('Тип двери', max_length=20, choices=DOOR_TYPES)
    price = models.DecimalField('Цена', max_digits=10, decimal_places=2)
    color_out = models.CharField('Цвет снаружи', max_length=100, blank=True)
    color_in = models.CharField('Цвет внутри', max_length=100, blank=True)
    width = models.CharField('Ширина', max_length=50, blank=True)
    height = models.CharField('Высота', max_length=50, blank=True)
    description = models.TextField('Описание', blank=True)
    image_url = models.URLField('URL изображения', max_length=500, blank=True)
    image = models.ImageField('Изображение', upload_to='doors/', blank=True, null=True)
    is_active = models.BooleanField('Активна', default=True)
    created_at = models.DateTimeField('Дата создания', auto_now_add=True)
    updated_at = models.DateTimeField('Дата обновления', auto_now=True)
    last_sync_at = models.DateTimeField('Последняя синхронизация', blank=True, null=True)

    class Meta:
        verbose_name = 'Дверь из каталога'
        verbose_name_plural = 'Двери из каталога'
        ordering = ['-created_at']

    def __str__(self):
        return f'{self.article} - {self.model}'
