from django import forms
from django.forms import modelformset_factory
from .models import EntranceDoorMeasurement, InteriorDoorMeasurement, MoneyTransfer, Photo, InteriorDoor, InteriorProduct, InteriorFurniture, InteriorWork
from django.forms import inlineformset_factory

class EntranceDoorMeasurementForm(forms.ModelForm):
    class Meta:
        model = EntranceDoorMeasurement
        fields = [
            # --- Общие сведения для договора ---
            'site', 'contract_number', 'contract_date',
            # --- Данные клиента ---
            'client_name', 'client_phone', 'client_email',
            # --- Данные по двери ---
            'door_kind', 'article', 'door_model', 'door_price', 'install_address', 'delivery_date',
            'width', 'height', 'glazok_height', 'ushi', 'opening', 'proem_w', 'proem_h', 'proem_depth',
            # --- Левая колонка (голубой блок) ---
            'type', 'obnalichka', 'obnalichka_type', 'metal_color', 'color_out', 'risunok_out', 'otdeka_out',
            'color_in', 'risunok_in', 'otdeka_in', 'zamok_top', 'zamok_bottom', 'cilindr', 'bronenakladka',
            'kluchevina', 'zadvijka', 'dovodchik',
            # --- Правая колонка (розовый блок) ---
            'ruchki', 'kruk', 'dobory', 'korobka', 'polotno', 'kontur', 'ustanovka', 'demontaj', 'proem_expand',
            'uteplenie', 'vrezka', 'podem_type', 'podem', 'dostavka',
            # --- Дополнительные работы ---
            'extra_work',
            # --- Итоговые поля ---
            'skidka', 'total', 'predoplata', 'payment_method', 'contract_status', 'features',
        ]
        widgets = {
            'site': forms.Select(choices=[('royaldoors.shop','royaldoors.shop')], attrs={'class': 'form-select'}),
            'contract_number': forms.TextInput(attrs={'class': 'form-control'}),
            'contract_date': forms.DateInput(attrs={'class': 'form-control', 'type': 'date'}),
            'client_name': forms.TextInput(attrs={'class': 'form-control'}),
            'client_phone': forms.TextInput(attrs={'class': 'form-control'}),
            'client_email': forms.EmailInput(attrs={'class': 'form-control'}),
            'door_kind': forms.Select(choices=[('Заводская','Заводская'),('Заказная','Заказная')], attrs={'class': 'form-select'}),
            'article': forms.TextInput(attrs={'class': 'form-control'}),
            'door_model': forms.TextInput(attrs={'class': 'form-control'}),
            'door_price': forms.NumberInput(attrs={'class': 'form-control', 'step': '0.01'}),
            'install_address': forms.TextInput(attrs={'class': 'form-control'}),
            'delivery_date': forms.DateInput(attrs={'class': 'form-control', 'type': 'date'}),
            'width': forms.TextInput(attrs={'class': 'form-control', 'placeholder': 'мм.'}),
            'height': forms.TextInput(attrs={'class': 'form-control', 'placeholder': 'мм.'}),
            'glazok_height': forms.TextInput(attrs={'class': 'form-control', 'placeholder': 'мм.'}),
            'ushi': forms.Select(choices=[('нет','нет'),('6 шт по 5 см','6 шт по 5 см'),('6 шт по 10 см','6 шт по 10 см'),('6 шт по 15 см','6 шт по 15 см'),('6 шт по 20 см','6 шт по 20 см'),('6 шт по 25 см','6 шт по 25 см'),('6 шт по 30 см','6 шт по 30 см'),('8 шт по 5 см','8 шт по 5 см'),('8 шт по 10 см','8 шт по 10 см'),('8 шт по 15 см','8 шт по 15 см'),('8 шт по 20 см','8 шт по 20 см'),('8 шт по 25 см','8 шт по 25 см'),('8 шт по 30 см','8 шт по 30 см')], attrs={'class': 'form-select'}),
            'opening': forms.Select(choices=[('','Не выбрано'),('Правое','Правое'),('Левое','Левое')], attrs={'class': 'form-select'}),
            'proem_w': forms.TextInput(attrs={'class': 'form-control', 'placeholder': 'см.'}),
            'proem_h': forms.TextInput(attrs={'class': 'form-control', 'placeholder': 'см.'}),
            'proem_depth': forms.TextInput(attrs={'class': 'form-control', 'placeholder': 'см.'}),
            'type': forms.Select(choices=[('Наружняя','Наружняя'),('Внутренняя','Внутренняя')], attrs={'class': 'form-select'}),
            'obnalichka': forms.TextInput(attrs={'class': 'form-control'}),
            'obnalichka_type': forms.Select(choices=[('Металл','Металл'),('МДФ','МДФ')], attrs={'class': 'form-select'}),
            'metal_color': forms.TextInput(attrs={'class': 'form-control'}),
            'color_out': forms.TextInput(attrs={'class': 'form-control'}),
            'risunok_out': forms.TextInput(attrs={'class': 'form-control'}),
            'otdeka_out': forms.Select(choices=[('Металл','Металл'),('МДФ','МДФ')], attrs={'class': 'form-select'}),
            'color_in': forms.TextInput(attrs={'class': 'form-control'}),
            'risunok_in': forms.TextInput(attrs={'class': 'form-control'}),
            'otdeka_in': forms.Select(choices=[('Металл','Металл'),('МДФ','МДФ')], attrs={'class': 'form-select'}),
            'zamok_top': forms.TextInput(attrs={'class': 'form-control'}),
            'zamok_bottom': forms.TextInput(attrs={'class': 'form-control'}),
            'cilindr': forms.TextInput(attrs={'class': 'form-control'}),
            'bronenakladka': forms.TextInput(attrs={'class': 'form-control'}),
            'kluchevina': forms.TextInput(attrs={'class': 'form-control'}),
            'zadvijka': forms.TextInput(attrs={'class': 'form-control'}),
            'dovodchik': forms.Select(choices=[('Да','Да'),('Нет','Нет')], attrs={'class': 'form-select'}),
            'ruchki': forms.TextInput(attrs={'class': 'form-control'}),
            'kruk': forms.Select(choices=[('Да','Да'),('Нет','Нет')], attrs={'class': 'form-select'}),
            'dobory': forms.TextInput(attrs={'class': 'form-control'}),
            'korobka': forms.Select(choices=[('Гнутая','Гнутая'),('Сварная','Сварная')], attrs={'class': 'form-select'}),
            'polotno': forms.Select(choices=[('-','-'),('Терморазрыв','Терморазрыв')], attrs={'class': 'form-select'}),
            'kontur': forms.Select(choices=[('2','2'),('3','3'),('3 (1 магнитный)','3 (1 магнитный)')], attrs={'class': 'form-select'}),
            'ustanovka': forms.NumberInput(attrs={'class': 'form-control', 'step': '0.01'}),
            'demontaj': forms.NumberInput(attrs={'class': 'form-control', 'step': '0.01'}),
            'proem_expand': forms.NumberInput(attrs={'class': 'form-control', 'step': '0.01'}),
            'uteplenie': forms.Select(choices=[('-','-'),('Да','Да'),('Нет','Нет'),('1200 руб.','1200 руб.'),('1800 руб.','1800 руб.')], attrs={'class': 'form-select'}),
            'vrezka': forms.Select(choices=[('-','-'),('Да','Да'),('Нет','Нет'),('800 руб.','800 руб.')], attrs={'class': 'form-select'}),
            'podem_type': forms.Select(choices=[('','-'),('Подъем на руках','Подъем на руках'),('Подъем на лифте','Подъем на лифте')], attrs={'class': 'form-select'}),
            'podem': forms.NumberInput(attrs={'class': 'form-control', 'step': '0.01'}),
            'dostavka': forms.NumberInput(attrs={'class': 'form-control', 'step': '0.01'}),
            'extra_work': forms.Textarea(attrs={'class': 'form-control', 'rows': 2}),
            'skidka': forms.NumberInput(attrs={'class': 'form-control', 'step': '0.01'}),
            'total': forms.NumberInput(attrs={'class': 'form-control', 'step': '0.01'}),
            'predoplata': forms.NumberInput(attrs={'class': 'form-control', 'step': '0.01'}),
            'payment_method': forms.Select(choices=[('Наличными','Наличными'),('Картой','Картой'),('Безналичный расчет','Безналичный расчет')], attrs={'class': 'form-select'}),
            'contract_status': forms.Select(choices=[('Успешный','Успешный'),('Неуспешный','Неуспешный')], attrs={'class': 'form-select'}),
            'features': forms.Textarea(attrs={'class': 'form-control', 'rows': 2}),
        }

