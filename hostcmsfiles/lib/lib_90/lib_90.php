<!--АКЦИИ:: НАЧАЛО-->
<div class="stock">
	<?php
		$Informationsystem_Controller_Show = new Informationsystem_Controller_Show(
			Core_Entity::factory('Informationsystem', 3)
		);
		
		$Informationsystem_Controller_Show
			->xsl(Core_Entity::factory('Xsl')->getByName('АкцииСписокНаГлавнойСайт2'))
			->groupsMode('none')
			->group(FALSE)
			->itemsProperties(TRUE)
			->limit(3);
		
		$Informationsystem_Controller_Show->show();
	?>
</div>
<!--АКЦИИ:: ОКОНЧАНИЕ-->