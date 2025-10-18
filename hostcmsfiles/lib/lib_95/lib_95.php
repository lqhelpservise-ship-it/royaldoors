<?php
	/*AVM:: СЛАЙДЕР ПОПУЛЯРНЫХ ТОВАРОВ И ГРУПП*/
	//Примечание:
	//+ В слайдере одновременно могут быть товары и группы
	//+ Первыми выводятся группы, затем товары
	//+ Внутри блоков групп и товаров сортировка случайная
	//+ Добавление групп и товаров в слайдер - по доп. свойству типа "Флажок" (по 2 флажка у групп и товаров, позволяющих добавить группы и товары в первый или второй слайдер)
	//+ Общее ограничение на кол-во элементов в слайдере отдельное для товаров и групп
	
	//DEV
	/*if(Core_Auth::logged() && Core_Array::getGet('test', '') == 'p'){
		
	}
	else{
		return;
	}*/
	
	//ПАРАМЕТРЫ
	//Идентификатор магазина
	$shopId = (int)Core_Array::get(Core_Page::instance()->widgetParams, 'shopId', 0);
	//Заголовок блока
	$sHeader = Core_Array::get(Core_Page::instance()->widgetParams, 'sHeader', '');
	//XSL
	$xsl = Core_Array::get(Core_Page::instance()->widgetParams, 'xsl');
	//ID доп. свойства для отбора групп товаров
	$iShopGroupPropertyId = (int)Core_Array::get(Core_Page::instance()->widgetParams, 'iShopGroupPropertyId', 0);
	//Загружать групп товаров, не более
	$iShopGroupMaxCount = (int)Core_Array::get(Core_Page::instance()->widgetParams, 'iShopGroupMaxCount', 5);
	//ID доп. свойства для отбора товаров
	$iShopItemPropertyId = (int)Core_Array::get(Core_Page::instance()->widgetParams, 'iShopItemPropertyId', 0);
	//Загружать товаров, не более
	$iShopItemMaxCount = (int)Core_Array::get(Core_Page::instance()->widgetParams, 'iShopItemMaxCount', 5);
	
	
	//ЗАГРУЗКА ДАННЫХ
	$Shop_Controller_Show = new Shop_Controller_Show(Core_Entity::factory('Shop', $shopId));
	
	//Загрузка товаров
	//Примечание: фильтр по значению доп. свойства товара
	if($iShopItemPropertyId > 0 && $iShopItemMaxCount > 0){
		$Shop_Controller_Show
			->shopItems()
			->queryBuilder()
			->leftJoin('shop_item_properties', 'shop_items.shop_id', '=', 'shop_item_properties.shop_id')
			->leftJoin('property_value_ints', 'shop_items.id', '=', 'property_value_ints.entity_id',
				array(
					array('AND' => array('shop_item_properties.property_id', '=', Core_QueryBuilder::expression('`property_value_ints`.`property_id`')))
				)
			)
			->where('shop_item_properties.property_id', '=', $iShopItemPropertyId)//ID доп. свойства товара
			->where('property_value_ints.value', '=', '1')
			->where('shop_items.active', '=', 1)
			->where('shop_items.deleted', '=', 0)
			->groupBy('shop_items.id')
			->having(Core_Querybuilder::expression('COUNT(DISTINCT `shop_item_properties`.`property_id`)'), '=', 1)
			;
	}
	
	
	//Загрузка групп
	if($iShopGroupPropertyId > 0 && $iShopGroupMaxCount > 0){
		$oShop_Groups = Core_Entity::factory('Shop_Group');
		
		$oShop_Groups
			->queryBuilder()
			->leftJoin('shop_group_properties', 'shop_groups.shop_id', '=', 'shop_group_properties.shop_id')
			->leftJoin('property_value_ints', 'shop_groups.id', '=', 'property_value_ints.entity_id',
				array(
					array('AND' => array('shop_group_properties.property_id', '=', Core_QueryBuilder::expression('`property_value_ints`.`property_id`')))
				)
			)
			->where('shop_group_properties.property_id', '=', $iShopGroupPropertyId)//ID доп. свойства группы
			->where('property_value_ints.value', '=', '1')
			->where('shop_groups.active', '=', 1)
			->where('shop_groups.deleted', '=', 0)
			->groupBy('shop_groups.id')
			->having(Core_Querybuilder::expression('COUNT(DISTINCT `shop_group_properties`.`property_id`)'), '=', 1)
			->limit($iShopGroupMaxCount)
			->orderBy('RAND()')
			;
		
		$aShop_Groups = $oShop_Groups->findAll();
		
		if(count($aShop_Groups) > 0){
			foreach ($aShop_Groups as $oShop_Group){
				$Shop_Controller_Show->addEntity($oShop_Group);
			}
		}
		//
	}
	
	
	//ПОКАЗ СЛАЙДЕРА
	//Передаём ограничение на кол-во групп товаров в XML
	$Shop_Controller_Show->addEntity(
		Core::factory('Core_Xml_Entity')
			->name('iShopGroupMaxCount')->value($iShopGroupMaxCount)
	);
	//Передаём ограничение на кол-во товаров в XML
	$Shop_Controller_Show->addEntity(
		Core::factory('Core_Xml_Entity')
			->name('iShopItemMaxCount')->value($iShopItemMaxCount)
	);
	//Передаём заголовок блока в XML
	$Shop_Controller_Show->addEntity(
		Core::factory('Core_Xml_Entity')
			->name('sHeader')->value(Core_Array::get(Core_Page::instance()->widgetParams, 'sHeader', ''))
	);
	
	//Вывод данных
	$Shop_Controller_Show
		->xsl(
			Core_Entity::factory('Xsl')->getByName($xsl)
		)
		->groupsMode('none')
		->group(FALSE)
		->favorite(TRUE)
		->viewed(FALSE)
		->itemsProperties(FALSE)
		->itemsPropertiesList(FALSE)
		->itemsForbiddenTags(array('description', 'text'))
		->groupsProperties(FALSE)
		->groupsPropertiesList(FALSE)
		->groupsForbiddenTags(array('description'))
		->modifications(FALSE)
		->sets(FALSE)
		->associatedItems(FALSE)
		->comments(FALSE)
		->tabs(FALSE)
		->votes(FALSE)
		->tags(FALSE)
		->cart(FALSE)
		->limit($iShopItemMaxCount)
		->orderBy('RAND()')
		->cache(FALSE)
		;
	
	$Shop_Controller_Show->show();
?>