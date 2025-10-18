// CUBE ЭФФЕКТ - ИСПРАВЛЕННАЯ ВЕРСИЯ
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
					loop: true,
					slidesPerView: 1,
					spaceBetween: 0,
					
					// ПРАВИЛЬНЫЕ настройки CUBE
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
					
					// ФИКС для стабильной работы
					on: {
						init: function() {
							console.log('🎯 CUBE Swiper готов!');
						},
						slideChange: function() {
							// Фикс для зацикливания
							if (this.realIndex === undefined) {
								this.slideTo(0, 0);
							}
						}
					}
				});
				
			} catch (error) {
				console.log('❌ CUBE ошибка:', error);
			}
		}
	}, 1000);
});
