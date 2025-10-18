/**
 * Интеграция Т-Банк кредиты и рассрочки для royaldoors.shop
 * Обновление кнопок кредита при изменении корзины
 */

// Конфигурация Т-Банк
const TBANK_CONFIG = {
    shopId: 'c7f677cb-e14d-4e04-ac56-9fe4972b81c4', // Ваш реальный SHOP_ID
    showcaseId: '48c0c4bd-dac7-452c-b2b9-3c9ea7f40ec2', // Ваш реальный SHOWCASE_ID
    minAmount: 3000 // Минимальная сумма для показа кредита
};

/**
 * Обновляет данные кнопки кредита в корзине
 */
function updateTBankCartButton() {
    const cartButton = document.getElementById('tbank-cart-button');
    if (!cartButton) return;
    
    // Получаем данные корзины
    const cartData = getCartData();
    
    if (cartData.total < TBANK_CONFIG.minAmount) {
        cartButton.style.display = 'none';
        return;
    }
    
    cartButton.style.display = 'block';
    
    // Обновляем параметры кнопки
    const monthlyPayment = Math.ceil(cartData.total / 12);
    cartButton.setAttribute('subtext', `от ${monthlyPayment.toLocaleString('ru-RU')} ₽ в месяц`);
    cartButton.setAttribute('shopId', TBANK_CONFIG.shopId);
    cartButton.setAttribute('showcaseId', TBANK_CONFIG.showcaseId);
    cartButton.setAttribute('payment-data', generatePaymentData(cartData));
}

/**
 * Получает данные корзины со страницы
 */
function getCartData() {
    const items = [];
    let total = 0;
    
    // Собираем товары из таблицы корзины
    const cartRows = document.querySelectorAll('.shop_cart tr:not(.total):not(:first-child)');
    
    cartRows.forEach((row, index) => {
        const nameElement = row.querySelector('td:nth-child(2) a');
        const quantityElement = row.querySelector('input[name^="quantity_"]');
        const priceElement = row.querySelector('td:nth-child(4)');
        
        if (nameElement && quantityElement && priceElement) {
            const name = nameElement.textContent.trim();
            const quantity = parseInt(quantityElement.value) || 1;
            const priceText = priceElement.textContent.replace(/[^\d]/g, '');
            const price = parseInt(priceText) || 0;
            
            items.push({
                name: name,
                price: price * 100, // В копейках
                quantity: quantity
            });
            
            total += price * quantity;
        }
    });
    
    return {
        items: items,
        total: total
    };
}

/**
 * Генерирует строку payment-data для кнопки Т-Банк
 */
function generatePaymentData(cartData) {
    const params = [];
    
    cartData.items.forEach((item, index) => {
        params.push(`items.${index}.name=${encodeURIComponent(item.name)}`);
        params.push(`items.${index}.price=${item.price}`);
        params.push(`items.${index}.quantity=${item.quantity}`);
    });
    
    params.push(`sum=${cartData.total * 100}`); // В копейках
    params.push('demoFlow=sms');
    params.push('promoCode=default');
    
    return params.join('&');
}

/**
 * Обновляет кнопку кредита на странице товара
 */
function updateTBankProductButton(price, itemName) {
    const productButton = document.querySelector('tinkoff-create-button');
    if (!productButton) return;
    
    if (price < TBANK_CONFIG.minAmount) {
        productButton.style.display = 'none';
        return;
    }
    
    productButton.style.display = 'block';
    
    const monthlyPayment = Math.ceil(price / 12);
    const paymentData = `demoFlow=sms&items.0.name=${encodeURIComponent(itemName)}&items.0.price=${price * 100}&items.0.quantity=1&promoCode=default&sum=${price * 100}`;
    
    productButton.setAttribute('subtext', `от ${monthlyPayment.toLocaleString('ru-RU')} ₽ в месяц`);
    productButton.setAttribute('shopId', TBANK_CONFIG.shopId);
    productButton.setAttribute('showcaseId', TBANK_CONFIG.showcaseId);
    productButton.setAttribute('payment-data', paymentData);
}

