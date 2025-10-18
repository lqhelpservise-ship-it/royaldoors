/**
 * Отладочный скрипт для T-Bank интеграции
 * Запускаем вручную в консоли для диагностики
 */

console.log('=== T-BANK ДИАГНОСТИКА ===');

// 1. Проверяем загрузку API скрипта
console.log('1. Проверка onlineScript.js:');
const scripts = document.querySelectorAll('script[src*="forma.tbank.ru"]');
console.log('   Найдено скриптов T-Bank:', scripts.length);
scripts.forEach(function(s, i) {
    console.log('   Скрипт #' + (i+1) + ':', s.src);
});

// 2. Проверяем TCSDK
console.log('2. Проверка T-Bank API (TCSDK):');
console.log('   typeof TCSDK:', typeof window.TCSDK);
if (typeof window.TCSDK !== 'undefined') {
    console.log('   ✅ API загружен');
    console.log('   TCSDK:', window.TCSDK);
} else {
    console.error('   ❌ API НЕ загружен!');
}

// 3. Проверяем наш скрипт
console.log('3. Проверка tbank-custom-button.js:');
const ourScripts = document.querySelectorAll('script[src*="tbank-custom-button"]');
console.log('   Найдено:', ourScripts.length);

// 4. Проверяем кнопки
console.log('4. Проверка кнопок:');
const buttons = document.querySelectorAll('.tbank-custom-button');
console.log('   Найдено кнопок:', buttons.length);
buttons.forEach(function(btn, i) {
    console.log('   Кнопка #' + (i+1) + ':', {
        shopId: btn.getAttribute('data-shop-id'),
        showcaseId: btn.getAttribute('data-showcase-id'),
        price: btn.getAttribute('data-product-price')
    });
});

// 5. Проверяем сеть
console.log('5. Проверьте вкладку Network (Сеть):');
console.log('   Найдите onlineScript.js и проверьте статус (должен быть 200)');

console.log('=== КОНЕЦ ДИАГНОСТИКИ ===');

