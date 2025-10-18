from django.shortcuts import render, redirect, get_object_or_404
from django.contrib.auth.views import LoginView, LogoutView
from django.contrib.auth.decorators import login_required
from .models import EntranceDoorMeasurement, InteriorDoorMeasurement, MoneyTransfer, Photo, InteriorPhoto, InteriorDoor, InteriorProduct, InteriorFurniture, InteriorWork, DoorCatalog
from .forms import EntranceDoorMeasurementForm, InteriorDoorMeasurementForm, MoneyTransferForm, PhotoForm, InteriorDoorFormSet, InteriorProductFormSet, InteriorFurnitureFormSet, InteriorWorkFormSet
from django.db.models import Q
from datetime import datetime, date
from decimal import Decimal, ROUND_HALF_UP
import openpyxl
from openpyxl.utils import get_column_letter
from django.http import HttpResponse, Http404, JsonResponse
from django.urls import reverse
from docx import Document
from docx.shared import Inches, RGBColor, Pt
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml.ns import qn
import os
import requests
from django.core.mail import EmailMessage
from django.views.decorators.csrf import csrf_exempt
import tempfile
from django.core.exceptions import ValidationError
from django.http import HttpResponse

# Create your views here.

def healthz(request):
    return HttpResponse('ok')

@login_required
def index(request):
    query = request.GET.get('q', '').strip()
    measurements = EntranceDoorMeasurement.objects.select_related('measurer').order_by('-created_at')
    if query:
        measurements = measurements.filter(
            Q(address__icontains=query) |
            Q(contract_number__icontains=query) |
            Q(client_name__icontains=query) |
            Q(door_model__icontains=query)
        )
    return render(request, 'main/index.html', {'measurements': measurements, 'query': query})

@login_required
def interior(request):
    measurements = InteriorDoorMeasurement.objects.select_related('measurer').order_by('-created_at')
    return render(request, 'main/interior.html', {'measurements': measurements})

@login_required
def money(request):
    query = request.GET.get('q', '').strip()
    transfers = MoneyTransfer.objects.order_by('-date')
    if query:
        transfers = transfers.filter(amount__icontains=query)
    return render(request, 'main/money.html', {'transfers': transfers, 'query': query})

@login_required
def report(request):
    start_date = request.GET.get('start_date')
    end_date = request.GET.get('end_date')

    def is_success(status_value: str) -> bool:
        if not status_value:
            return False
        return 'успеш' in str(status_value).lower()

    def classify_payment(method_value: str) -> str:
        value = (method_value or '').lower()
        if 'налич' in value:
            return 'cash'
        if 'карт' in value:
            return 'card'
        if 'безнал' in value:
            return 'bank'
        return 'unknown'

    def round_rub(amount: Decimal) -> Decimal:
        if amount is None:
            amount = Decimal('0')
        if not isinstance(amount, Decimal):
            amount = Decimal(str(amount))
        return amount.quantize(Decimal('1'), rounding=ROUND_HALF_UP)

    entrance_qs = EntranceDoorMeasurement.objects.none()
    interior_qs = InteriorDoorMeasurement.objects.none()
    transfers_qs = MoneyTransfer.objects.none()

    start = end = None
    if start_date and end_date:
        try:
            start = datetime.strptime(start_date, '%Y-%m-%d').date()
            end = datetime.strptime(end_date, '%Y-%m-%d').date()
            entrance_qs = EntranceDoorMeasurement.objects.filter(created_at__date__gte=start, created_at__date__lte=end)
            interior_qs = InteriorDoorMeasurement.objects.filter(created_at__date__gte=start, created_at__date__lte=end)
            transfers_qs = MoneyTransfer.objects.filter(date__gte=start, date__lte=end)
        except Exception:
            pass

    # Детализация
    details = []
    success_count = 0
    fail_count = 0
    contracts_sum = Decimal('0')
    predoplata_sum = Decimal('0')
    predoplata_cash = Decimal('0')
    predoplata_noncash = Decimal('0')
    five_percent_total = Decimal('0')
    gas_success = 0
    gas_fail = 0

    for m in entrance_qs:
        total = m.total or Decimal('0')
        pre = m.predoplata or Decimal('0')
        contracts_sum += total
        predoplata_sum += pre
        pm = classify_payment(m.payment_method)
        if pm == 'cash':
            predoplata_cash += pre
        elif pm in ('card', 'bank'):
            predoplata_noncash += pre
        success = is_success(m.contract_status)
        if success:
            success_count += 1
            gas_success += 1
            fp = round_rub(total * Decimal('0.05'))
        else:
            fail_count += 1
            gas_fail += 1
            fp = Decimal('0')
        five_percent_total += fp
        details.append({
            'kind': 'Вход',
            'id': m.id,
            'date': m.created_at.date() if isinstance(m.created_at, datetime) else m.created_at,
            'sum': total,
            'predoplata': pre,
            'status': m.contract_status or '',
            'payment_method': m.payment_method or '',
            'gas': 400 if success else 200,
            'five_percent': fp,
            'url': reverse('edit_measurement', args=[m.id]),
        })

    for m in interior_qs:
        total = m.total or Decimal('0')
        pre = m.predoplata or Decimal('0')
        contracts_sum += total
        predoplata_sum += pre
        pm = classify_payment(m.payment_method)
        if pm == 'cash':
            predoplata_cash += pre
        elif pm in ('card', 'bank'):
            predoplata_noncash += pre
        success = is_success(m.contract_status)
        if success:
            success_count += 1
            gas_success += 1
            fp = round_rub(total * Decimal('0.05'))
        else:
            fail_count += 1
            gas_fail += 1
            fp = Decimal('0')
        five_percent_total += fp
        details.append({
            'kind': 'Межком',
            'id': m.id,
            'date': m.created_at.date() if isinstance(m.created_at, datetime) else m.created_at,
            'sum': total,
            'predoplata': pre,
            'status': m.contract_status or '',
            'payment_method': m.payment_method or '',
            'gas': 400 if success else 200,
            'five_percent': fp,
            'url': reverse('edit_interior_measurement', args=[m.id]),
        })

    transfers_sum = Decimal('0')
    for t in transfers_qs:
        amount = t.amount or Decimal('0')
        transfers_sum += amount
        details.append({
            'kind': 'Перевод',
            'id': t.number,
            'date': t.date,
            'sum': amount,
            'predoplata': None,
            'status': None,
            'payment_method': None,
            'gas': None,
            'five_percent': None,
            'url': (t.receipt.url if getattr(t, 'receipt', None) else reverse('money')),
        })

    # Сортировка детализации по дате (убывание)
    details.sort(key=lambda x: x['date'] or date.min, reverse=True)

    gas_total = gas_success * 400 + gas_fail * 200
    payout = five_percent_total - transfers_sum - Decimal(str(gas_total))

    summaries = {
        'measurer': str(request.user),
        'success_count': success_count,
        'fail_count': fail_count,
        'gas_success': gas_success,
        'gas_fail': gas_fail,
        'gas_total': gas_total,
        'contracts_sum': contracts_sum,
        'predoplata_sum': predoplata_sum,
        'predoplata_cash': predoplata_cash,
        'predoplata_noncash': predoplata_noncash,
        'five_percent_total': five_percent_total,
        'transfers_sum': transfers_sum,
        'payout': payout,
    }

    return render(request, 'main/report.html', {
        'start_date': start_date,
        'end_date': end_date,
        'details': details,
        'summaries': summaries,
    })

