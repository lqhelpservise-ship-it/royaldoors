<!--НОВОСТИ:: НАЧАЛО-->
<div class="news">
	<?php
		$Informationsystem_Controller_Show = new Informationsystem_Controller_Show(
			Core_Entity::factory('Informationsystem', 2)
		);
		
		$Informationsystem_Controller_Show
			->xsl(Core_Entity::factory('Xsl')->getByName('НовостиСписокНаГлавнойСайт2'))
			->groupsMode('none')
			->group(FALSE)
			->itemsProperties(TRUE)
			->limit(3);
		
		$Informationsystem_Controller_Show->show();
	?>
</div>
<!--НОВОСТИ:: ОКОНЧАНИЕ-->