/**
 * Изменяет стили кнопки Т-Банка: белый фон + желтая рамка + только логотип Т-Банка
 */
function customizeTBankButton() {
    const buttons = document.querySelectorAll('tinkoff-create-button');
    
    buttons.forEach(button => {
        // Пробуем получить Shadow Root
        const shadowRoot = button.shadowRoot;
        
        if (shadowRoot) {
            // Проверяем, не добавляли ли мы уже стили
            if (!shadowRoot.querySelector('#custom-tbank-styles')) {
                const style = document.createElement('style');
                style.id = 'custom-tbank-styles';
                style.textContent = `
                    /* БЕЛЫЙ ФОН + ТЕМНО-СЕРАЯ РАМКА */
                    button, .button, [role="button"] {
                        background: #FFFFFF !important;
                        background-color: #FFFFFF !important;
                        border: 2px solid #333333 !important;
                        border-radius: 12px !important;
                        box-shadow: none !important;
                    }
                    
                    button:hover, .button:hover, [role="button"]:hover {
                        background: #F5F5F5 !important;
                        background-color: #F5F5F5 !important;
                        border-color: #333333 !important;
                        box-shadow: none !important;
                    }
                    
                    /* СКРЫВАЕМ ЛИШНИЕ ЛОГОТИПЫ БАНКОВ */
                    .partner-banks,
                    .banks-list,
                    .more-banks,
                    .additional-banks,
                    .counter,
                    .bank-logo:not(.tinkoff-logo):not(.tbank-logo),
                    [class*="bank"]:not([class*="tinkoff"]):not([class*="tbank"]),
                    img:not([alt*="Тинькофф"]):not([alt*="Т-Банк"]),
                    svg + svg,
                    .logo:nth-child(n+2) {
                        display: none !important;
                        visibility: hidden !important;
                        opacity: 0 !important;
                        width: 0 !important;
                        height: 0 !important;
                    }
                    
                    /* Показываем только первый логотип (Т-Банк) */
                    .logo:first-child,
                    .bank-logo:first-child,
                    img[alt*="Тинькофф"],
                    img[alt*="Т-Банк"] {
                        display: inline-block !important;
                        visibility: visible !important;
                        opacity: 1 !important;
                    }
                `;
                shadowRoot.appendChild(style);
            }
        } else {
            // Если нет Shadow DOM, применяем стили снаружи
            button.style.background = '#FFFFFF';
            button.style.border = '2px solid #333333';
            button.style.borderRadius = '12px';
        }
    });
}

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    // Обновляем кнопку в корзине
    updateTBankCartButton();
    
    // Изменяем дизайн кнопки: белый фон + черная рамка + только Т-Банк
    setTimeout(customizeTBankButton, 100);
    setTimeout(customizeTBankButton, 500);
    setTimeout(customizeTBankButton, 1000);
    setTimeout(customizeTBankButton, 2000);
    
    // Отслеживаем изменения количества в корзине
    const quantityInputs = document.querySelectorAll('input[name^="quantity_"]');
    quantityInputs.forEach(input => {
        input.addEventListener('change', function() {
            setTimeout(updateTBankCartButton, 100);
        });
    });
    
    // Отслеживаем кнопки увеличения/уменьшения количества
    const increaseButtons = document.querySelectorAll('.increase_quantity');
    const decreaseButtons = document.querySelectorAll('.decrease_quantity');
    
    increaseButtons.forEach(button => {
        button.addEventListener('click', function() {
            setTimeout(updateTBankCartButton, 100);
        });
    });
    
    decreaseButtons.forEach(button => {
        button.addEventListener('click', function() {
            setTimeout(updateTBankCartButton, 100);
        });
    });
    
    // Наблюдаем за появлением новых кнопок
    const observer = new MutationObserver(function() {
        customizeTBankButton();
    });
    
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
});

// Экспортируем функции для использования в других файлах
window.TBankIntegration = {
    updateCartButton: updateTBankCartButton,
    updateProductButton: updateTBankProductButton,
    config: TBANK_CONFIG
};