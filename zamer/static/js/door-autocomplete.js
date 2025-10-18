/**
 * @file: door-autocomplete.js
 * @description: Скрипт для автозаполнения полей формы дверей
 * @dependencies: jQuery
 * @created: 2024-03-19
 */

$(document).ready(function() {
    // Универсальные селекторы для работы с Django формами
    const articleInput = $('input[name="article"]');
    const modelInput = $('input[name="door_model"]');
    const priceInput = $('input[name="door_price"]');
    
    // Проверяем что поля найдены
    if (articleInput.length === 0) {
        console.log('⚠️ Поле артикула не найдено');
        return;
    }
    
    console.log('✅ Door autocomplete загружен для входных дверей');
    
    // Добавляем контейнер для ошибок
    let errorMsg = $('<div id="article-error" style="color:red; margin-top:5px;"></div>');
    articleInput.after(errorMsg);
    errorMsg.hide();

    let timeout = null;
    
    articleInput.on('input', function() {
        clearTimeout(timeout);
        
        const article = $(this).val().trim();
        if (!article) {
            modelInput.val('');
            priceInput.val('');
            errorMsg.hide();
            return;
        }
        
        // Добавляем задержку для предотвращения частых запросов
        timeout = setTimeout(() => {
            console.log('🔍 Поиск двери с артикулом:', article);
            $.ajax({
                url: '/api/door-info/',
                data: { art: article },
                method: 'GET',
                success: function(response) {
                    console.log('✅ Получен ответ:', response);
                    if (response.success && response.data) {
                        modelInput.val(response.data.model);
                        priceInput.val(response.data.price);
                        errorMsg.hide();
                    } else {
                        modelInput.val(response.model || '');
                        priceInput.val(response.price || '');
                        errorMsg.hide();
                    }
                },
                error: function(xhr) {
                    console.log('❌ Ошибка API:', xhr.status, xhr.responseText);
                    modelInput.val('');
                    priceInput.val('');
                    let msg = 'Дверь с таким артикулом не найдена!';
                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        msg = xhr.responseJSON.error;
                    }
                    errorMsg.text(msg).show();
                }
            });
        }, 300);
    });
}); 