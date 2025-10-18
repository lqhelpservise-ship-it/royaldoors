from django.contrib import admin
from .models import EntranceDoorMeasurement, InteriorDoorMeasurement, MoneyTransfer, DoorCatalog

@admin.register(DoorCatalog)
class DoorCatalogAdmin(admin.ModelAdmin):
    list_display = ('article', 'model', 'door_type', 'price', 'color_out', 'color_in', 'is_active')
    list_filter = ('door_type', 'is_active', 'created_at')
    search_fields = ('article', 'model', 'description')
    list_editable = ('price', 'is_active')
    readonly_fields = ('created_at', 'updated_at')
    fieldsets = (
        ('Основная информация', {
            'fields': ('article', 'model', 'door_type', 'price', 'is_active')
        }),
        ('Характеристики', {
            'fields': ('color_out', 'color_in', 'width', 'height', 'description')
        }),
        ('Изображение', {
            'fields': ('image_url',)
        }),
        ('Системная информация', {
            'fields': ('created_at', 'updated_at'),
            'classes': ('collapse',)
        }),
    )
    ordering = ('article',)
    save_on_top = True

@admin.register(EntranceDoorMeasurement)
class EntranceDoorMeasurementAdmin(admin.ModelAdmin):
    list_display = ('id', 'address', 'price', 'created_at', 'updated_at', 'measurer')
    search_fields = ('address',)
    list_filter = ('measurer', 'created_at')

admin.site.register(InteriorDoorMeasurement)
admin.site.register(MoneyTransfer)