class InteriorDoorMeasurementForm(forms.ModelForm):
    class Meta:
        model = InteriorDoorMeasurement
        fields = [
            'site', 'contract_number', 'contract_date',
            'client_name', 'client_phone', 'client_email',
            'door_kind', 'article', 'door_model', 'door_price', 'install_address', 'delivery_date',
            'width', 'height', 'glazok_height', 'ushi', 'opening', 'proem_w', 'proem_h', 'proem_depth',
            'obnalichka', 'obnalichka_type', 'metal_color', 'color_out', 'risunok_out', 'otdeka_out',
            'color_in', 'risunok_in', 'otdeka_in', 'zamok_top', 'zamok_bottom', 'cilindr', 'bronenakladka',
            'kluchevina', 'zadvijka', 'dovodchik',
            'ruchki', 'kruk', 'dobory', 'korobka', 'polotno', 'kontur', 'ustanovka', 'demontaj', 'proem_expand',
            'uteplenie', 'vrezka', 'podem_type', 'podem', 'dostavka',
            'extra_work',
            'skidka', 'total', 'predoplata', 'payment_method', 'contract_status', 'features',
        ]

    def __init__(self, *args, **kwargs):
        super().__init__(*args, **kwargs)
        for k, v in EntranceDoorMeasurementForm.Meta.widgets.items():
            if k in self.fields:
                self.fields[k].widget = v
        # Обеспечиваю, что contract_date и delivery_date используют DateInput с type='date'
        self.fields['contract_date'].widget = forms.DateInput(attrs={'class': 'form-control', 'type': 'date'})
        self.fields['delivery_date'].widget = forms.DateInput(attrs={'class': 'form-control', 'type': 'date'})