@login_required
def add_measurement(request):
    if request.method == 'POST':
        form = EntranceDoorMeasurementForm(request.POST)
        if form.is_valid():
            measurement = form.save(commit=False)
            measurement.measurer = request.user
            measurement.save()
            return redirect('index')
    else:
        form = EntranceDoorMeasurementForm()
    return render(request, 'main/add_measurement.html', {'form': form})

@login_required
def add_interior_measurement(request):
    if request.method == 'POST':
        form = InteriorDoorMeasurementForm(request.POST)
        door_formset = InteriorDoorFormSet(request.POST, queryset=InteriorDoor.objects.none(), prefix='doors')
        product_formset = InteriorProductFormSet(request.POST, queryset=InteriorProduct.objects.none(), prefix='products')
        furniture_formset = InteriorFurnitureFormSet(request.POST, queryset=InteriorFurniture.objects.none(), prefix='furniture')
        work_formset = InteriorWorkFormSet(request.POST, queryset=InteriorWork.objects.none(), prefix='works')
        if (form.is_valid() and door_formset.is_valid() and product_formset.is_valid() and
            furniture_formset.is_valid() and work_formset.is_valid()):
            measurement = form.save()
            for formset in [door_formset, product_formset, furniture_formset, work_formset]:
                items = formset.save(commit=False)
                for item in items:
                    item.measurement = measurement
                    item.save()
            return redirect('interior_measurements')
    else:
        form = InteriorDoorMeasurementForm()
        door_formset = InteriorDoorFormSet(queryset=InteriorDoor.objects.none(), prefix='doors')
        product_formset = InteriorProductFormSet(queryset=InteriorProduct.objects.none(), prefix='products')
        furniture_formset = InteriorFurnitureFormSet(queryset=InteriorFurniture.objects.none(), prefix='furniture')
        work_formset = InteriorWorkFormSet(queryset=InteriorWork.objects.none(), prefix='works')
    return render(request, 'main/add_interior_measurement.html', {
        'form': form,
        'door_formset': door_formset,
        'product_formset': product_formset,
        'furniture_formset': furniture_formset,
        'work_formset': work_formset,
    })

@login_required
def interior_measurements(request):
    measurements = InteriorDoorMeasurement.objects.select_related('measurer').order_by('-created_at')
    return render(request, 'main/interior_measurements.html', {'measurements': measurements})

@login_required
def add_money_transfer(request):
    if request.method == 'POST':
        form = MoneyTransferForm(request.POST, request.FILES)
        if form.is_valid():
            form.save()
            return redirect('money')
    else:
        form = MoneyTransferForm()
    return render(request, 'main/add_money_transfer.html', {'form': form})

