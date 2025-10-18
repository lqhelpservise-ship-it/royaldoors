$(function () {
	var body = $('body');

	//AVM:: Обработка клика на кнопке управления фильтром на мобильных
	body.on('click', '.avm-filter--container .avm-filter-mobile-btn', function (event) {
		event.preventDefault();

		var controller = $(this);
		var widget = controller.closest('.avm-filter--container');
		var container = widget.find('.sidebar__filter_extendedfilters');

		if(container.length == 0){
			return;
		}

		if(controller.hasClass('active')){
			//ФИЛЬТР ОТКРЫТ
			//Закрыть фильтр
			//container.removeClass('active');
			controller.removeClass('active');
		}
		else{
			//ФИЛЬТР СКРЫТ
			//Открыть фильтр
			//container.addClass('active');
			controller.addClass('active');
		}

		container.slideToggle(350);
	});





	//Обработка клика на кнопке отправки формы обратного звонка
	body.on('click', '#callbackform #callbackform_button', function(event){
		var body = $('body');

		//Блокировка стандартной отправки формы
		event.preventDefault();

		//Показать индикатор загрузки
		$.loadingScreen('show');

		//Объекты формы
		var controller = $(this);
		var form = controller.closest('#callbackform');
		var wrapper = form.closest('.avm-form-wrapper');
		var result = wrapper.find('.callbackform_result');

		//Данные формы
		var formData = form.serialize();

		//AJAX запрос
		$.ajax({
			url : '/s/ajax_callback_form/',
			type : 'POST' ,
			data : formData,
			dataType: 'json',
			success : function(response){
				//console.log(response);

				//Обработка JSON ответа сервера
				switch(response['__code']){
					//УСПЕШНО ПОЛУЧЕН ОТВЕТ ОТ СЕРВЕРА
					//Примечание: это не значит что форма отправлена
					case 'OK':{
						//Показ результата отправки формы
						result.html(response['__answer']);

						//Определим была ли успешной отправка формы
						if(result.find('.avm-form-send-ok--token').length > 0){
							//ФОРМА ОТПРАВЛЕНА УСПЕШНО
							//Удалить все поля и кнопку отправки
							form.find('.form_table').remove();
						}

						break;
					}
					//ОШИБКИ
					default:{
						//Показ результата отправки формы
						console.log('ERROR:: Send form callback failed!');

						break;
					}
				}
				//ВНЕ ЗАВИСИМОСТИ ОТ РЕЗУЛЬТАТА
				//...
			}
		});
		//
	});
	//
});


	/*AVM:: ОБЩИЕ ДЕЙСТВИЯ ДЛЯ СТРАНИЦЫ:: НАЧАЛО*/
	//Вызвать эти функции после загрузки страницы
	window.onload = function(){
		//Липкая шапка
		fixedHeader();

		//Перемещение заголовка H1 выше кнопки фильтра в каталоге
		avmHeaderH1ReplaceForCatalog();
	};

	//Вызывать эти функции при изменении размера и прокрутке страницы
	window.onscroll = avmOnScrollFunctions;
	window.window.onresize = avmOnResizeFunctions;

	//Функции, вызываемые при изменении ширины страницы
	function avmOnResizeFunctions() {
		//Липкая шапка
		fixedHeader();

		//Перемещение заголовка H1 выше кнопки фильтра в каталоге
		avmHeaderH1ReplaceForCatalog();
	}

	//Функции, вызываемые при прокрутке страницы
	function avmOnScrollFunctions() {
		//Липкая шапка
		fixedHeader();

		//Управление видимостью кнопки прокрутки страницы наверх
		avmPageToTopScrollBtnVisible();
	}
	/*AVM:: ОБЩИЕ ДЕЙСТВИЯ ДЛЯ СТРАНИЦЫ:: НАЧАЛО*/


	//Перемещение заголовка H1 выше кнопки фильтра в каталоге
	function avmHeaderH1ReplaceForCatalog(){
		var body = $('body');
		var iWidth = $(window).width();//ширина страницы
		var filter = body.find('.avm-filter--container');//блок фильтра в левой колонке
		var content = body.find('.avm-structure-right-content');//блок контента (центральная колонка)

		//Если на странице нет блока фильтра, то ничего не делать
		if(filter.length == 0){
			return;
		}

		var controller = filter.find('.avm-filter-mobile-btn');

		if(controller.length == 0){
			return
		}

		//Определяем текущее положение фильтра
		var pos = '';//default

		if(content.length > 0 && content.find('h1:first').length > 0){
			pos = 'desktop';
		}

		if(filter.find('h1:first').length > 0){
			pos = 'mobile';
		}

		//В зависимости от текущего положения заголовка и ширины экрана...
		if(iWidth > 1290){
			//ВЕРСИЯ ДЛЯ ПК
			//Если заголовок уже в положении для ПК, то ничего не делать
			if(pos == 'desktop'){
				return;
			}
			//Переместить заголовок в положение для ПК
			content.prepend(filter.find('.avm-replace-in-left-column-mobile').detach());
			console.log('AVM:: Заголовок H1 и текст описания группы перемещены в положение для ПК');

			//Развернуть фильтр
			//Примечание: может быть свёрнут и тогда его не будет видно
			filter.find('.sidebar__filter_extendedfilters').show();

			return;
		}

		//ВЕРСИЯ ДЛЯ МОБИЛЬНЫХ
		//Если заголовок уже в положении для мобильных, то ничего не делать
		if(pos == 'mobile'){
			return;
		}
		//Переместить заголовок в положение для мобильных
		filter.prepend(content.find('.avm-replace-in-left-column-mobile').detach());
		console.log('AVM:: Заголовок H1 и текст описания группы перемещены в положение для мобильных');

		//Если на странице нет товаров, то удалить блок фильтра и кнопку
		//Примечание: если в разделе каталога только группы, а товаров нет


		//Если кнопка фильтра не показана, то показать
		//Примечание 1: иначе видно как прыгает заголовок при первой загрузке на мобильных
		//Примечание 2: выполняется только один раз при загрузке страницы на мобильных
		if(controller.hasClass('avm-prevent-hide-on-load')){
			controller.removeClass('avm-prevent-hide-on-load');
		}
	}


	/*AVM:: ЛИПКАЯ ШАПКА:: НАЧАЛО*/
	function fixedHeader(){
		//Ширина экрана и прокрутка страницы
		var iWidth = $(window).width();
		var iScrollTop = $(window).scrollTop();

		//В зависимости от ширины экрана...
		if(iWidth > 1290){
			if(iScrollTop > 128){
				avmHeaderFixedSet();
			}
			else{
				avmHeaderFixedUnset();
			}
			return;
		}

		if(iWidth == 1290){
			if(iScrollTop > 161){
				avmHeaderFixedSet();
			}
			else{
				avmHeaderFixedUnset();
			}
			return;
		}

		if(iWidth < 1290 && iWidth > 992){
			if(iScrollTop > 161){
				avmHeaderFixedSet();
			}
			else{
				avmHeaderFixedUnset();
			}
			return;
		}

		if(iWidth == 992){
			if(iScrollTop > 189){
				avmHeaderFixedSet();
			}
			else{
				avmHeaderFixedUnset();
			}
			return;
		}

		if(iWidth < 992 && iWidth >= 768){
			if(iScrollTop > 189){
				avmHeaderFixedSet();
			}
			else{
				avmHeaderFixedUnset();
			}
			return;
		}

		if(iWidth < 768 && iWidth >= 577){
			if(iScrollTop > 202){
				avmHeaderFixedSet();
			}
			else{
				avmHeaderFixedUnset();
			}
			return;
		}

		if(iWidth == 576){
			if(iScrollTop > 227){
				avmHeaderFixedSet();
			}
			else{
				avmHeaderFixedUnset();
			}
			return;
		}

		if(iWidth < 576){
			if(iScrollTop > 227){
				avmHeaderFixedSet();
			}
			else{
				avmHeaderFixedUnset();
			}
			return;
		}
		//
	}


	//Делает шапку липкой
	function avmHeaderFixedSet() {
		var body = $('body');

		//Объект шапки
		//Примечание: только строка меню
		var header = body.find('header .main-header__nav');

		//Главный контейнер страницы
		//Примечание: между шапкой и футером
		var container = body.find('.avm-page-center-content');

		//Если шапки нет, то ничего не делать
		if(header.length == 0 || container.length == 0){
			return;
		}

		//ЛИПКАЯ ШАПКА
		header.addClass('avm-header-fixed-desktop');
		container.addClass('avm-header-fixed-desktop');
	}


	//Делает шапку обычной
	function avmHeaderFixedUnset() {
		var body = $('body');

		//Объект шапки
		//Примечание: только строка меню
		var header = body.find('header .main-header__nav');

		//Главный контейнер страницы
		//Примечание: между шапкой и футером
		var container = body.find('.avm-page-center-content');

		//Если шапки нет, то ничего не делать
		if(header.length == 0 || container.length == 0){
			return;
		}

		//ОБЫЧНАЯ ШАПКА
		header.removeClass('avm-header-fixed-desktop');
		container.removeClass('avm-header-fixed-desktop');
	}
	/*AVM:: ЛИПКАЯ ШАПКА:: ОКОНЧАНИЕ*/



	/*AVM:: СЛАЙДЕР ТОВАРОВ И ГРУПП НА ГЛАВНОЙ:: НАЧАЛО*/
	$(function () {
		var body = $('body');

		//Объект слайдера групп и товаров
		var avm_index_page_popular_slider = $('.avm-index-page-popular-slider');

		//Инициализация слайдера
		if(avm_index_page_popular_slider.length > 0){
			avm_index_page_popular_slider.owlCarousel({
				stopOnHover: true,
				rewindNav: true,
				//singleItem: true,
				pagination: true,
				//autoPlay: 4000,
				transitionStyle: "fade",

				navigation: true,
				navigationText: ["<i class='icon fa fa-angle-left'></i>", "<i class='icon fa fa-angle-right'></i>"],

				loop: true,
				animateOut: 'fadeOut',
				animateIn: 'fadeIn',
				dots: true,
				//autoWidth: true,

				items: 5,
				itemsMobile: [320, 2],
				itemsTablet : [768, 2],
				itemsDesktop : [1199,5]
			});
		}

		//Объект слайдера преимуществ
		var avm_company_advantages_slider = $('.avm-company-advantages--slider');

		if(avm_company_advantages_slider.length > 0){
			avm_company_advantages_slider.slick({
				dots: false,
				arrows: false,
				infinite: false,
				fade: false,
				autoplay: false,
				variableWidth: false,//AVM:: отвечает за частичный показ следующего слайда
				centerMode: false,
				slidesToShow: 4,
				slidesToScroll: 1,
				pauseOnFocus: false,
				pauseOnHover: false,
				//prevArrow: '<button class="additional-goods__arrow additional-goods__arrow_prev" type="button"><span class="visually-hidden">Назад</span></button>',
				//nextArrow: '<button class="additional-goods__arrow additional-goods__arrow_next" type="button"><span class="visually-hidden">Вперед</span></button>',
				responsive: [
					{
						breakpoint: 1290,
						settings: {
							slidesToShow: 3,
							variableWidth: true,//AVM:: отвечает за частичный показ следующего слайда
						}
					},
					{
						breakpoint: 991,
						settings: {
							slidesToShow: 2,
							variableWidth: true,//AVM:: отвечает за частичный показ следующего слайда
						}
					},
					{
						breakpoint: 768,
						settings: {
							slidesToShow: 1,
							variableWidth: true,//AVM:: отвечает за частичный показ следующего слайда
						}
					}
				]
			});

			/*avm_company_advantages_slider.owlCarousel({
				stopOnHover: true,
				rewindNav: true,
				//singleItem: true,
				pagination: true,
				//autoPlay: 4000,
				transitionStyle: "fade",

				navigation: false,

				loop: true,
				animateOut: 'fadeOut',
				animateIn: 'fadeIn',
				dots: false,
				//autoWidth: true,

				items: 4,
				itemsMobile: [768, 1],
				itemsTablet : [991, 2],
				itemsDesktop : [1199,4]
			});*/
		}
		//
	});
	/*AVM:: СЛАЙДЕР ТОВАРОВ И ГРУПП НА ГЛАВНОЙ:: ОКОНЧАНИЕ*/



	/*AVM:: КНОПКА ПРОКРУТКИ СТРАНИЦЫ НАВЕРХ:: НАЧАЛО*/
	$(function(){
		var body = $('body');

		//Обработка клика на кнопке прокрутки страницы наверх
		body.on('click', '#toTop', function(event){
			$('html, body').animate({ scrollTop: 0}, 1000);
			return true;
		});
		//
	});


	//Управление видимостью кнопки прокрутки страницы наверх
	function avmPageToTopScrollBtnVisible() {
		var body = $('body');
		var controller = body.find('#toTop');

		//Если кнопки прокрутки нет на странице, то ничего не делать
		if(controller.length == 0){
			return;
		}

		var iWidth = $(window).width();//ширина страницы
		var scroll_position = $(window).scrollTop();//текущая позиция прокрутки страницы
		var scroll_btn_opacity = $("#toTop").css('opacity');//текущая прозрачность кнопки прокрутки страницы

		//Настройки
		var opacity_max = 1.00;//определяет степень прозрачности показанной кнопки
		var animation_speed = 500;//мс, время появления/исчезания кнопки


		//В зависимости от ширины страницы кнопка появляется при разной степени прокрутки
		var scroll_min_position = 300;//px, default for Desktop

		if(iWidth <= 1290){
			//ВЕРСИЯ ДЛЯ МОБИЛЬНЫХ
			scroll_min_position = 50;
		}

		//Управление видимостью кнопки прокрутки
		if (scroll_position >= scroll_min_position && scroll_btn_opacity == 0) {
			controller.css('display', 'block');
			controller.stop().animate({'opacity': opacity_max}, animation_speed)
		}

		if (scroll_position < scroll_min_position && scroll_btn_opacity == opacity_max) {
			controller.stop().animate({'opacity':'0'}, animation_speed, function(){
				controller.css('display', 'none');
			})
		}
		//
	}
	/*AVM:: КНОПКА ПРОКРУТКИ СТРАНИЦЫ НАВЕРХ:: ОКОНЧАНИЕ*/