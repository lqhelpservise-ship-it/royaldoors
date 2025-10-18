// CUBE ЭФФЕКТ БЕЗ БАГОВ ЗАЦИКЛИВАНИЯ
document.addEventListener('DOMContentLoaded', function() {
	setTimeout(function() {
		if (window.Swiper && document.querySelector('.rd-cube-swiper')) {
			try {
				const swiper = new Swiper('.rd-cube-swiper', {
					effect: 'cube',
					speed: 1000,
					autoplay: {
						delay: 5000,
						disableOnInteraction: false,
						pauseOnMouseEnter: true,
					},
					loop: false, // ОТКЛЮЧАЕМ LOOP
					slidesPerView: 1,
					spaceBetween: 0,
					
					// CUBE настройки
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
					},
					
					// АВТОМАТИЧЕСКИЙ ВОЗВРАТ К НАЧАЛУ
					on: {
						init: function() {
							console.log('🎯 CUBE Swiper стабильный!');
						},
						reachEnd: function() {
							// Когда дошли до конца - возвращаемся к началу
							setTimeout(() => {
								this.slideTo(0, 1000);
							}, 5000);
						}
					}
				});
				
			} catch (error) {
				console.log('❌ CUBE ошибка:', error);
			}
		}
	}, 1000);
});