@login_required
def export_report_excel(request):
    start_date = request.GET.get('start_date')
    end_date = request.GET.get('end_date')
    entrance_measurements = interior_measurements = []
    if start_date and end_date:
        try:
            start = datetime.strptime(start_date, '%Y-%m-%d')
            end = datetime.strptime(end_date, '%Y-%m-%d')
            entrance_measurements = EntranceDoorMeasurement.objects.filter(created_at__date__gte=start, created_at__date__lte=end)
            interior_measurements = InteriorDoorMeasurement.objects.filter(created_at__date__gte=start, created_at__date__lte=end)
        except Exception:
            entrance_measurements = EntranceDoorMeasurement.objects.none()
            interior_measurements = InteriorDoorMeasurement.objects.none()
    wb = openpyxl.Workbook()
    ws1 = wb.active
    ws1.title = 'Входные двери'
    ws1.append(['ID', 'Адрес', 'Стоимость', 'Дата', 'Замерщик'])
    for m in entrance_measurements:
        ws1.append([m.id, m.address, m.price, m.created_at.strftime('%d.%m.%Y'), str(m.measurer)])
    ws2 = wb.create_sheet('Межкомнатные двери')
    ws2.append(['ID', 'Адрес', 'Стоимость', 'Дата', 'Замерщик'])
    for m in interior_measurements:
        ws2.append([m.id, m.address, m.price, m.created_at.strftime('%d.%m.%Y'), str(m.measurer)])
    for ws in [ws1, ws2]:
        for col in ws.columns:
            max_length = 0
            column = col[0].column_letter
            for cell in col:
                try:
                    if len(str(cell.value)) > max_length:
                        max_length = len(str(cell.value))
                except:
                    pass
            ws.column_dimensions[column].width = max_length + 2
    response = HttpResponse(content_type='application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
    response['Content-Disposition'] = 'attachment; filename=report.xlsx'
    wb.save(response)
    return response

def set_tnr(paragraph, size=9):
    for run in paragraph.runs:
        run.font.name = 'Times New Roman'
        run.font.size = Pt(size)
        run._element.rPr.rFonts.set(qn('w:eastAsia'), 'Times New Roman')

def set_tnr_cell(cell, size=9):
    for paragraph in cell.paragraphs:
        set_tnr(paragraph, size)

@login_required
def generate_order_docx(request, pk):
    measurement = get_object_or_404(EntranceDoorMeasurement, pk=pk)
    doc = Document()
    style = doc.styles['Normal']
    style.font.name = 'Times New Roman'
    style.font.size = Pt(9)
    # Установить поля страницы 1 см
    sections = doc.sections
    for section in sections:
        section.top_margin = section.bottom_margin = section.left_margin = section.right_margin = Inches(0.4)

    # --- Трёхколоночная шапка ---
    table = doc.add_table(rows=1, cols=3)
    table.autofit = True
    left, center, right = table.rows[0].cells
    # Левая колонка
    left_par = left.paragraphs[0]
    left_par.add_run(f"Дверь {measurement.door_model}\nАртикул: {measurement.article}\nСтоимость двери: {measurement.door_price} руб.")
    set_tnr(left_par, 9)
    # Центр
    center_par = center.paragraphs[0]
    run = center_par.add_run("royaldoors.shop\nИНТЕРНЕТ-МАГАЗИН\nВХОДНЫЕ И МЕЖКОМНАТНЫЕ ДВЕРИ ОТ ПРОИЗВОДИТЕЛЯ")
    run.bold = True
    run.font.size = Pt(10)
    set_tnr(center_par, 10)
    center_par.alignment = WD_ALIGN_PARAGRAPH.CENTER
    # Правая колонка
    right_par = right.paragraphs[0]
    right_par.add_run("8 (495) 190 - 70 - 45\ninfo@royaldoors.shop")
    set_tnr(right_par, 9)
    right_par.alignment = WD_ALIGN_PARAGRAPH.RIGHT
    # --- Заголовок ---
    p = doc.add_paragraph()
    run = p.add_run(f"НАРЯД-ЗАКАЗ № {measurement.contract_number} от {measurement.contract_date}")
    run.bold = True
    run.font.size = Pt(12)
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    set_tnr(p, 12)
    # --- Блок с картинкой и данными ---
    static_dir = os.path.join(os.path.dirname(__file__), '..', 'static')
    if measurement.opening and measurement.opening.lower().startswith('л'):
        img_path = os.path.join(static_dir, 'door_left.png')
        door_side = "Левая"
    else:
        img_path = os.path.join(static_dir, 'door_right.png')
        door_side = "Правая"
    table2 = doc.add_table(rows=1, cols=2)
    table2.autofit = True
    left_cell, right_cell = table2.rows[0].cells
    # Слева: картинка и подпись
    left_par = left_cell.paragraphs[0]
    left_par.alignment = WD_ALIGN_PARAGRAPH.CENTER
    left_par.add_run(f"{door_side} наружная дверь\nДверь открывается наружу\n")
    if os.path.exists(img_path):
        try:
            left_par.add_run().add_picture(img_path, width=Inches(1.2))
        except Exception as e:
            left_par.add_run("[нет изображения]")
    else:
        left_par.add_run("[нет изображения]")
    set_tnr_cell(left_cell, 9)
    # Справа: основные данные
    def add_bold_line(cell, label, value):
        par = cell.add_paragraph()
        run = par.add_run(label)
        run.bold = True
        run.font.name = 'Times New Roman'
        run.font.size = Pt(9)
        run._element.rPr.rFonts.set(qn('w:eastAsia'), 'Times New Roman')
        par.add_run(f" {value if value else '-'}")
        set_tnr(par, 9)
    add_bold_line(right_cell, "Дата доставки:", measurement.delivery_date)
    add_bold_line(right_cell, "Замерщик:", measurement.measurer)
    add_bold_line(right_cell, "Телефон заказчика:", measurement.client_phone)
    add_bold_line(right_cell, "ФИО заказчика:", measurement.client_name)
    add_bold_line(right_cell, "Адрес:", measurement.install_address or measurement.address)
    set_tnr_cell(right_cell, 9)
    # --- Таблица параметров (две компактные колонки, как у конкурента) ---
    params_table = doc.add_table(rows=0, cols=2)
    params_table.autofit = True
    params_table.allow_autofit = True
    left_params = [
        ("Тип двери:", measurement.type),
        ("Обналичка:", measurement.obnalichka),
        ("Цвет металла:", measurement.metal_color),
        ("Цвет снаружи:", measurement.color_out),
        ("Рисунок снаружи:", measurement.risunok_out),
        ("Отделка снаружи:", measurement.otdeka_out),
        ("Цвет внутри:", measurement.color_in),
        ("Рисунок внутри:", measurement.risunok_in),
        ("Отделка внутри:", measurement.otdeka_in),
        ("Замок верхний:", measurement.zamok_top),
        ("Замок нижний:", measurement.zamok_bottom),
        ("Цилиндр:", measurement.cilindr),
        ("Броненакладка нижняя:", measurement.bronenakladka),
        ("Ключевина верхняя:", measurement.kluchevina),
        ("Задвижка ночная:", measurement.zadvijka),
        ("Доводчик:", measurement.dovodchik),
        ("Размер проема:", f"{measurement.width or '-'}x{measurement.height or '-'}x{measurement.proem_depth or '-'}"),
    ]
    right_params = [
        ("Ручки:", measurement.ruchki),
        ("Крюк:", measurement.kruk),
        ("Доборы + наличник:", measurement.dobory),
        ("Конструкция коробки:", measurement.korobka),
        ("Конструкция полотна:", measurement.polotno),
        ("Кол-во контуров:", measurement.kontur),
        ("Установка:", f"{measurement.ustanovka} руб." if measurement.ustanovka else '-'),
        ("Демонтаж двери:", f"{measurement.demontaj} руб." if measurement.demontaj else '-'),
        ("Расширение проема:", f"{measurement.proem_expand} руб." if measurement.proem_expand else '-'),
        ("Утепление короба:", measurement.uteplenie),
        ("Врезка глазка:", f"{measurement.vrezka if measurement.vrezka else '-'}, {measurement.glazok_height if measurement.glazok_height else '-'} мм."),
        ("Уши:", measurement.ushi),
        ("Подъем на руках:", f"{measurement.podem} руб." if measurement.podem else '-'),
        ("Доставка:", f"{measurement.dostavka} руб." if measurement.dostavka else '-'),
        ("Скидка:", f"{measurement.skidka} руб." if measurement.skidka else '-'),
    ]
    for i in range(max(len(left_params), len(right_params))):
        row_cells = params_table.add_row().cells
        # Левая колонка
        left_par = row_cells[0].paragraphs[0]
        left_run = left_par.add_run(left_params[i][0] if i < len(left_params) else "")
        left_run.bold = True
        left_run.font.name = 'Times New Roman'
        left_run.font.size = Pt(9)
        left_run._element.rPr.rFonts.set(qn('w:eastAsia'), 'Times New Roman')
        left_par.add_run(f" {left_params[i][1] if left_params[i][1] else '-'}" if i < len(left_params) else "")
        set_tnr(left_par, 9)
        # Правая колонка
        right_par = row_cells[1].paragraphs[0]
        right_run = right_par.add_run(right_params[i][0] if i < len(right_params) else "")
        right_run.bold = True
        right_run.font.name = 'Times New Roman'
        right_run.font.size = Pt(9)
        right_run._element.rPr.rFonts.set(qn('w:eastAsia'), 'Times New Roman')
        right_par.add_run(f" {right_params[i][1] if right_params[i][1] else '-'}" if i < len(right_params) else "")
        set_tnr(right_par, 9)
    # --- Дополнительно и особенности ---
    if measurement.extra_work:
        p = doc.add_paragraph()
        run = p.add_run(f"Дополнительно: ")
        run.bold = True
        run.font.name = 'Times New Roman'
        run.font.size = Pt(9)
        run._element.rPr.rFonts.set(qn('w:eastAsia'), 'Times New Roman')
        p.add_run(f"{measurement.extra_work}")
        set_tnr(p, 9)
    if measurement.features:
        p = doc.add_paragraph()
        run = p.add_run(f"Особенности: ")
        run.bold = True
        run.font.name = 'Times New Roman'
        run.font.size = Pt(9)
        run._element.rPr.rFonts.set(qn('w:eastAsia'), 'Times New Roman')
        p.add_run(f"{measurement.features}")
        set_tnr(p, 9)
    # --- Итоговые суммы ---
    p = doc.add_paragraph()
    run = p.add_run(f"Предоплата: {measurement.predoplata} руб.")
    run.bold = True
    run.font.size = Pt(10)
    run.font.name = 'Times New Roman'
    run._element.rPr.rFonts.set(qn('w:eastAsia'), 'Times New Roman')
    p.add_run("\t\t")
    run2 = p.add_run(f"Итого по смете: {measurement.total} руб.")
    run2.bold = True
    run2.font.size = Pt(10)
    run2.font.name = 'Times New Roman'
    run2._element.rPr.rFonts.set(qn('w:eastAsia'), 'Times New Roman')
    set_tnr(p, 10)
    # --- Подпись ---
    p = doc.add_paragraph("Замер произведён в соответствии с моими пожеланиями. С конструкцией, комплектацией, цветом, стороной открывания, доп. работами ознакомлен(а) и согласен(на).\n")
    set_tnr(p, 9)
    p = doc.add_paragraph("________________ / ________________\n")
    set_tnr(p, 9)
    # --- Ссылка на договор оферты ---
    p = doc.add_paragraph("Договор оферты: ")
    oferta_url = "https://royaldoors.shop/politics/"
    r = p.add_run(oferta_url)
    r.font.color.rgb = RGBColor(0, 0, 255)
    r.underline = True
    r.font.name = 'Times New Roman'
    r.font.size = Pt(9)
    r._element.rPr.rFonts.set(qn('w:eastAsia'), 'Times New Roman')
    set_tnr(p, 9)
    # --- Сохраняем и отдаём файл ---
    response = HttpResponse(content_type='application/vnd.openxmlformats-officedocument.wordprocessingml.document')
    response['Content-Disposition'] = f'attachment; filename=order_{measurement.pk}.docx'
    doc.save(response)
    return response

def _fmt_money(value):
    try:
        num = float(value or 0)
    except Exception:
        return str(value)
    if float(num).is_integer():
        return f"{int(num):,}".replace(",", " ")
    s = f"{num:,.2f}".replace(",", " ")
    if s.endswith('.00'):
        s = s[:-3]
    return s

def _create_interior_doc(measurement: InteriorDoorMeasurement) -> Document:
    doc = Document()
    style = doc.styles['Normal']
    style.font.name = 'Times New Roman'
    style.font.size = Pt(9)
    for section in doc.sections:
        section.top_margin = section.bottom_margin = section.left_margin = section.right_margin = Inches(0.4)

    # Шапка (3 колонки)
    table = doc.add_table(rows=1, cols=3)
    table.autofit = True
    left, center, right = table.rows[0].cells
    left_par = left.paragraphs[0]
    left_par.add_run(
        f"royaldoors.shop\nМежкомнатных дверей\nДата доставки: {measurement.delivery_date or '-'}\n"
    )
    set_tnr(left_par, 9)
    center_par = center.paragraphs[0]
    run = center_par.add_run("royaldoors.shop\nИНТЕРНЕТ-МАГАЗИН\nМЕЖКОМНАТНЫЕ ДВЕРИ")
    run.bold = True
    run.font.size = Pt(10)
    set_tnr(center_par, 10)
    center_par.alignment = WD_ALIGN_PARAGRAPH.CENTER
    right_par = right.paragraphs[0]
    right_par.add_run("8 (495) 190 - 70 - 45\ninfo@royaldoors.shop")
    set_tnr(right_par, 9)
    right_par.alignment = WD_ALIGN_PARAGRAPH.RIGHT

    # Заголовок документа
    p = doc.add_paragraph()
    run = p.add_run(f"НАРЯД-ЗАКАЗ № {measurement.contract_number or '-'} от {measurement.contract_date or '-'}")
    run.bold = True
    run.font.size = Pt(12)
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    set_tnr(p, 12)

    # Блок данных заказчика
    info = doc.add_table(rows=3, cols=3)
    info.style = 'Light List Accent 1'
    hdrs = [
        ("Замерщик:", str(measurement.measurer or '-')),
        ("Заказчик:", measurement.client_name or '-'),
        ("Телефон:", measurement.client_phone or '-'),
    ]
    for i, (k, v) in enumerate(hdrs):
        c1 = info.cell(i, 0)
        c1.text = k
        set_tnr_cell(c1, 9)
        c2 = info.cell(i, 1)
        c2.text = v
        set_tnr_cell(c2, 9)
        c3 = info.cell(i, 2)
        if i == 0:
            c3.text = f"Адрес: {measurement.install_address or measurement.address or '-'}"
        elif i == 1:
            c3.text = f"E-mail: {measurement.client_email or '-'}"
        else:
            c3.text = f"Артикул: {measurement.article or '-'}"
        set_tnr_cell(c3, 9)

    # Таблица заказа по межкомнатным дверям
    doc.add_paragraph('')
    doc.add_paragraph('Заказ')
    doors_table = doc.add_table(rows=1, cols=8)
    doors_table.style = 'Table Grid'
    headers = [
        '№', 'Артикул', 'Место установки', 'Ширина', 'Высота', 'Тип двери', 'Размер проема', 'Наличник'
    ]
    for j, h in enumerate(headers):
        cell = doors_table.rows[0].cells[j]
        cell.text = h
        set_tnr_cell(cell, 9)
    doors = InteriorDoor.objects.filter(measurement=measurement).order_by('id')
    for idx, d in enumerate(doors, start=1):
        row = doors_table.add_row().cells
        values = [
            str(idx), d.article or '-', d.place or '-', d.width or '-', d.height or '-',
            d.door_type or '-', d.opening or '-', d.nalichnik or '-',
        ]
        for j, val in enumerate(values):
            row[j].text = str(val)
            set_tnr_cell(row[j], 9)

    # Итоги по оплате на первой странице
    total_sum = measurement.total or 0
    products_sum = sum([(p.total or 0) for p in InteriorProduct.objects.filter(measurement=measurement)])
    furniture_sum = sum([(f.total or 0) for f in InteriorFurniture.objects.filter(measurement=measurement)])
    works_sum = sum([(w.total or 0) for w in InteriorWork.objects.filter(measurement=measurement)])
    if not total_sum:
        try:
            total_sum = (products_sum or 0) + (furniture_sum or 0) + (works_sum or 0)
        except Exception:
            total_sum = 0
    predoplata = measurement.predoplata or 0
    remain = (total_sum or 0) - (predoplata or 0)

    p = doc.add_paragraph()
    p.add_run(f"Общая сумма: {_fmt_money(total_sum)} руб.\t\t").bold = True
    p.add_run(f"Авансовый платеж: {_fmt_money(predoplata)} руб.\t\t").bold = True
    p.add_run(f"Окончательный расчет: {_fmt_money(remain)} руб.").bold = True
    set_tnr(p, 10)

    # Разрыв страницы
    doc.add_page_break()

    # Таблица изделий (InteriorProduct)
    products = InteriorProduct.objects.filter(measurement=measurement).order_by('id')
    doc.add_paragraph('Двери и погонажные изделия')
    prod_table = doc.add_table(rows=1, cols=6)
    prod_table.style = 'Table Grid'
    for j, h in enumerate(['№', 'Артикул', 'Наименование изделия', 'Кол-во', 'Цена', 'Общая сумма']):
        prod_table.rows[0].cells[j].text = h
        set_tnr_cell(prod_table.rows[0].cells[j], 9)
    for idx, pitem in enumerate(products, start=1):
        row = prod_table.add_row().cells
        vals = [
            str(idx), pitem.article or '-', pitem.name or '-', str(pitem.qty or ''),
            _fmt_money(pitem.price or 0), _fmt_money(pitem.total or 0)
        ]
        for j, val in enumerate(vals):
            row[j].text = str(val)
            set_tnr_cell(row[j], 9)
    if products:
        row = prod_table.add_row().cells
        row[0].merge(row[4])
        row[0].text = 'Итого:'
        set_tnr_cell(row[0], 9)
        row[5].text = _fmt_money(products_sum)
        set_tnr_cell(row[5], 9)

    # Таблица фурнитуры (InteriorFurniture)
    furniture = InteriorFurniture.objects.filter(measurement=measurement).order_by('id')
    doc.add_paragraph('')
    doc.add_paragraph('Фурнитура')
    furn_table = doc.add_table(rows=1, cols=6)
    furn_table.style = 'Table Grid'
    for j, h in enumerate(['№', 'Артикул', 'Наименование фурнитуры', 'Кол-во', 'Цена', 'Общая сумма']):
        furn_table.rows[0].cells[j].text = h
        set_tnr_cell(furn_table.rows[0].cells[j], 9)
    for idx, fitem in enumerate(furniture, start=1):
        row = furn_table.add_row().cells
        vals = [
            str(idx), fitem.article or '-', fitem.name or '-', str(fitem.qty or ''),
            _fmt_money(fitem.price or 0), _fmt_money(fitem.total or 0)
        ]
        for j, val in enumerate(vals):
            row[j].text = str(val)
            set_tnr_cell(row[j], 9)
    if furniture:
        row = furn_table.add_row().cells
        row[0].merge(row[4])
        row[0].text = 'Итого:'
        set_tnr_cell(row[0], 9)
        row[5].text = _fmt_money(furniture_sum)
        set_tnr_cell(row[5], 9)

    # Разрыв страницы
    doc.add_page_break()

    # Таблица работ (InteriorWork)
    works = InteriorWork.objects.filter(measurement=measurement).order_by('id')
    doc.add_paragraph('Монтажные работы и доставка')
    work_table = doc.add_table(rows=1, cols=5)
    work_table.style = 'Table Grid'
    for j, h in enumerate(['№', 'Наименование вида работ', 'Кол-во', 'Цена', 'Общая сумма']):
        work_table.rows[0].cells[j].text = h
        set_tnr_cell(work_table.rows[0].cells[j], 9)
    for idx, witem in enumerate(works, start=1):
        row = work_table.add_row().cells
        vals = [
            str(idx), witem.name or '-', str(witem.qty or ''), _fmt_money(witem.price or 0), _fmt_money(witem.total or 0)
        ]
        for j, val in enumerate(vals):
            row[j].text = str(val)
            set_tnr_cell(row[j], 9)
    if works:
        row = work_table.add_row().cells
        row[0].merge(row[3])
        row[0].text = 'Итого:'
        set_tnr_cell(row[0], 9)
        row[4].text = _fmt_money(works_sum)
        set_tnr_cell(row[4], 9)

    # Особенности и общий итог
    doc.add_paragraph('')
    if measurement.features:
        feat = doc.add_paragraph('Особенности:')
        feat.runs[0].bold = True
        set_tnr(feat, 9)
        pfeat = doc.add_paragraph(str(measurement.features))
        set_tnr(pfeat, 9)
    total_text = doc.add_paragraph(f"Общая сумма: {_fmt_money(total_sum)} руб.")
    total_text.runs[0].bold = True
    total_text.alignment = WD_ALIGN_PARAGRAPH.RIGHT
    set_tnr(total_text, 10)

    # Подписи и оферта
    p = doc.add_paragraph("\nЗамер проведен в соответствии с моими пожеланиями...\n")
    set_tnr(p, 9)
    p = doc.add_paragraph("________________ / ________________\n")
    set_tnr(p, 9)
    p = doc.add_paragraph("Договор оферты: ")
    oferta_url = "https://royaldoors.shop/politics/"
    r = p.add_run(oferta_url)
    r.font.color.rgb = RGBColor(0, 0, 255)
    r.underline = True
    r.font.name = 'Times New Roman'
    r.font.size = Pt(9)
    r._element.rPr.rFonts.set(qn('w:eastAsia'), 'Times New Roman')
    set_tnr(p, 9)

    return doc

@login_required
def generate_interior_order_docx(request, pk):
    measurement = get_object_or_404(InteriorDoorMeasurement, pk=pk)
    doc = _create_interior_doc(measurement)
    response = HttpResponse(content_type='application/vnd.openxmlformats-officedocument.wordprocessingml.document')
    response['Content-Disposition'] = f'attachment; filename=interior_order_{measurement.pk}.docx'
    doc.save(response)
    return response

@csrf_exempt
@login_required
def send_order_docx_email(request):
    if request.method != 'POST':
        return JsonResponse({'success': False, 'error': 'Метод не поддерживается'}, status=405)
    try:
        pk = request.POST.get('id')
        email = request.POST.get('email')
        if not pk or not email:
            return JsonResponse({'success': False, 'error': 'Не передан id или e-mail'})
        measurement = get_object_or_404(EntranceDoorMeasurement, pk=pk)
        # Генерируем docx во временный файл
        doc = Document()
        # ... (сюда можно вынести код из generate_order_docx для генерации docx) ...
        # Для краткости — используем существующую функцию
        # Но здесь нужно повторить код генерации docx, чтобы сохранить во временный файл
        # --- КОПИРУЕМ КОД ГЕНЕРАЦИИ DOCX ИЗ generate_order_docx ---
        style = doc.styles['Normal']
        style.font.name = 'Times New Roman'
        style.font.size = Pt(9)
        sections = doc.sections
        for section in sections:
            section.top_margin = section.bottom_margin = section.left_margin = section.right_margin = Inches(0.4)
        # ... (остальной код генерации docx, как в generate_order_docx) ...
        # --- КОНЕЦ КОПИРОВАНИЯ ---
        # Сохраняем docx во временный файл
        with tempfile.NamedTemporaryFile(suffix='.docx', delete=False) as tmp:
            doc.save(tmp.name)
            tmp_path = tmp.name
        # Отправляем письмо
        subject = f"Ваш заказ №{measurement.contract_number}"
        body = "Здравствуйте!\n\nВо вложении — ваш заказ в формате docx.\n\nС уважением, royaldoors.shop"
        email_msg = EmailMessage(subject, body, to=[email])
        email_msg.attach(f'order_{measurement.pk}.docx', open(tmp_path, 'rb').read(), 'application/vnd.openxmlformats-officedocument.wordprocessingml.document')
        email_msg.send()
        os.remove(tmp_path)
        return JsonResponse({'success': True})
    except Exception as e:
        return JsonResponse({'success': False, 'error': str(e)})

@csrf_exempt
@login_required
def send_interior_order_docx_email(request):
    if request.method != 'POST':
        return JsonResponse({'success': False, 'error': 'Метод не поддерживается'}, status=405)
    try:
        pk = request.POST.get('id')
        email = request.POST.get('email')
        if not pk or not email:
            return JsonResponse({'success': False, 'error': 'Не передан id или e-mail'})
        measurement = get_object_or_404(InteriorDoorMeasurement, pk=pk)
        doc = _create_interior_doc(measurement)
        with tempfile.NamedTemporaryFile(suffix='.docx', delete=False) as tmp:
            doc.save(tmp.name)
            tmp_path = tmp.name
        subject = f"Ваш заказ №{measurement.contract_number}"
        body = "Здравствуйте!\n\nВо вложении — ваш заказ в формате docx.\n\nС уважением, royaldoors.shop"
        email_msg = EmailMessage(subject, body, to=[email])
        email_msg.attach(f'interior_order_{measurement.pk}.docx', open(tmp_path, 'rb').read(), 'application/vnd.openxmlformats-officedocument.wordprocessingml.document')
        email_msg.send()
        os.remove(tmp_path)
        return JsonResponse({'success': True})
    except Exception as e:
        return JsonResponse({'success': False, 'error': str(e)})

@login_required
def photos_view(request, pk):
    measurement = get_object_or_404(EntranceDoorMeasurement, pk=pk)
    photos = measurement.photos.all()
    error = None
    if request.method == 'POST':
        form = PhotoForm(request.POST, request.FILES)
        files = request.FILES.getlist('images')
        if len(files) > 10:
            error = 'Можно загрузить не более 10 фотографий за раз.'
        elif photos.count() + len(files) > 10:
            error = f'Всего к замеру можно прикрепить не более 10 фотографий. Сейчас уже загружено: {photos.count()}.'
        elif form.is_valid():
            for f in files:
                photo = Photo(measurement=measurement, image=f)
                try:
                    photo.full_clean()
                    photo.save()
                except ValidationError as e:
                    error = str(e)
                    break
            if not error:
                return redirect('photos_view', pk=pk)
    else:
        form = PhotoForm()
    return render(request, 'main/photos.html', {'measurement': measurement, 'photos': photos, 'form': form, 'error': error})

@login_required
def delete_photo_view(request, photo_id):
    photo = get_object_or_404(Photo, pk=photo_id)
    measurement_id = photo.measurement.id
    if request.method == 'POST':
        photo.image.delete()
        photo.delete()
        return redirect('photos_view', pk=measurement_id)
    return render(request, 'main/delete_photo_confirm.html', {'photo': photo})

@login_required
def photos_interior_view(request, pk):
    measurement = get_object_or_404(InteriorDoorMeasurement, pk=pk)
    photos = measurement.photos.all()
    error = None
    if request.method == 'POST':
        form = PhotoForm(request.POST, request.FILES)
        files = request.FILES.getlist('images')
        if len(files) > 10:
            error = 'Можно загрузить не более 10 фотографий за раз.'
        elif photos.count() + len(files) > 10:
            error = f'Всего к замеру можно прикрепить не более 10 фотографий. Сейчас уже загружено: {photos.count()}.'
        elif form.is_valid():
            for f in files:
                photo = InteriorPhoto(measurement=measurement, image=f)
                try:
                    photo.full_clean()
                    photo.save()
                except ValidationError as e:
                    error = str(e)
                    break
            if not error:
                return redirect('photos_interior_view', pk=pk)
    else:
        form = PhotoForm()
    return render(request, 'main/photos_interior.html', {'measurement': measurement, 'photos': photos, 'form': form, 'error': error})

@login_required
def delete_interior_photo_view(request, photo_id):
    photo = get_object_or_404(InteriorPhoto, pk=photo_id)
    measurement_id = photo.measurement.id
    if request.method == 'POST':
        photo.image.delete()
        photo.delete()
        return redirect('photos_interior_view', pk=measurement_id)
    return render(request, 'main/delete_photo_confirm.html', {'photo': photo})

@login_required
def edit_measurement(request, pk):
    measurement = get_object_or_404(EntranceDoorMeasurement, pk=pk)
    if request.method == 'POST':
        form = EntranceDoorMeasurementForm(request.POST, instance=measurement)
        if form.is_valid():
            form.save()
            return redirect('index')
    else:
        form = EntranceDoorMeasurementForm(instance=measurement)
    return render(request, 'main/add_measurement.html', {'form': form, 'edit_mode': True, 'measurement': measurement})

@login_required
def delete_measurement(request, pk):
    measurement = get_object_or_404(EntranceDoorMeasurement, pk=pk)
    if request.method == 'POST':
        measurement.delete()
        return redirect('index')
    return render(request, 'main/delete_measurement_confirm.html', {'measurement': measurement})

@login_required
def edit_interior_measurement(request, pk):
    measurement = get_object_or_404(InteriorDoorMeasurement, pk=pk)
    if request.method == 'POST':
        form = InteriorDoorMeasurementForm(request.POST, instance=measurement)
        door_formset = InteriorDoorFormSet(request.POST, queryset=InteriorDoor.objects.filter(measurement=measurement), prefix='doors')
        product_formset = InteriorProductFormSet(request.POST, queryset=InteriorProduct.objects.filter(measurement=measurement), prefix='products')
        furniture_formset = InteriorFurnitureFormSet(request.POST, queryset=InteriorFurniture.objects.filter(measurement=measurement), prefix='furniture')
        work_formset = InteriorWorkFormSet(request.POST, queryset=InteriorWork.objects.filter(measurement=measurement), prefix='works')
        if (form.is_valid() and door_formset.is_valid() and product_formset.is_valid() and
            furniture_formset.is_valid() and work_formset.is_valid()):
            form.save()
            # Сохраняем formset'ы с установкой FK для новых объектов и удалением помеченных
            def save_formset(fs, model_cls):
                items = fs.save(commit=False)
                for obj in items:
                    if getattr(obj, 'measurement_id', None) is None:
                        obj.measurement = measurement
                    obj.save()
                # Удаление помеченных
                for obj in fs.deleted_objects:
                    obj.delete()

            save_formset(door_formset, InteriorDoor)
            save_formset(product_formset, InteriorProduct)
            save_formset(furniture_formset, InteriorFurniture)
            save_formset(work_formset, InteriorWork)
            return redirect('interior_measurements')
    else:
        form = InteriorDoorMeasurementForm(instance=measurement)
        door_formset = InteriorDoorFormSet(queryset=InteriorDoor.objects.filter(measurement=measurement), prefix='doors')
        product_formset = InteriorProductFormSet(queryset=InteriorProduct.objects.filter(measurement=measurement), prefix='products')
        furniture_formset = InteriorFurnitureFormSet(queryset=InteriorFurniture.objects.filter(measurement=measurement), prefix='furniture')
        work_formset = InteriorWorkFormSet(queryset=InteriorWork.objects.filter(measurement=measurement), prefix='works')
    return render(request, 'main/add_interior_measurement.html', {
        'form': form,
        'door_formset': door_formset,
        'product_formset': product_formset,
        'furniture_formset': furniture_formset,
        'work_formset': work_formset,
        'edit_mode': True,
        'measurement': measurement,
    })

@login_required
def delete_interior_measurement(request, pk):
    measurement = get_object_or_404(InteriorDoorMeasurement, pk=pk)
    if request.method == 'POST':
        measurement.delete()
        return redirect('interior_measurements')
    return render(request, 'main/delete_interior_measurement_confirm.html', {'measurement': measurement})
