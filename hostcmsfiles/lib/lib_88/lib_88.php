<?php
	//Новый слайдер Swiper (ЗАМЕНЯЕТ старый Slidebox)
	$Informationsystem_Controller_Show = new Informationsystem_Controller_Show(
		Core_Entity::factory('Informationsystem', 4)
	);
	
	$Informationsystem_Controller_Show
		->xsl(Core_Entity::factory('Xsl')->getByName('avmБаннерНаГлавной'))
		->groupsMode('none')
		->group(FALSE)
		->itemsProperties(TRUE)
		->limit(100);
	
	$Informationsystem_Controller_Show
		->show();
?>
