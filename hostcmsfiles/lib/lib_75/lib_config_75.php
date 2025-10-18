<?php
	/*AVM:: ФОРМЫ ОБРАТНОЙ СВЯЗИ*/
	//Справка Google ReCaptcha: https://www.hostcms.ru/documentation/modules/core/captcha/
	
	//НАСТРОЙКИ
	//Публичный ключ reCAPTCHA
	$sPublicKey = Core_Array::get(Core_Page::instance()->libParams, 'sPublicKey', '');
	//Секретный ключ reCAPTCHA
	$sSecretKey = Core_Array::get(Core_Page::instance()->libParams, 'sSecretKey', '');
	
	
	if(!Core::moduleIsActive('form')){
		echo 'ERROR:: Модуль форм недоступен!';
		exit;
	}
	
	//Только AJAX запросы
	$ajax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest';
	
	if(!$ajax){
		echo 'ERROR:: AJAX request only!';
		exit;
	}
	
	//Проверка на СПАМ (скрытое поле-ловушка)
	if(Core_Array::getPost('scode', '') != ''){
		Core_Log::instance()->clear()
			->status(Core_Log::$ERROR)
			->write('Формы:: Ошибка отправки формы (поле-ловушка)');
		
		echo 'ERROR:: Ошибка отправки формы!';
		exit;
	}
	
	//ОБРАБОТКА ФОРМЫ
	//Примечание: В зависимости от типа операции с формой...
	$action = Core_Array::getPost('action', '');
	
	$oForm = Core_Entity::factory('Form', Core_Array::get(Core_Page::instance()->libParams, 'formId'));
	$Form_Controller_Show = new Form_Controller_Show($oForm);
	
	$Form_Controller_Show
		->xsl(
			Core_Entity::factory('Xsl')->getByName(Core_Array::get(Core_Page::instance()->libParams, 'formXsl'))
		);
	
	//ОТПРАВКА ФОРМЫ
	if($action == 'send'){
		$json = array(
			'__code' => '',
			'__answer' => ''
		);
	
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
		
		ob_start();
		$Form_Controller_Show
			->addEntity(
				Core::factory('Core_Xml_Entity')
					->name('site_key')->value($sPublicKey)
			)
			->show();
		
		$json['__answer'] = ob_get_clean();
		$json['__code'] = 'OK';
		
		
		//ВОЗВРАТ ОТВЕТА JSON
		echo json_encode($json);
		exit;
	}
	
	//ПОКАЗ ФОРМЫ
	//Примечание: возврат ответа в формате HTML
	$Form_Controller_Show
		->addEntity(
			Core::factory('Core_Xml_Entity')
				->name('site_key')->value($sPublicKey)
		)
		->show();
	exit;
?>