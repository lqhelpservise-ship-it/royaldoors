// ПРОСТОЙ CUBE SWIPER БЕЗ БАГОВ
document.addEventListener('DOMContentLoaded', function() {
	setTimeout(function() {
		if (window.Swiper && document.querySelector('.rd-cube-swiper')) {
			try {
				const swiper = new Swiper('.rd-cube-swiper', {
					// Простые настройки
					effect: 'cube',
					speed: 1000,
					autoplay: {
						delay: 5000,
						disableOnInteraction: false,
					},
					loop: true,
					slidesPerView: 1,
					spaceBetween: 0,
					
					// Cube эффект
					cubeEffect: {
						shadow: false,
						slideShadows: false,
						shadowOffset: 0,
						shadowScale: 1
					},
					
					// Навигация
					navigation: {
						nextEl: '.swiper-button-next',
						prevEl: '.swiper-button-prev',
					},
					
					// Пагинация
					pagination: {
						el: '.swiper-pagination',
						clickable: true,
					}
				});
				
				console.log('✅ Простой Cube Swiper работает');
				
			} catch (error) {
				console.log('❌ Ошибка:', error);
			}
		}
	}, 1000);
});
