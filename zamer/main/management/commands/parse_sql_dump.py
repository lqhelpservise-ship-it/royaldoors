from django.core.management.base import BaseCommand
import re
import json
import datetime
import os
from main.models import DoorCatalog

class Command(BaseCommand):
    help = 'Парсинг SQL-дампа для извлечения данных о дверях'

    def add_arguments(self, parser):
        parser.add_argument('dump_file', type=str, help='Путь к файлу SQL-дампа')
        parser.add_argument('output_file', type=str, help='Путь к выходному JSON-файлу')

    def clean_value(self, value):
        """Очищает значение от кавычек и проверяет на NULL"""
        if not value or value == 'NULL':
            return None
        # Удаляем экранирование и кавычки
        value = value.strip()
        if value.startswith("'") and value.endswith("'"):
            value = value[1:-1]
        value = value.replace("\\'", "'").replace('\\"', '"')
        return value

    def parse_int(self, value):
        """Преобразует строку в целое число"""
        if not value or value == 'NULL':
            return 0
        try:
            cleaned = self.clean_value(value)
            return int(cleaned) if cleaned else 0
        except (ValueError, TypeError):
            return 0

    def parse_float(self, value):
        """Преобразует строку в число с плавающей точкой"""
        if not value or value == 'NULL':
            return 0.0
        try:
            cleaned = self.clean_value(value)
            return float(cleaned) if cleaned else 0.0
        except (ValueError, TypeError):
            return 0.0

    def parse_values(self, values_str):
        """Разбирает строку значений на отдельные поля"""
        result = []
        current_field = ''
        in_quotes = False
        
        for char in values_str:
            if char == "'" and (not current_field or current_field[-1] != '\\'):
                in_quotes = not in_quotes
                current_field += char
            elif char == ',' and not in_quotes:
                result.append(current_field.strip())
                current_field = ''
            else:
                current_field += char
                
        if current_field:
            result.append(current_field.strip())
            
        return result

    def handle(self, *args, **options):
        # Нормализуем пути для Windows
        dump_file = os.path.normpath(options['dump_file'])
        output_file = os.path.normpath(options['output_file'])
        
        self.stdout.write(f'Начинаю обработку файла: {dump_file}')
        self.stdout.write(f'Результаты будут сохранены в: {output_file}')
        
        if not os.path.exists(dump_file):
            self.stdout.write(self.style.ERROR(f'Файл не найден: {dump_file}'))
            return
            
        self.stdout.write(f'Размер файла: {os.path.getsize(dump_file)} байт')
        
        doors = []
        buffer = ''
        in_insert = False
        line_count = 0
        
        # Регулярные выражения для поиска данных
        insert_start = re.compile(r'INSERT\s+INTO\s+`shop_items`', re.IGNORECASE)
        values_start = re.compile(r'VALUES\s*\(', re.IGNORECASE)
        
        try:
            # Пробуем разные кодировки
            encodings = ['utf-8', 'utf-8-sig', 'cp1251']
            file_content = None
            
            for encoding in encodings:
                try:
                    with open(dump_file, 'r', encoding=encoding) as f:
                        file_content = f.read()
                        self.stdout.write(f'Успешно открыт файл с кодировкой {encoding}')
                        break
                except UnicodeDecodeError:
                    continue
            
            if not file_content:
                self.stdout.write(self.style.ERROR('Не удалось прочитать файл ни с одной из кодировок'))
                return
            
            # Разбиваем файл на строки
            lines = file_content.split('\n')
            total_lines = len(lines)
            
            for line_count, line in enumerate(lines, 1):
                if line_count % 1000 == 0:
                    self.stdout.write(f'Обработано строк: {line_count} из {total_lines}')
                
                if insert_start.search(line):
                    self.stdout.write(f'Найден INSERT на строке {line_count}')
                    in_insert = True
                    buffer = line
                    continue
                
                if in_insert:
                    buffer += ' ' + line.strip()
                    
                    if ';' in line:
                        in_insert = False
                        self.stdout.write(f'Обработка INSERT-запроса на строке {line_count}')
                        
                        try:
                            # Извлекаем значения
                            values_match = values_start.split(buffer)
                            if len(values_match) > 1:
                                values_str = values_match[-1].strip().rstrip(';')
                                # Разбиваем на отдельные записи
                                rows = re.findall(r'\((.*?)\)(?:,|$)', values_str)
                                
                                self.stdout.write(f'Найдено строк для обработки: {len(rows)}')
                                
                                for row in rows:
                                    try:
                                        # Разбираем значения с учетом кавычек
                                        fields = self.parse_values(row)
                                        
                                        if len(fields) >= 13:  # Проверяем, что достаточно полей
                                            # Проверяем, что это запись о двери
                                            shop_group_id = self.parse_int(fields[3])
                                            
                                            if shop_group_id in [34, 140, 131]:
                                                door = {
                                                    'article': self.clean_value(fields[1]),
                                                    'model': self.clean_value(fields[2]),
                                                    'door_type': 'entrance' if shop_group_id in [34, 140] else 'interior',
                                                    'price': self.parse_float(fields[5]),
                                                    'is_active': bool(self.parse_int(fields[6])),
                                                    'description': self.clean_value(fields[7]) or '',
                                                    'image_url': self.clean_value(fields[8]) or '',
                                                    'width': self.parse_float(fields[9]),
                                                    'height': self.parse_float(fields[10]),
                                                    'created_at': self.clean_value(fields[11]),
                                                    'updated_at': self.clean_value(fields[12])
                                                }
                                                doors.append(door)
                                                if len(doors) % 10 == 0:
                                                    self.stdout.write(f'Обработано дверей: {len(doors)}')
                                    except (IndexError, ValueError) as e:
                                        self.stdout.write(self.style.WARNING(f'Ошибка при обработке строки: {str(e)}'))
                                        self.stdout.write(f'Проблемная строка: {row[:200]}...')
                                        continue
                        except Exception as e:
                            self.stdout.write(self.style.ERROR(f'Ошибка при разборе INSERT: {str(e)}'))
                            self.stdout.write(f'Буфер: {buffer[:200]}...')
                        
                        buffer = ''
            
            # Сохраняем результаты в JSON
            output_dir = os.path.dirname(output_file)
            if output_dir and not os.path.exists(output_dir):
                os.makedirs(output_dir)
                
            with open(output_file, 'w', encoding='utf-8') as f:
                json.dump({
                    'doors': doors,
                    'total': len(doors),
                    'exported_at': datetime.datetime.now().strftime('%Y-%m-%d %H:%M:%S')
                }, f, ensure_ascii=False, indent=2)
            
            self.stdout.write(self.style.SUCCESS(f'Успешно обработано {len(doors)} дверей'))
            self.stdout.write(f'Всего обработано строк: {line_count}')
            
        except Exception as e:
            self.stdout.write(self.style.ERROR(f'Ошибка при обработке файла: {str(e)}')) 