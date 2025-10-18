/**
 * T-Bank Custom Button Integration v3.0 (ФИНАЛЬНАЯ РАБОЧАЯ)
 * Проверяет загрузку API перед созданием кнопок
 */

(function() {
    'use strict';
    
    console.log('T-Bank Custom Button v3.0: скрипт загружен');
    
    // Проверка загрузки T-Bank API
    function waitForTBankAPI(callback, maxAttempts) {
        maxAttempts = maxAttempts || 50; // 50 попыток = 10 секунд
        let attempts = 0;
        
        console.log('T-Bank: Ожидание загрузки API...');
        
        const checkAPI = setInterval(function() {
            attempts++;
            
            // Проверяем наличие customElements.get('tinkoff-create-button')
            if (typeof customElements !== 'undefined' && customElements.get('tinkoff-create-button')) {
                clearInterval(checkAPI);
                console.log('✅ T-Bank API загружен! (попытка ' + attempts + ')');
                callback(true);
            } else if (attempts >= maxAttempts) {
                clearInterval(checkAPI);
                console.error('❌ T-Bank API не загрузился за ' + (maxAttempts * 200) + 'ms');
                callback(false);
            } else if (attempts % 10 === 0) {
                console.log('T-Bank API: ожидание... (' + attempts + '/' + maxAttempts + ')');
            }
        }, 200);
    }
    
    function initTBankButtons() {
        console.log('T-Bank: Проверка готовности API...');
        
        waitForTBankAPI(function(success) {
            if (!success) {
                alert('Сервис рассрочки временно недоступен. Попробуйте позже.');
                return;
            }
            
            console.log('T-Bank: API готов, инициализация кнопок...');
            
            // Находим все кастомные кнопки
            const customButtons = document.querySelectorAll('.tbank-custom-button');
            console.log('T-Bank: Найдено кастомных кнопок:', customButtons.length);
            
            if (customButtons.length === 0) {
                console.warn('T-Bank: Кастомные кнопки не найдены!');
                return;
            }
            
            customButtons.forEach(function(customBtn, index) {
                console.log('T-Bank: Обработка кнопки #' + (index + 1));
                
                // Получаем данные из data-атрибутов
                const shopId = customBtn.getAttribute('data-shop-id');
                const showcaseId = customBtn.getAttribute('data-showcase-id');
                const productName = customBtn.getAttribute('data-product-name');
                const productPrice = customBtn.getAttribute('data-product-price');
                const productSum = customBtn.getAttribute('data-product-sum');
                
                console.log('T-Bank: Данные кнопки #' + (index + 1) + ':', {
                    shopId: shopId,
                    showcaseId: showcaseId,
                    productName: productName,
                    price: productPrice,
                    sum: productSum
                });
                
                // Создаем контейнер для оригинальной кнопки T-Bank
                const wrapper = document.createElement('div');
                wrapper.style.position = 'absolute';
                wrapper.style.left = '-9999px';
                wrapper.style.top = '0';
                wrapper.style.width = '1px';
                wrapper.style.height = '1px';
                wrapper.style.overflow = 'hidden';
                
                // Создаем ОРИГИНАЛЬНУЮ кнопку T-Bank (скрытую)
                const originalBtn = document.createElement('tinkoff-create-button');
                originalBtn.setAttribute('shopId', shopId);
                originalBtn.setAttribute('showcaseId', showcaseId);
                
                // Формируем payment-data
                const paymentData = 
                    'items.0.name=' + encodeURIComponent(productName) +
                    '&items.0.price=' + productPrice +
                    '&items.0.quantity=1' +
                    '&sum=' + productSum;
                
                originalBtn.setAttribute('payment-data', paymentData);
                
                // Настройки UI
                originalBtn.setAttribute('ui-data', 'productType=installment&useReturnLinks=true&view=newTab');
                
                // Добавляем в DOM
                document.body.appendChild(wrapper);
                wrapper.appendChild(originalBtn);
                
                console.log('T-Bank: Оригинальная кнопка создана для #' + (index + 1));
                
                // Даем время на инициализацию кнопки T-Bank API
                setTimeout(function() {
                    // Добавляем обработчик клика на кастомную кнопку
                    customBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        
                        console.log('T-Bank: Клик по кастомной кнопке #' + (index + 1));
                        
                        try {
                            // Кликаем по оригинальной кнопке
                            console.log('T-Bank: Программный клик по оригинальной кнопке...');
                            
                            // Пробуем разные способы клика
                            if (typeof originalBtn.click === 'function') {
                                originalBtn.click();
                                console.log('✅ T-Bank: Клик выполнен (метод click)');
                            } else {
                                // Создаем и отправляем событие клика
                                const clickEvent = new MouseEvent('click', {
                                    view: window,
                                    bubbles: true,
                                    cancelable: true
                                });
                                originalBtn.dispatchEvent(clickEvent);
                                console.log('✅ T-Bank: Клик выполнен (dispatchEvent)');
                            }
                        } catch (error) {
                            console.error('❌ T-Bank: Ошибка при клике:', error);
                            alert('Не удалось открыть форму рассрочки. Попробуйте еще раз.');
                        }
                    });
                    
                    console.log('✅ T-Bank: Кнопка #' + (index + 1) + ' готова к работе!');
                }, 500);
            });
        });
    }
    
    // Запускаем инициализацию
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            console.log('T-Bank: DOM загружен');
            setTimeout(initTBankButtons, 1000);
        });
    } else {
        console.log('T-Bank: DOM уже загружен');
        setTimeout(initTBankButtons, 1000);
    }
    
})();