class MoneyTransferForm(forms.ModelForm):
    class Meta:
        model = MoneyTransfer
        fields = ['amount', 'date', 'receipt']
        widgets = {
            'amount': forms.NumberInput(attrs={'class': 'form-control', 'step': '0.01', 'placeholder': 'Сумма перевода'}),
            'date': forms.DateInput(attrs={'class': 'form-control', 'type': 'date'}),
            'receipt': forms.ClearableFileInput(attrs={'class': 'form-control'}),
        }

class MultipleFileInput(forms.ClearableFileInput):
    allow_multiple_selected = True

class MultipleFileField(forms.FileField):
    def __init__(self, *args, **kwargs):
        kwargs.setdefault("widget", MultipleFileInput())
        super().__init__(*args, **kwargs)

    def clean(self, data, initial=None):
        single_file_clean = super().clean
        if isinstance(data, (list, tuple)):
            result = [single_file_clean(d, initial) for d in data]
        else:
            result = single_file_clean(data, initial)
        return result

class PhotoForm(forms.Form):
    images = MultipleFileField(
        label='Выберите фотографии',
        required=False
    )

class InteriorDoorForm(forms.ModelForm):
    class Meta:
        model = InteriorDoor
        fields = ['article', 'place', 'width', 'height', 'door_type', 'opening', 'nalichnik']
        widgets = {
            'article': forms.TextInput(attrs={'class': 'form-control'}),
            'place': forms.Select(choices=[
                ('','-'),
                ('Спальня','Спальня'),('Кухня','Кухня'),('Туалет','Туалет'),('Ванная','Ванная'),('Гардеробная','Гардеробная'),('Комната','Комната'),('Зал','Зал'),
                ('Кухня 2','Кухня 2'),('Туалет 2','Туалет 2'),('Ванная 2','Ванная 2'),('Гардеробная 2','Гардеробная 2'),('Комната 2','Комната 2'),('Зал 2','Зал 2'),
                ('Офис 1','Офис 1'),('Офис 2','Офис 2'),('Офис 3','Офис 3'),('Бойлерная','Бойлерная'),('Гараж','Гараж'),('Портал','Портал'),('Портал 2','Портал 2'),('Портал 3','Портал 3'),('Спальня 2','Спальня 2'),('Спальня 3','Спальня 3'),('Комната Детская 1','Комната Детская 1'),('Комната детская 2','Комната детская 2'),('Комната детская 3','Комната детская 3'),('Входная дверь','Входная дверь'),('1ый этаж','1ый этаж'),('2ой этаж','2ой этаж'),('3ий этаж','3ий этаж')
            ], attrs={'class': 'form-select'}),
            'width': forms.TextInput(attrs={'class': 'form-control'}),
            'height': forms.TextInput(attrs={'class': 'form-control'}),
            'door_type': forms.Select(choices=[('-','-'),('Г','Г'),('О','О')], attrs={'class': 'form-select'}),
            'opening': forms.TextInput(attrs={'class': 'form-control'}),
            'nalichnik': forms.Select(choices=[('-','-'),('с 10й','с 10й'),('с 2ух','с 2ух'),('без ОБН','без ОБН')], attrs={'class': 'form-select'}),
        }
        labels = {
            'article': 'Артикул',
            'place': 'Место установки',
            'width': 'Ширина',
            'height': 'Высота',
            'door_type': 'Тип двери',
            'opening': 'Размер проёма',
            'nalichnik': 'Наличник',
        }

