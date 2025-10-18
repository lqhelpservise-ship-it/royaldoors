/* Инициализация Cube Swiper */
document.addEventListener('DOMContentLoaded', function() {
    // Инициализируем Swiper с 3D Cube эффектом
    const cubeSwiper = new Swiper('.cube-swiper', {
        // Эффект куба
        effect: "cube",
        grabCursor: true,
        // Настройки эффекта куба
        cubeEffect: {
            shadow: true,
            slideShadows: true,
            shadowOffset: 20,
            shadowScale: 0.94,
        },
        
        // Автоматическая прокрутка
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        
        // Включение пагинации
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        
        // Включение кнопок навигации
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
});