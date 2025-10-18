"""
/**
 * @file: generate_interior_docx.py
 * @description: CLI-команда для генерации DOCX по межкомнатному замеру
 * @dependencies: main.views._create_interior_doc, main.models.InteriorDoorMeasurement
 * @created: 2025-08-15
 */
"""

from django.core.management.base import BaseCommand, CommandParser
from django.utils import timezone
from pathlib import Path

from main.models import InteriorDoorMeasurement
from main.views import _create_interior_doc


class Command(BaseCommand):
    help = "Сгенерировать DOCX для межкомнатного замера и сохранить на диск"

    def add_arguments(self, parser: CommandParser) -> None:
        parser.add_argument('--id', type=int, help='ID межкомнатного замера (если не указан — берётся последний)')
        parser.add_argument('--out', type=str, help='Путь к файлу *.docx (по умолчанию: ./INTERIOR_TEST_<id>.docx)')

    def handle(self, *args, **options):
        pk = options.get('id')
        if pk:
            measurement = InteriorDoorMeasurement.objects.filter(pk=pk).first()
            if not measurement:
                self.stderr.write(self.style.ERROR(f'Замер с id={pk} не найден'))
                return 1
        else:
            measurement = InteriorDoorMeasurement.objects.order_by('-id').first()
            if not measurement:
                self.stderr.write(self.style.WARNING('Нет межкомнатных замеров в базе'))
                return 0
            pk = measurement.id

        doc = _create_interior_doc(measurement)

        out_opt = options.get('out')
        if out_opt:
            out_path = Path(out_opt)
            if out_path.is_dir():
                out_path = out_path / f'INTERIOR_TEST_{pk}.docx'
        else:
            out_path = Path.cwd() / f'INTERIOR_TEST_{pk}.docx'

        with out_path.open('wb') as f:
            doc.save(f)

        self.stdout.write(self.style.SUCCESS(f'OK: {out_path}'))
        return 0


