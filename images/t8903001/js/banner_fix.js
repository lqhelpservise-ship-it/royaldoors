document.addEventListener('DOMContentLoaded', function() {
  // Найти все изображения баннера
  var bannerImages = document.querySelectorAll('.offer-slider__img');
  
  // Обработать каждое изображение
  bannerImages.forEach(function(img) {
    // Создать новое изображение с высоким качеством
    var newImg = new Image();
    newImg.className = img.className;
    newImg.alt = img.alt;
    
    // Установить атрибуты для предотвращения размытия
    newImg.style.width = 'auto';
    newImg.style.maxWidth = '100%';
    newImg.style.height = 'auto';
    newImg.style.objectFit = 'none';
    newImg.style.imageRendering = '-webkit-optimize-contrast';
    
    // Загрузить изображение с отключенным сглаживанием
    newImg.onload = function() {
      // Заменить оригинальное изображение на новое
      img.parentNode.replaceChild(newImg, img);
    };
    
    // Установить источник изображения (должен быть последним)
    newImg.src = img.src;
  });
});
