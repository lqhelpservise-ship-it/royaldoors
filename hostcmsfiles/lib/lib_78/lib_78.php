<?php

$Shop_Controller_Show = Core_Page::instance()->object;

$xslName = $Shop_Controller_Show->item
	? Core_Array::get(Core_Page::instance()->libParams, 'shopItemXsl')
	: Core_Array::get(Core_Page::instance()->libParams, 'shopXsl');

$Shop_Controller_Show->addEntity(
	Core::factory('Core_Xml_Entity')
		->name('ТекущаяГруппа')->value($Shop_Controller_Show->group)
)->addEntity(
	Core::factory('Core_Xml_Entity')
		->name('show_comments')->value(Core_Array::get(Core_Page::instance()->libParams, 'showComments', 1))
)->addEntity(
	Core::factory('Core_Xml_Entity')
		->name('show_add_comments')->value(Core_Array::get(Core_Page::instance()->libParams, 'showAddComment', 2))
);

/** все настройки XML данных для магазина перенесены в lib_config **/

if (!$Shop_Controller_Show->item)
{
	/** все настройки XML данных для группы перенесены в lib_config **/
	
	/** теперь фильтров тут нет **/

	// если фильтр находится в одном вызове и шаблоне с товарами
	//$Shop_Controller_Show->itemsPropertiesListFilter('filteritem')->itemsPropertiesList(FALSE);
}
else
{
	/** все настройки XML данных для товара **/
	$Shop_Controller_Show->addEntity(
		Core::factory('Core_Xml_Entity')
			->name('show_comments')->value(Core_Array::get(Core_Page::instance()->libParams, 'showComments', 1))
	)->addEntity(
		Core::factory('Core_Xml_Entity')
			->name('show_add_comments')->value(Core_Array::get(Core_Page::instance()->libParams, 'showAddComment', 2))
	);
}

$Shop_Controller_Show
	->xsl(
		Core_Entity::factory('Xsl')->getByName($xslName)
	)
	->show();