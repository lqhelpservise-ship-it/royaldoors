$(document).ready(function() {
	var _asmp_form = $('form[data-asmpfilter]');
	var _ajaxHtml = $(document).find('[data-ajaxhtml]');

	if(_ajaxHtml.length)
	{
		window.onpopstate = function(e) {
			e.preventDefault();
			e.stopPropagation();

			if(e.state && e.state.html)
			{
				onChangeFilterCSS(e.state);
				loadShopItem(e.state);
			}
			else
			{
				onChangeFilterCSS([]);
				loadAjaxShopItem(window.location.href, 'skip');
			}
		};

		_ajaxHtml.on('click','a.page_link', function(e){
			e.preventDefault();
			e.stopPropagation();

			var path = this.getAttribute('href');

			loadAjaxShopItem(path, 'html', true);
		});

		_ajaxHtml.on('click','[data-pagemore]', function(e){
			e.preventDefault();
			e.stopPropagation();

			var _apage = _ajaxHtml.find('#id_next');

			if(_apage.length)
			{
				var path = _apage.get(0).getAttribute('href');

				loadAjaxShopItem(path, 'append');
			}
			else
			{
				$(this).remove();
			}
		});
	}

	$.fn.ASMPFilter = function(){
		var that = this;
		var elt = $(this).data('tooltipster');
		var elc = $(this).data('filterchange');
		var _parent = $(this).parent('[data-filtersearchel]');

		if($(this).is(':checked') && _parent.length)
		{
			_parent.parent().prepend(_parent);
		}

		getFilter({path: makeFilterUrl(), elc: elc, that: that, elt: elt});
	};

	var tooltipsterConfigDefaults = {
		interactive: true,
		contentAsHTML: true,
		content: '',
		theme: 'tooltipster-light',
		onlyOne: true,
		trigger: 'custom',
		//autoClose: true,
		//timer: 2000,
		position: $(window).width() > 576 ? 'right' : 'top'
	};

	_asmp_form.find('[data-tooltipster]').each(function(){
		var elt = $(this).data('tooltipster');
		var $elt = $(elt ? elt : this);
		$elt.tooltipster(tooltipsterConfigDefaults);
	});

	_asmp_form.on('change', '[data-tooltipster], [data-filterchange]', function(){
		var _this = $(this);
		
		if(_this.data('preset'))
		{
			var propName = _this.data('preset');
			var val = _this.val();
			var aData = val.split('|');
			var $_from = _asmp_form.find('[name='+ propName + '_from]');
			var $_to = _asmp_form.find('[name='+ propName + '_to]');
			var min = parseInt($_from.data('min'));
			var max = parseInt($_to.data('max'));

			var $slider = $_from.parent().prev().find('input').data("ionRangeSlider");

	        if ($slider)
	            $slider.update({from: (aData[0] || min), to: (aData[1] || max)});

	        $_from.val(aData[0]);
			$_to.val(aData[1]);
		}

		_this.ASMPFilter();
		return false;
	});

	$('[data-filterrange]').each(function() {
		var _this = $(this);

		_this.parent().on('mousedown', '.irs-handle.single', function(){
			_this.prop('disabled', false);
		});

		_this.ionRangeSlider({
			skin: 'round',
			grid: true,
			prettify_enabled: false,
			//block: true,
			onStart: function(data) {
				_this.prop('disabled', true);
			},
			onChange: function(data) {
				_this.prop('disabled', false);
			}
		});
	});

	$('[data-filterslider]').each(function() {
        var els = $(this).data('filterslider');
        var $els = $(els);

        if($els.length)
        {
        	var $slider = $('<div/>');
        	$els.append($slider);

        	var $_from = $(this).find('[name$=_from]');
        	var from = parseInt($_from.val());
        	var min = parseInt($_from.data('min'));

        	var $_to = $(this).find('[name$=_to]');
        	var to = parseInt($_to.val());
        	var max = parseInt($_to.data('max'));

        	$slider.ionRangeSlider({
        		hide_min_max: 1,
	            hide_from_to: 1,
	            keyboard: 1,
	            force_edges: 1,
	            grid: 0,
        		type: 'double',
	            step: 1,
	            min: min,
	            max: max,
	            from: from,
	            to: to,
	            from_shadow: 0,
	            to_shadow: 0,
	            skin: 'round',
	            onChange: function(data) {
	            	$_from.val(data.from);
	            	$_to.val(data.to);
	            },
	            onUpdate: function(data) {
	                $_from.val(data.from);
	            	$_to.val(data.to);
	            },
	            onFinish: function(data) {
	                $_from.val(data.from);
	            	$_to.val(data.to).change();
	            }
        	});
        }
    });

    _asmp_form.on('click', '[data-value]',function(e){
		e.preventDefault();
		var _that = $(this), val = _that.data('value');
		_asmp_form.find('[name=' + _that.attr('href') + ']').val(val).change();
		return false;
	});

	_asmp_form.submit(function(){
		$(this).ASMPFilter();
		return false;
	});

	_asmp_form.on('keyup', '[data-filtersearch]', function (e) {
		var val = $(this).val();
		var els = $(this).data('filtersearch');
		var $items = $(els).find('[data-filtersearchel]');

		$.each($items, function () {
			var name = $(this).find('[data-filtersearchtxt]').text();
			name = name.toString();
			reg = new RegExp(val,'i');
			$(this)[reg.test(name) == false ? 'hide' : 'show']();
		});
	});

	function makeFilterUrl() {
		var filterParams = _asmp_form.serialize();
		var action = _asmp_form.attr('action');

		return action + '?filter=1&' + filterParams;
	}

	function getFilter(d)
	{
		if(_ajaxHtml.length)
		{
			loadAjaxShopItem(d.path, 'html', false);

			return ;
		}

		var data = {};
		data.filterInit = 1;

		$.ajax({
			url: d.path,
			dataType: 'json',
			data: data,
			success: function(data, status, jqXHR) {

				var path = (data.filterPath || '') + (data.filterGet || '');
				path = path !='' ? path : _asmp_form.attr('action');

				if(typeof d.elc != "undefined")
				{
					location = path;
					return false;
				}

				makeFilterCSS(data);

				makeFound(data, path, d);
			}
		});
	}

	function makeFound(data, path, d)
	{
		var text_link = text = 'Товаров не найдено';

        if(data.found)
        {
        	var last_digit = data.found % 10;
			var last_two_digits = data.found % 100;

			if (last_digit == 1 && last_two_digits != 11)
			{
				text_link = 'Найден ' + data.found + ' товар. <a href="' + path + '">Показать</a>';
				text = 'Показать ' + data.found + ' товар';
			}
			else
			{
				text_link = (last_digit == 2 && last_two_digits != 12) || (last_digit == 3 && last_two_digits != 13) || (last_digit == 4 && last_two_digits != 14)
					? 'Найдено ' + data.found + ' товара. <a href="' + path + '">Показать</a>'
					: 'Найдено ' + data.found + ' товаров. <a href="' + path + '">Показать</a>';
				text = (last_digit == 2 && last_two_digits != 12) || (last_digit == 3 && last_two_digits != 13) || (last_digit == 4 && last_two_digits != 14)
					? 'Показать ' + data.found + ' товара'
					: 'Показать ' + data.found + ' товаров';
			}
        }

        if(d != null)
        	$(d.elt ? d.elt : d.that).tooltipster('content', text_link).tooltipster('show');
	}

	function makeFilterCSS(data)
	{
		$('[data-tooltipster]').each(function(){
			var elt2 = $(this).data('tooltipster');
			if(elt2)
			{
				$(elt2).not((data.onlyProducer ? '[id*=producer],' : '') + '.filter_enable,[name*=_to],[name*=_from]').addClass('filter_disabled');
			}
			else if(!data.onlyProducer || $(this).not('[id*=producer]'))
			{
				$(this).find('option').addClass('filter_disabled').css({color:'#e3e3e3'});
			}
		});

        if(data.filter_available)
        {
            $.each(data.filter_available, function(index, value) {
                switch (index)
                {
                    case 'producer_id':
                        $.each(value, function(i, val) {
                            $('label[for=producer_' + val + ']').removeClass('filter_disabled');
                        });
                    break;
                    default:
                        if (index.indexOf('property_') == 0 && value.length) {
                            $.each(value, function (i, val) {
                                $('label[for=' + index + '_' + parseInt(val) + ']').removeClass('filter_disabled');
                                $('label[for=' + index + ']').removeClass('filter_disabled');

                                $('select[name=' + index + '],select[name=' + index + '\\[\\]]').find('option[value=' + parseInt(val) + ']').removeClass('filter_disabled').css({color:''});
                            });
                        }
                }
            });
        }
	}

	function onChangeFilterCSS(data)
	{
		_asmp_form.find('[data-tooltipster]').each(function(){
			var elt2 = $(this).data('tooltipster');
			if(elt2)
			{
				$(elt2).not('.filter_enable').removeClass('filter_disabled');
			}
			else
			{
				$(this).find('option').removeClass('filter_disabled').css({color:''});
			}

			var _this = $(this), type = _this.attr('type');

			if(this.tagName == 'INPUT')
			{
				switch (type)
                {
                	case 'checkbox':
                	case 'radio':
                		_this.prop('checked',false);
                		break;
                }
			}
			else if(this.tagName == 'SELECT')
			{
				_this.prop('selectedIndex',0).find('option');
			}
		});

		if(data.onchange)
        {
        	$.each(data.onchange, function(index, value) {
        		switch (index)
                {
                	case 'producer_id':
                        $.each(value, function(i, val) {
                            $('#producer_' + val).prop('checked',true);
                        });
                    	break;
                    default:
                        if (index.indexOf('property_') == 0) {
                        
                        	if(value.length)
                        	{
                        		$.each(value, function (i, val) {
	                            	$('#' + index + '_' + parseInt(val)).prop('checked',true);
	                            	$('#' + index).prop('checked',true);

	                            	$('select#' + index).find('option[value=' + parseInt(val) + ']').prop('selected',true);
	                            });
                        	}
                        	else
                        	{
                        		$('#' + index + '_' + parseInt(value)).prop('checked',true);
                            	$('#' + index).prop('checked',true);

                            	$('select#' + index).find('option[value=' + parseInt(value) + ']').prop('selected',true);
                        	}
                        }
                }
        	});
        }
	}

	function loadShopItem(data)
	{
		switch(data.type)
		{
			case 'html':
			case 'skip':
				_ajaxHtml.html(data.html);

				destination = _ajaxHtml.offset().top;
				break;
			case 'append':

				var _pageHr = $('<div/>').addClass('page_hr').text('— страница ' + data.page + ' —');

				// замена старой пагинации на разделитель страницы "— страница N —"
				_ajaxHtml.find('[data-pagination]').replaceWith(_pageHr);
				// удаления старых блоков (например: Показать еще)
				_ajaxHtml.find('[data-freplace=pre]').remove();

				_html = $('<div/>').html(data.html);
				// удаления новых блоков (например: Сортировка)
				_html.find('[data-freplace=after]').remove();
				
				_ajaxHtml.append(_html.html());

				destination = _pageHr.offset().top;
				break;
		}

		_ajaxHtml.removeClass('blur_block');

		destination -= 50;
		
		if(typeof data.animate !="undefined" && data.animate)
			$('html, body').animate({scrollTop: destination}, 500);

		if(data.title)
			$('title').text(data.title);

		if(data.type !='skip' && data.filterIsUsed)
		{
			makeFilterCSS(data);
		}

		if(data.filterIsUsed)
		{
			makeFound(data, null, null);
		}
	}

	function loadAjaxShopItem(path, type, animate)
	{
		if(animate == "undefined") animate = true;
		
		var data = {};
		data.htmlInit = 1;

		$.loadingScreen('show');
		_ajaxHtml.addClass('blur_block');

		$.ajax({
			url: path,
			dataType: 'json',
			data: data,
			success: function(data, status, jqXHR) {

				$.loadingScreen('hide');

				data.type = type;
				data.animate = animate;

				loadShopItem(data);

				var spath = (data.filterPath || '');
				spath += spath !='' ? (data.filterPage || '') : '';
				spath += spath !='' ? (data.tagPath || '') : '';
				spath += (data.filterGet || '');
				spath = spath !='' ? spath : path;

				if(data.type != 'skip')
					window.history.pushState(data, '', spath);
			}
		});
	}
});