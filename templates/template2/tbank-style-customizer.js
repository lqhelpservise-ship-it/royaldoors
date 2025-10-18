/**
 * T-Bank Button Style Customizer (ФИНАЛЬНОЕ РЕШЕНИЕ)
 * Изменяет стили ОРИГИНАЛЬНОЙ кнопки T-Bank
 * Белый фон + черная рамка + только логотип T-Bank
 */

(function() {
    'use strict';
    
    console.log('T-Bank Style Customizer: скрипт загружен');
    
    // CSS стили для Shadow DOM
    const customStyles = `
        /* БЕЛЫЙ ФОН + ЧЕРНАЯ РАМКА */
        button, .button, [role="button"] {
            background: #FFFFFF !important;
            background-color: #FFFFFF !important;
            border: 2px solid #333333 !important;
            border-radius: 12px !important;
            box-shadow: none !important;
            padding: 12px 16px !important;
        }
        
        /* HOVER эффект */
        button:hover, .button:hover, [role="button"]:hover {
            background: #F5F5F5 !important;
            background-color: #F5F5F5 !important;
            border-color: #333333 !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
            transform: translateY(-1px);
        }
        
        /* ACTIVE эффект */
        button:active, .button:active, [role="button"]:active {
            transform: translateY(0);
            box-shadow: 0 2px 6px rgba(0,0,0,0.1) !important;
        }
        
        /* СКРЫВАЕМ ЛИШНИЕ ЛОГОТИПЫ БАНКОВ */
        .partner-banks,
        .banks-list,
        .more-banks,
        .additional-banks,
        .counter,
        .partners-logo,
        [class*="partners"],
        img:not([alt*="Тинькофф"]):not([alt*="Т-Банк"]):not([src*="tinkoff"]):not([src*="tbank"]),
        svg:not(:first-of-type) {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
            width: 0 !important;
            height: 0 !important;
        }
        
        /* Показываем только первый логотип (Т-Банк) */
        .logo:first-child,
        .bank-logo:first-child,
        img[alt*="Тинькофф"]:first-of-type,
        img[alt*="Т-Банк"]:first-of-type,
        img[src*="tinkoff"]:first-of-type,
        img[src*="tbank"]:first-of-type,
        svg:first-of-type {
            display: inline-block !important;
            visibility: visible !important;
            opacity: 1 !important;
            max-width: 32px !important;
            max-height: 32px !important;
        }
        
        /* Стили текста */
        .text, span, div {
            color: #333333 !important;
        }
        
        /* Убираем желтый фон с текста */
        * {
            background: transparent !important;
        }
        
        button, .button, [role="button"] {
            background: #FFFFFF !important;
        }
    `;
    
    // Функция для применения стилей к кнопке
    function styleTBankButton(button) {
        try {
            // Получаем Shadow Root
            const shadowRoot = button.shadowRoot;
            
            if (shadowRoot) {
                // Проверяем, не добавляли ли уже стили
                if (!shadowRoot.querySelector('#custom-tbank-styles')) {
                    const style = document.createElement('style');
                    style.id = 'custom-tbank-styles';
                    style.textContent = customStyles;
                    shadowRoot.appendChild(style);
                    
                    console.log('✅ T-Bank: Стили применены к кнопке');
                    
                    // Также применяем инлайн стили снаружи
                    button.style.display = 'inline-flex';
                    button.style.width = 'auto';
                    button.style.maxWidth = '100%';
                }
            } else {
                // Если нет Shadow DOM (редкий случай), применяем стили снаружи
                button.style.background = '#FFFFFF';
                button.style.border = '2px solid #333333';
                button.style.borderRadius = '12px';
                button.style.display = 'inline-flex';
                button.style.width = 'auto';
                
                console.log('⚠️ T-Bank: Shadow DOM недоступен, стили применены снаружи');
            }
        } catch (error) {
            console.error('❌ T-Bank: Ошибка при применении стилей:', error);
        }
    }
    
    // Функция для обработки всех кнопок
    function processAllButtons() {
        const buttons = document.querySelectorAll('tinkoff-create-button');
        console.log('T-Bank: Найдено кнопок для стилизации:', buttons.length);
        
        buttons.forEach(function(button, index) {
            console.log('T-Bank: Обработка кнопки #' + (index + 1));
            styleTBankButton(button);
        });
    }
    
    // Наблюдатель за появлением новых кнопок
    function startObserver() {
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                mutation.addedNodes.forEach(function(node) {
                    if (node.nodeName === 'TINKOFF-CREATE-BUTTON') {
                        console.log('T-Bank: Обнаружена новая кнопка');
                        styleTBankButton(node);
                    }
                });
            });
        });
        
        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
        
        console.log('T-Bank: Наблюдатель запущен');
    }
    
    // Инициализация
    function init() {
        console.log('T-Bank: Инициализация стилизации...');
        
        // Пробуем обработать кнопки несколько раз с задержками
        // (чтобы поймать кнопку на разных этапах загрузки)
        setTimeout(processAllButtons, 100);
        setTimeout(processAllButtons, 500);
        setTimeout(processAllButtons, 1000);
        setTimeout(processAllButtons, 2000);
        setTimeout(processAllButtons, 3000);
        
        // Запускаем наблюдатель
        startObserver();
    }
    
    // Запуск при загрузке DOM
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            console.log('T-Bank: DOM загружен');
            init();
        });
    } else {
        console.log('T-Bank: DOM уже загружен');
        init();
    }
    
})();

