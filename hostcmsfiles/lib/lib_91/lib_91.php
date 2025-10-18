<!--ТОВАРЫ НЕДЕЛИ И ТОП ПРОДАЖ:: НАЧАЛО-->
<div class="stock">
	<div class="stock__bottom">
		<div class="stock-slider">
			<h3>Товары недели</h3>
			
			<div class="stock-slider__box">
				<?php
					$Shop_Controller_Show = new Shop_Controller_Show(
						Core_Entity::factory('Shop', 1)
					);
					
					$Shop_Controller_Show
						->xsl(
							Core_Entity::factory('Xsl')->getByName('МагазинТоварыНеделиНаГлавнойСайт2')
						)
						->groupsMode('none')
						->group(FALSE)
						->cache(FALSE)
						->itemsProperties(TRUE)
						->modifications(TRUE)
						->sets(TRUE)
						->limit(3);
					
					$Shop_Controller_Show
						->shopItems()
						->queryBuilder()
						->leftJoin('shop_item_properties', 'shop_items.shop_id', '=', 'shop_item_properties.shop_id')
						->leftJoin('property_value_ints', 'shop_items.id', '=', 'property_value_ints.entity_id',
							array(
								array('AND' => array('shop_item_properties.property_id', '=', Core_QueryBuilder::expression('`property_value_ints`.`property_id`')))
							)
						)
						->where('shop_item_properties.property_id', '=', 10)
						->where('property_value_ints.value', '=', '1')
						->groupBy('shop_items.id')
						->having(Core_Querybuilder::expression('COUNT(DISTINCT `shop_item_properties`.`property_id`)'), '=', 1);
					
					$Shop_Controller_Show->show();
				?>
			</div>
		</div>
		
		<div class="top-sales avm-wide-style">
			<h3>ТОП продаж</h3>
			
			<?php
				$Shop_Controller_Show = new Shop_Controller_Show(
					Core_Entity::factory('Shop', 1)
				);
				
				$Shop_Controller_Show
					->xsl(
						Core_Entity::factory('Xsl')->getByName('МагазинТопПродажНаГлавнойСайт2')
					)
					->groupsMode('none')
					->group(FALSE)
					->cache(FALSE)
					->favorite(FALSE)
					->viewed(FALSE)
					->itemsProperties(TRUE)
					->modifications(TRUE)
					->sets(TRUE)
					->limit(3);
				
				$Shop_Controller_Show
					->shopItems()
					->queryBuilder()
					->leftJoin('shop_item_properties', 'shop_items.shop_id', '=', 'shop_item_properties.shop_id')
					->leftJoin('property_value_ints', 'shop_items.id', '=', 'property_value_ints.entity_id',
						array(
							array('AND' => array('shop_item_properties.property_id', '=', Core_QueryBuilder::expression('`property_value_ints`.`property_id`')))
						)
					)
					->where('shop_item_properties.property_id', '=', 11)
					->where('property_value_ints.value', '=', '1')
					->groupBy('shop_items.id')
					->having(Core_Querybuilder::expression('COUNT(DISTINCT `shop_item_properties`.`property_id`)'), '=', 1);
				
				$Shop_Controller_Show->show();
			?>
		</div>
	</div>
</div>
<!--ТОВАРЫ НЕДЕЛИ И ТОП ПРОДАЖ:: ОКОНЧАНИЕ-->