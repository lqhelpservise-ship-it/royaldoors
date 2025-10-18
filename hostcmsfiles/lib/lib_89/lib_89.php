<?php
	/*ВИДЖЕТ:: НОВИНКИ*/
	$Shop_Controller_Show = new Shop_Controller_Show(
		Core_Entity::factory('Shop', Core_Array::get(Core_Page::instance()->widgetParams, 'shopId', 0))
	);
	
	$Shop_Controller_Show
		->xsl(
			Core_Entity::factory('Xsl')->getByName(Core_Array::get(Core_Page::instance()->widgetParams, 'xsl', ''))
		)
		->groupsMode('none')
		->group(FALSE)
		->cache(FALSE)
		->favorite(FALSE)
		->viewed(FALSE)
		->itemsProperties(TRUE)
		->modifications(TRUE)
		->sets(TRUE)
		->limit(Core_Array::get(Core_Page::instance()->widgetParams, 'iLimit', 8));
	
	//Передаём заголовок блока в XML
	$Shop_Controller_Show->addEntity(
		Core::factory('Core_Xml_Entity')
			->name('sHeader')->value(Core_Array::get(Core_Page::instance()->widgetParams, 'sHeader', ''))
	);
	
	//Фильтр по значению доп. свойства товара
	$Shop_Controller_Show
		->shopItems()
		->queryBuilder()
		->leftJoin('shop_item_properties', 'shop_items.shop_id', '=', 'shop_item_properties.shop_id')
		->leftJoin('property_value_ints', 'shop_items.id', '=', 'property_value_ints.entity_id',
			array(
				array('AND' => array('shop_item_properties.property_id', '=', Core_QueryBuilder::expression('`property_value_ints`.`property_id`')))
			)
		)
		->where('shop_item_properties.property_id', '=', (int)Core_Array::get(Core_Page::instance()->widgetParams, 'iPropertyId', 0))//ID доп. свойства товара
		->where('property_value_ints.value', '=', '1')
		->groupBy('shop_items.id')
		->having(Core_Querybuilder::expression('COUNT(DISTINCT `shop_item_properties`.`property_id`)'), '=', 1);
	
	$Shop_Controller_Show->show();
?>