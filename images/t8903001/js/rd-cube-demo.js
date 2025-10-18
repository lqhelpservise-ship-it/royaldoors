// CUBE КАК В ДЕМО SWIPER
document.addEventListener('DOMContentLoaded', function() {
	setTimeout(function() {
		if (window.Swiper && document.querySelector('.rd-cube-swiper')) {
			try {
				const swiper = new Swiper('.rd-cube-swiper', {
					effect: 'cube',
					grabCursor: true,
					loop: true,
					speed: 1000,
					autoplay: {
						delay: 4000,
					},
					cubeEffect: {
						shadow: true,
						slideShadows: true,
						shadowOffset: 20,
						shadowScale: 0.94,
					},
					pagination: {
						el: '.swiper-pagination',
					},
					navigation: {
						nextEl: '.swiper-button-next',
						prevEl: '.swiper-button-prev',
					},
				});
				
				console.log('🎯 Demo CUBE Swiper!');
				
			} catch (error) {
				console.log('❌ Ошибка:', error);
			}
		}
	}, 1000);
});
