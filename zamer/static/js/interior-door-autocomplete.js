/**
 * @file: interior-door-autocomplete.js
 * @description: Скрипт для автозаполнения полей формы межкомнатных дверей
 * @dependencies: jQuery
 * @created: 2025-01-27
 */

$(document).ready(function() {
    
    // Стандартные размеры межкомнатных дверей
    const STANDARD_SIZES = {
        width: ['600', '700', '800', '900'],
        height: ['2000', '2100', '2200']
    };
    
    // Функция для создания dropdown со стандартными размерами
    function createSizeDropdown(currentValue, sizeType) {
        const sizes = STANDARD_SIZES[sizeType];
        let options = `<option value="${currentValue}">${currentValue} (текущий)</option>`;
        
        sizes.forEach(size => {
            if (size !== currentValue) {
                options += `<option value="${size}">${size}</option>`;
            }
        });
        
        return `<select class="form-control size-selector" data-original="${currentValue}">${options}</select>`;
    }
    
    // Функция автозаполнения для одной строки дверей
    function setupAutocompleteForRow(row) {
        const articleInput = row.find('input[name*="article"]');
        if (articleInput.length === 0) return;
        
        // Добавляем контейнер для ошибок
        let errorMsg = row.find('.article-error');
        if (errorMsg.length === 0) {
            errorMsg = $('<div class="article-error" style="color:red; margin-top:5px; font-size:0.8em;"></div>');
            articleInput.after(errorMsg);
            errorMsg.hide();
        }

        let timeout = null;
        
        articleInput.on('input', function() {
            clearTimeout(timeout);
            
            const article = $(this).val().trim();
            if (!article) {
                clearRowData(row);
                errorMsg.hide();
                return;
            }
            
            // Дебаунс для избежания частых запросов
            timeout = setTimeout(() => {
                searchDoorInfo(article, row, errorMsg);
            }, 500);
        });
    }
    
    // Поиск информации о двери
    function searchDoorInfo(article, row, errorMsg) {
        $.ajax({
            url: '/api/door-info/',
            method: 'GET',
            data: { art: article },
            timeout: 5000,
            success: function(response) {
                if (response.success && response.data) {
                    fillRowData(row, response.data);
                    errorMsg.hide();
                } else {
                    showError(errorMsg, response.error || 'Дверь не найдена');
                    clearRowData(row);
                }
            },
            error: function(xhr) {
                if (xhr.status === 404) {
                    showError(errorMsg, 'Дверь с таким артикулом не найдена');
                } else {
                    showError(errorMsg, 'Ошибка при поиске двери');
                }
                clearRowData(row);
            }
        });
    }
    
    // Заполнение данных строки
    function fillRowData(row, data) {
        console.log('Заполняем данные:', data);
        
        // Заполняем основную информацию
        // Примечание: место установки (place) не заполняем - это выбирает пользователь
        
        // Заполняем размеры с возможностью выбора
        const widthCell = row.find('input[name*="width"]').closest('td');
        const heightCell = row.find('input[name*="height"]').closest('td');
        
        // Определяем стандартные размеры (из базы или дефолтные)
        const standardWidth = data.width || '800'; // дефолт 800мм
        const standardHeight = data.height || '2000'; // дефолт 2000мм
        
        // Заменяем input на select с вариантами
        if (widthCell.length > 0) {
            widthCell.html(createSizeDropdown(standardWidth, 'width'));
        }
        if (heightCell.length > 0) {
            heightCell.html(createSizeDropdown(standardHeight, 'height'));
        }
        
        // Добавляем информацию о модели и цене в виде подсказки
        const articleInput = row.find('input[name*="article"]');
        let infoTooltip = row.find('.door-info-tooltip');
        if (infoTooltip.length === 0) {
            infoTooltip = $('<div class="door-info-tooltip" style="font-size:0.8em; color:#666; margin-top:2px;"></div>');
            articleInput.after(infoTooltip);
        }
        
        const tooltipText = `${data.model} - ${data.price} руб.`;
        infoTooltip.text(tooltipText).show();
        
        // Сохраняем данные о двери для дальнейшего использования
        row.data('door-info', data);
    }
    
    // Очистка данных строки
    function clearRowData(row) {
        // Возвращаем обычные input поля вместо select
        const widthCell = row.find('.size-selector[data-original]').closest('td');
        const heightCell = row.find('.size-selector[data-original]').closest('td');
        
        widthCell.each(function() {
            const select = $(this).find('.size-selector');
            if (select.length > 0) {
                $(this).html('<input type="text" class="form-control" name="' + 
                    select.attr('name') + '" value="">');
            }
        });
        
        heightCell.each(function() {
            const select = $(this).find('.size-selector');
            if (select.length > 0) {
                $(this).html('<input type="text" class="form-control" name="' + 
                    select.attr('name') + '" value="">');
            }
        });
        
        // Удаляем подсказку с информацией о двери
        row.find('.door-info-tooltip').remove();
        
        // Удаляем сохраненные данные
        row.removeData('door-info');
    }
    
    // Показ ошибки
    function showError(errorElement, message) {
        errorElement.text(message).show();
        setTimeout(() => {
            errorElement.fadeOut();
        }, 3000);
    }
    
    // Инициализация автозаполнения для существующих строк
    $('#doors-list tr').each(function() {
        setupAutocompleteForRow($(this));
    });
    
    // Отслеживание добавления новых строк (для динамически добавляемых строк)
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'childList') {
                mutation.addedNodes.forEach(function(node) {
                    if (node.nodeType === 1 && node.tagName === 'TR') {
                        setupAutocompleteForRow($(node));
                    }
                });
            }
        });
    });
    
    // Наблюдаем за изменениями в таблице дверей
    const doorsTable = document.getElementById('doors-list');
    if (doorsTable) {
        observer.observe(doorsTable, {
            childList: true,
            subtree: true
        });
    }
    
    console.log('✅ Interior door autocomplete загружен');
}); 