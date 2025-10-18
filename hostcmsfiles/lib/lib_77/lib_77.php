<?php
	$Shop_Controller_Show = Core_Page::instance()->object;

	$xslName = $Shop_Controller_Show->item
		? Core_Array::get(Core_Page::instance()->libParams, 'shopItemXsl')
		: Core_Array::get(Core_Page::instance()->libParams, 'shopXsl');

	$Shop_Controller_Show->addEntity(
		Core::factory('Core_Xml_Entity')
			->name('ТекущаяГруппа')->value($Shop_Controller_Show->group)
		);

	/** все настройки XML данных для магазина перенесены в lib_config **/

	if (!$Shop_Controller_Show->item){
		/** все настройки XML данных для группы перенесены в lib_config **/
		
		/** теперь фильтров тут нет **/
	}
	else{
		/** все настройки XML данных для товара **/
		$Shop_Controller_Show->addEntity(
			Core::factory('Core_Xml_Entity')
				->name('show_comments')->value(Core_Array::get(Core_Page::instance()->libParams, 'showComments', 1))
		)->addEntity(
			Core::factory('Core_Xml_Entity')
				->name('show_add_comments')->value(Core_Array::get(Core_Page::instance()->libParams, 'showAddComment', 2))
		);
	}


	if (isset($_POST['AjaxProperties'])) {
		$Shop_Controller_Show
			->viewed(FALSE)
			->groupsMode('none')
			->favorite(FALSE);
		
		$Shop_Controller_Show->addEntity(
			Core::factory('Core_Xml_Entity')
				->name('AjaxProperties')->value(1)
			);
	}
	
	
	//Фильтруем товары со скидками
	//НЕ РАБОТАЕТ, НАСТРАИВАТЬ
	//if (array_key_exists('sales', $Shop_Controller_Show->patternParams) and $Shop_Controller_Show->patternParams['sales'] == "sales") {
	if (Core_Auth::logged() && Core_Array::getGet('test', '') == 'p'){
		/*if (Core_Array::get($Shop_Controller_Show->patternParams, 'sales') == 'sales') {
			$Shop_Controller_Show
				->shopItems()
				->queryBuilder()
				->join('shop_item_discounts', 'shop_item_discounts.shop_item_id', '=', 'shop_items.id')
				->join('shop_discounts', 'shop_discounts.id', '=', 'shop_item_discounts.shop_discount_id')
				->where('shop_discounts.active', '=', 1)
				->where('shop_discounts.start_datetime', '<', Core_Date::timestamp2sql(time()))
				->where('shop_discounts.end_datetime', '>', Core_Date::timestamp2sql(time()))
				->where('shop_discounts.deleted', '=', 0)
				->where('shop_items.modification_id', '=', 0)
				->groupBy('shop_items.id');
			
			$Shop_Controller_Show->addEntity(
				Core::factory('Core_Xml_Entity')
					->name('sales')->value('sales')
			);
		}*/
	}
	//end
	
	
	if($Shop_Controller_Show->group && !$Shop_Controller_Show->item){
		//СПИСОК ТОВАРОВ
		$Shop_Controller_Show
			->associatedItems(FALSE)
			->groupsProperties(TRUE)
			;
	}
	
	//AVM:: В корне каталога показывать список групп на мобильных по 2 в ряд
	$bShowCompactSubgroupList = (int)Core_Array::get(Core_Page::instance()->libParams, 'bShowCompactSubgroupList', 0);
	if($Shop_Controller_Show->group == 0 && $bShowCompactSubgroupList == 1){
		//КОРЕНЬ КАТАЛОГА
		$Shop_Controller_Show
			->addEntity(
				Core::factory('Core_Xml_Entity')
					->name('bShowCompactSubgroupList')->value(1)
			);
	}
	//
	
	
	//AVM:: В карточке товара показывать доп. свойства групп товаров
	if($Shop_Controller_Show->item){
		//СТРАНИЦА ТОВАРА
		$Shop_Controller_Show
			->groupsProperties(TRUE);
		
		//Получим корневую группу товара
		$oShop_Item = Core_Entity::factory('Shop_Item', $Shop_Controller_Show->item);
		$oShop_Group = $oShop_Item->Shop_Group;
		while ($oShop_Group->parent_id != 0 && $oShop_Group = $oShop_Group->getParent());
		
		$Shop_Controller_Show
			->addEntity(
				Core::factory('Core_Xml_Entity')
					->name('shop_group_root')->value($oShop_Group->id)
			);
	}
	
	
	//DEV:: Флаг если авторизован как Админ
	if (Core_Auth::logged() && Core_Array::getGet('test', '') == 'p'){
		$Shop_Controller_Show
			->addEntity(
				Core::factory('Core_Xml_Entity')
					->name('__is_admin')->value(1)
			);
		
		/*print_r($Shop_Controller_Show->patternParams);
		exit;*/
	}
	
	$Shop_Controller_Show
		->xsl(
			Core_Entity::factory('Xsl')->getByName($xslName)
		)
		->show();
?>