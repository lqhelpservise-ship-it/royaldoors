<!--ПРЕИМУЩЕСТВА:: НАЧАЛО-->
<?php
	$Informationsystem_Controller_Show = new Informationsystem_Controller_Show(
		Core_Entity::factory('Informationsystem', 1)
	);
	
	$xsl = 'ПреимуществаНаГлавнойСайт2';
	
	//DEV
	if(/*Core_Auth::logged() && Core_Array::getGet('test', '') == 'p'*/ 1==1){
		$xsl = 'avmПреимуществаНаГлавнойСлайдер';
	}
	
	$Informationsystem_Controller_Show
		->xsl(Core_Entity::factory('Xsl')->getByName($xsl))
		->groupsMode('none')
		->group(FALSE)
		->itemsProperties(TRUE)
		->limit(4);
	
	$Informationsystem_Controller_Show->show();
?>
<!--ПРЕИМУЩЕСТВА:: ОКОНЧАНИЕ-->