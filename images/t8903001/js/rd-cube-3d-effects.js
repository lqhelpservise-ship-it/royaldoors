// CUBE 3D SWIPER С ЭФФЕКТАМИ
document.addEventListener('DOMContentLoaded', function() {
	setTimeout(function() {
		if (window.Swiper && document.querySelector('.rd-cube-swiper')) {
			try {
				// Создаем прогресс-бар
				const progressBar = document.createElement('div');
				progressBar.className = 'swiper-progress-bar';
				document.querySelector('.rd-cube-swiper').appendChild(progressBar);
				
				const swiper = new Swiper('.rd-cube-swiper', {
					// Основные настройки (CUBE ЭФФЕКТ БЕЗ LOOP)
					effect: 'cube',
					speed: 800,
					autoplay: {
						delay: 6000,
						disableOnInteraction: false,
						pauseOnMouseEnter: true,
					},
					loop: false,
					slidesPerView: 1,
					spaceBetween: 0,
					rewind: true,
					
					// Cube эффект - БЕЗ БЕЛЫХ ПЯТЕН И ТЕНЕЙ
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
						dynamicBullets: true,
					},
					
					// Адаптивные настройки (CUBE НА ДЕСКТОПЕ)
					breakpoints: {
						320: {
							effect: 'slide',
							cubeEffect: {
								shadow: false,
								slideShadows: false,
							}
						},
						768: {
							effect: 'cube',
							cubeEffect: {
								shadow: false,
								slideShadows: false,
								shadowOffset: 0,
								shadowScale: 1
							}
						},
						1024: {
							effect: 'cube',
							cubeEffect: {
								shadow: false,
								slideShadows: false,
								shadowOffset: 0,
								shadowScale: 1
							}
						}
					},
					
					// События
					on: {
						init: function() {
							console.log('🎯 CUBE 3D Swiper с фиксированными размерами!');
						},
						
						slideChange: function() {
							// Анимация прогресс-бара
							progressBar.style.transform = 'scaleX(0)';
							progressBar.style.transition = 'none';
							
							setTimeout(() => {
								progressBar.style.transition = 'transform 5s linear';
								progressBar.style.transform = 'scaleX(1)';
							}, 100);
						},
						
						autoplayTimeLeft: function(s, time, progress) {
							// Обновляем прогресс-бар
							progressBar.style.transform = `scaleX(${1 - progress})`;
						}
					}
				});
				
				// Клавиатурное управление
				document.addEventListener('keydown', function(e) {
					if (e.key === 'ArrowLeft') {
						swiper.slidePrev();
					} else if (e.key === 'ArrowRight') {
						swiper.slideNext();
					} else if (e.key === ' ') {
						e.preventDefault();
						if (swiper.autoplay.running) {
							swiper.autoplay.stop();
						} else {
							swiper.autoplay.start();
						}
					}
				});
				
				console.log('✨ CUBE 3D эффекты активированы!');
				
			} catch (error) {
				console.log('❌ Ошибка CUBE 3D:', error);
				// Fallback к простому слайдеру
				const fallbackSwiper = new Swiper('.rd-cube-swiper', {
					effect: 'slide',
					speed: 500,
					autoplay: {
						delay: 5000,
					},
					loop: true,
					navigation: {
						nextEl: '.swiper-button-next',
						prevEl: '.swiper-button-prev',
					},
					pagination: {
						el: '.swiper-pagination',
						clickable: true,
					}
				});
			}
		} else {
			console.log('⚠️ Swiper или элемент не найден');
		}
	}, 1500); // Увеличил время ожидания для надежности
});
