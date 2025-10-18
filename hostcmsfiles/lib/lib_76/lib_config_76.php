<?php
	//Page doesn't accept subpages, 404 error
	$oCore_Page = Core_Page::instance();
	if ($oCore_Page->structure->getPath() != Core::$url['path']){
		$oCore_Page->error404();
	}
	
	//Проверка на СПАМ (скрытое поле-ловушка)
	if(Core_Array::getPost('scode', '') != ''){
		Core_Log::instance()->clear()
			->status(Core_Log::$ERROR)
			->write('Формы:: Ошибка отправки формы (поле-ловушка)');
		
		echo 'ERROR:: Ошибка отправки формы!';
		exit;
	}
?>