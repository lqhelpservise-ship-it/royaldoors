<!--КОРНЕВЫЕ ГРУППЫ ТОВАРОВ:: НАЧАЛО-->
<div class="catalog">
	<div class="catalog__head head-section">
		<h2>Каталог товаров</h2>
	</div>
	
	<?php
		if (Core::moduleIsActive('shop')){
			$Shop_Controller_Show = new Shop_Controller_Show(
				Core_Entity::factory('Shop', 1)
			);
			
			$Shop_Controller_Show
				->xsl(
					Core_Entity::factory('Xsl')->getByName('avmМагазинГруппыТоваровНаГлавной')
				)
				->groupsMode('tree')
				->groupsProperties(TRUE)
				->limit(0);
			
			$Shop_Controller_Show->show();
		}
	?>
</div>
<!--КОРНЕВЫЕ ГРУППЫ ТОВАРОВ:: ОКОНЧАНИЕ-->