// ДИАГНОСТИКА SWIPER СЛАЙДЕРА
document.addEventListener('DOMContentLoaded', function() {
	setTimeout(function() {
		console.log('=== ДИАГНОСТИКА SWIPER ===');
		
		// Проверяем контейнер
		const container = document.querySelector('.avm-slidebox--container');
		console.log('Контейнер найден:', !!container);
		
		// Проверяем swiper
		const swiper = document.querySelector('.rd-cube-swiper');
		console.log('Swiper найден:', !!swiper);
		
		// Проверяем wrapper
		const wrapper = document.querySelector('.swiper-wrapper');
		console.log('Wrapper найден:', !!wrapper);
		
		// Проверяем слайды
		const slides = document.querySelectorAll('.swiper-slide');
		console.log('Количество слайдов:', slides.length);
		
		// Проверяем изображения
		const images = document.querySelectorAll('.swiper-slide img');
		console.log('Количество изображений:', images.length);
		
		// Выводим HTML структуру
		if (wrapper) {
			console.log('HTML структура wrapper:');
			console.log(wrapper.innerHTML);
		}
		
		// Проверяем каждое изображение
		images.forEach((img, index) => {
			console.log(`Изображение ${index + 1}:`, {
				src: img.src,
				alt: img.alt,
				loaded: img.complete
			});
		});
		
		console.log('=== КОНЕЦ ДИАГНОСТИКИ ===');
	}, 2000);
});
