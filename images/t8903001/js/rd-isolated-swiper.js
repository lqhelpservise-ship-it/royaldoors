// ИЗОЛИРОВАННЫЙ SWIPER БЕЗ КОНФЛИКТОВ
(function() {
    'use strict';
    
    // Ждем когда все jQuery скрипты загрузятся
    window.addEventListener('load', function() {
        setTimeout(function() {
            if (typeof Swiper !== 'undefined' && document.querySelector('.rd-cube-swiper')) {
                try {
                    // Отключаем все обработчики событий на контейнере
                    const container = document.querySelector('.avm-slidebox--container');
                    if (container) {
                        container.style.pointerEvents = 'auto';
                    }
                    
                    // Создаем изолированный Swiper
                    const swiper = new Swiper('.rd-cube-swiper', {
                        effect: 'cube',
                        grabCursor: true,
                        loop: false, // Отключаем loop
                        speed: 1000,
                        autoplay: {
                            delay: 4000,
                            disableOnInteraction: false,
                        },
                        cubeEffect: {
                            shadow: true,
                            slideShadows: true,
                            shadowOffset: 20,
                            shadowScale: 0.94,
                        },
                        pagination: {
                            el: '.swiper-pagination',
                            clickable: true,
                        },
                        navigation: {
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                        },
                        // Изоляция от других слайдеров
                        on: {
                            init: function() {
                                console.log('🎯 Изолированный CUBE Swiper запущен');
                                // Отключаем другие слайдеры в этом контейнере
                                if (window.jQuery) {
                                    window.jQuery('.avm-slidebox--container').off();
                                }
                            }
                        }
                    });
                    
                } catch (error) {
                    console.log('❌ Ошибка изолированного Swiper:', error);
                }
            }
        }, 2000); // Увеличил задержку
    });
})();
