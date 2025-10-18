<?php
	/*AVM:: ФОРМЫ ОБРАТНОЙ СВЯЗИ*/
	//Справка Google ReCaptcha: https://www.hostcms.ru/documentation/modules/core/captcha/
	
	//НАСТРОЙКИ
	//Публичный ключ reCAPTCHA
	$sPublicKey = Core_Array::get(Core_Page::instance()->libParams, 'sPublicKey', '');
	//Секретный ключ reCAPTCHA
	$sSecretKey = Core_Array::get(Core_Page::instance()->libParams, 'sSecretKey', '');
	
	if(!Core::moduleIsActive('form')){
		//Модуль форм недоступен
		?>
		<h1>Формы</h1>
		<p>Функционал недоступен, приобретите более старшую редакцию.</p>
		<p>Модуль &laquo;<a href="http://www.hostcms.ru/hostcms/modules/forms/">Формы</a>&raquo; доступен в редакциях &laquo;<a href="http://www.hostcms.ru/hostcms/editions/corporation/">Корпорация</a>&raquo;, &laquo;<a href="http://www.hostcms.ru/hostcms/editions/business/">Бизнес</a>&raquo; и &laquo;<a href="http://www.hostcms.ru/hostcms/editions/small-business/">Малый бизнес</a>&raquo;.</p>
		<?php
		return;
	}
	
	$oForm = Core_Entity::factory('Form', Core_Array::get(Core_Page::instance()->libParams, 'formId'));
	$Form_Controller_Show = new Form_Controller_Show($oForm);
	
	//ОТПРАВКА ФОРМЫ
	if (!is_null(Core_Array::getPost($oForm->button_name))){
		if (Core_Array::getPost('g-recaptcha-response')){
			$sResponse = Core_Array::getPost('g-recaptcha-response');
			
			$sUrl = 'https://www.google.com/recaptcha/api/siteverify';
			
			$Core_Http = Core_Http::instance('curl')
				->clear()
				->method('POST')
				->url($sUrl)
				->additionalHeader('Accept-Encoding', 'gzip, deflate')
				->data('secret', $sSecretKey)
				->data('response', $sResponse)
				->execute();
			
			$aAnswer = json_decode($Core_Http->getDecompressedBody(), TRUE);
			
			if ($aAnswer['success']){
				//reCAPTCHA ПРОЙДЕНА
				//Отправка формы
				$Form_Controller_Show
					->values($_POST + $_FILES)
					// 0 - html, 1- plain text
					->mailType(Core_Array::get(Core_Page::instance()->libParams, 'mailType'))
					->mailXsl(
						Core_Entity::factory('Xsl')->getByName(Core_Array::get(Core_Page::instance()->libParams, 'notificationMailXsl'))
					)
					->mailFromFieldName(Core_Array::get(Core_Page::instance()->libParams, 'emailFieldName'))
					->process();
			}
			else{
				//ОШИБКА reCAPTCHA
				Core_Log::instance()->clear()
					->status(Core_Log::$ERROR)
					->write('Google Recaptcha: '. $aAnswer['error-codes'][0]);
			}
			//
		}
		else{
			$Form_Controller_Show->addEntity(
				Core::factory('Core_Xml_Entity')
					->name('errorId')
					->value(0)
			);
		}
		//
	}
	
		
	$Form_Controller_Show
		->addEntity(
			Core::factory('Core_Xml_Entity')
				->name('site_key')->value($sPublicKey)
		)
		->xsl(
			Core_Entity::factory('Xsl')->getByName(Core_Array::get(Core_Page::instance()->libParams, 'formXsl'))
		)
		->show();
?>