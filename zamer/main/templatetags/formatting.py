from django import template

register = template.Library()

@register.filter
def money(value):
    try:
        # Преобразуем к float для форматирования, но без потери целых
        num = float(value)
    except Exception:
        return value
    # Разделитель тысяч — пробел, без фиксированных копеек
    if num.is_integer():
        return f"{int(num):,}".replace(",", " ")
    else:
        s = f"{num:,.2f}".replace(",", " ")
        # Убираем .00, если копейки нулевые
        if s.endswith(".00"):
            s = s[:-3]
        return s

@register.filter
def dateru(value):
    try:
        return value.strftime('%d.%m.%Y')
    except Exception:
        return value

