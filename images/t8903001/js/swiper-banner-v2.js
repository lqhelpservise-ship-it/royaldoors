/**
 * ========================================
 * SWIPER BANNER V2 - ИНИЦИАЛИЗАЦИЯ
 * ========================================
 */

document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Swiper Banner V2: Инициализация...');
    
    // Ждем полной загрузки
    setTimeout(function() {
        initSwiperBannerV2();
    }, 500);
});

function initSwiperBannerV2() {
    // Проверяем наличие Swiper
    if (typeof Swiper === 'undefined') {
        console.error('❌ Swiper Banner V2: Библиотека Swiper не загружена!');
        return;
    }
    
    // Ищем контейнер
    const swiperContainer = document.querySelector('.swiper-banner-v2');
    if (!swiperContainer) {
        console.log('ℹ️ Swiper Banner V2: Контейнер не найден (возможно, не главная страница)');
        return;
    }
    
    console.log('✅ Swiper Banner V2: Контейнер найден');
    
    // Добавляем класс загрузки
    swiperContainer.classList.add('swiper-loading');
    
    try {
        // Создаем экземпляр Swiper
        const swiper = new Swiper('.swiper-banner-v2', {
            // Основные настройки
            effect: 'slide',
            direction: 'horizontal',
            loop: true,
            speed: 800,
            
            // Автопрокрутка
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            
            // Слайды
            slidesPerView: 1,
            spaceBetween: 0,
            centeredSlides: true,
            
            // Touch
            touchRatio: 1,
            touchAngle: 45,
            grabCursor: true,
            
            // Переходы
            breakpoints: {
                320: {
                    speed: 600,
                },
                768: {
                    speed: 700,
                },
                1024: {
                    speed: 800,
                }
            },
            
            // События
            on: {
                init: function() {
                    console.log('✅ Swiper Banner V2: Успешно инициализирован');
                    swiperContainer.classList.remove('swiper-loading');
                    swiperContainer.classList.add('swiper-loaded');
                    
                    // Оптимизация изображений
                    optimizeImages();
                },
                
                slideChange: function() {
                    console.log('📱 Swiper Banner V2: Слайд изменен на #' + (this.activeIndex + 1));
                },
                
                error: function(error) {
                    console.error('❌ Swiper Banner V2: Ошибка:', error);
                }
            }
        });
        
        // Сохраняем ссылку на swiper для отладки
        window.swiperBannerV2 = swiper;
        
        // Дополнительные обработчики
        addEventHandlers(swiper);
        
    } catch (error) {
        console.error('❌ Swiper Banner V2: Ошибка инициализации:', error);
        
        // Убираем класс загрузки при ошибке
        swiperContainer.classList.remove('swiper-loading');
    }
}

function optimizeImages() {
    const images = document.querySelectorAll('.swiper-banner-v2 img');
    
    images.forEach(function(img, index) {
        // Принудительное улучшение качества
        img.style.imageRendering = 'crisp-edges';
        img.style.msInterpolationMode = 'nearest-neighbor';
        
        // Атрибуты для быстрой загрузки
        if (index === 0) {
            img.loading = 'eager';
            img.decoding = 'sync';
        } else {
            img.loading = 'lazy';
            img.decoding = 'async';
        }
        
        console.log('🖼️ Swiper Banner V2: Оптимизировано изображение #' + (index + 1));
    });
}

function addEventHandlers(swiper) {
    // Пауза при наведении (десктоп)
    if (window.innerWidth >= 1024) {
        const container = swiper.el;
        
        container.addEventListener('mouseenter', function() {
            swiper.autoplay.stop();
            console.log('⏸️ Swiper Banner V2: Автопрокрутка приостановлена');
        });
        
        container.addEventListener('mouseleave', function() {
            swiper.autoplay.start();
            console.log('▶️ Swiper Banner V2: Автопрокрутка возобновлена');
        });
    }
    
    // Обработка изменения размера окна
    window.addEventListener('resize', function() {
        if (swiper && !swiper.destroyed) {
            swiper.update();
            console.log('🔄 Swiper Banner V2: Обновлен после изменения размера');
        }
    });
}

// Функция для управления слайдером извне
window.swiperBannerV2Control = {
    next: function() {
        if (window.swiperBannerV2) {
            window.swiperBannerV2.slideNext();
        }
    },
    
    prev: function() {
        if (window.swiperBannerV2) {
            window.swiperBannerV2.slidePrev();
        }
    },
    
    pause: function() {
        if (window.swiperBannerV2) {
            window.swiperBannerV2.autoplay.stop();
        }
    },
    
    play: function() {
        if (window.swiperBannerV2) {
            window.swiperBannerV2.autoplay.start();
        }
    },
    
    goTo: function(index) {
        if (window.swiperBannerV2) {
            window.swiperBannerV2.slideTo(index);
        }
    }
};

console.log('📦 Swiper Banner V2: Скрипт загружен');
