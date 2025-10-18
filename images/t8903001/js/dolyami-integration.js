/**
 * Интеграция Dolyami (Долями) рассрочка для royaldoors.shop
 */

(function() {
    'use strict';
    
    console.log('Dolyami Integration: Скрипт загружен');
    
    // Конфигурация
    const DOLYAMI_CONFIG = {
        partnerId: '83703d47-9c7b-4bbb-82d0-4518b80cc7de',
        minAmount: 3000
    };
    
    console.log('Dolyami: Конфигурация', DOLYAMI_CONFIG);
    
    // Виджет Dolyami подключен через template.htm
    // Он автоматически найдет элементы с классом .dolyame-button и data-dolyame-* атрибутами
    
})();
