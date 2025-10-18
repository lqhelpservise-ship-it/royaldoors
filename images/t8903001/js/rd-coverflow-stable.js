// COVERFLOW ЭФФЕКТ - СТАБИЛЬНАЯ ЗАМЕНА CUBE
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        if (window.Swiper && document.querySelector('.rd-cube-swiper')) {
            try {
                const swiper = new Swiper('.rd-cube-swiper', {
                    effect: 'coverflow',
                    grabCursor: true,
                    centeredSlides: true,
                    loop: true,
                    slidesPerView: 'auto',
                    speed: 800,
                    autoplay: {
                        delay: 4000,
                        disableOnInteraction: false,
                    },
                    coverflowEffect: {
                        rotate: 50,
                        stretch: 0,
                        depth: 100,
                        modifier: 1,
                        slideShadows: true,
                    },
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true,
                    },
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                });
                
                console.log('✅ COVERFLOW эффект работает стабильно');
                
            } catch (error) {
                console.log('❌ Ошибка:', error);
            }
        }
    }, 1000);
});