InteriorDoorFormSet = modelformset_factory(
    InteriorDoor, form=InteriorDoorForm, extra=1, can_delete=True
)

class InteriorProductForm(forms.ModelForm):
    class Meta:
        model = InteriorProduct
        fields = ['article', 'name', 'qty', 'price', 'total']
        labels = {
            'article': 'Артикул',
            'name': 'Наименование изделия',
            'qty': 'Кол-во',
            'price': 'Цена',
            'total': 'Общая сумма',
        }

InteriorProductFormSet = modelformset_factory(
    InteriorProduct, form=InteriorProductForm, extra=1, can_delete=True
)

class InteriorFurnitureForm(forms.ModelForm):
    class Meta:
        model = InteriorFurniture
        fields = ['article', 'name', 'qty', 'price', 'total']
        labels = {
            'article': 'Артикул',
            'name': 'Наименование фурнитуры',
            'qty': 'Кол-во',
            'price': 'Цена',
            'total': 'Общая сумма',
        }

InteriorFurnitureFormSet = modelformset_factory(
    InteriorFurniture, form=InteriorFurnitureForm, extra=1, can_delete=True
)

class InteriorWorkForm(forms.ModelForm):
    class Meta:
        model = InteriorWork
        fields = ['name', 'qty', 'price', 'total']
        labels = {
            'name': 'Наименование вида работ',
            'qty': 'Кол-во',
            'price': 'Цена',
            'total': 'Общая сумма',
        }

InteriorWorkFormSet = modelformset_factory(
    InteriorWork, form=InteriorWorkForm, extra=1, can_delete=True
) 