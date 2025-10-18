<?php
	// Интернет-магазин [ASMP filter] [левый XSL + фильтр, общий XSL + фильтр]
	// Макет|Template
	// вызов фильтров

	/*$oCore_Page = Core_Page::instance();
	$oCore_Response = $oCore_Page->response;

	if($oCore_Response->getStatus() == 200)
	{
		$oStructure = $oCore_Page->structure;

		$object = $oCore_Page->object;

		$iObjCheck = is_object($object) && (get_class($object) == 'ASMP_Shop_Controller_Show' || get_parent_class($object) == 'ASMP_Shop_Controller_Show') && !$object->item;

		if ($iObjCheck)
		{
			$Shop_Controller_Show = clone $object;

			$Shop_Controller_Show
				->xsl(
				Core_Entity::factory('Xsl')->getByName('МагазинФильтрСлева [ASMP filter]')
			);

			$Shop_Controller_Show
				->limit(0)
				->page(0)
				->calculateTotal(FALSE)
				->viewed(FALSE)
				->groupsMode('current');

			$Shop_Controller_Show->show();
		}
	}*/
?>
<?php

$oShop = Core_Entity::factory('Shop', Core_Array::get(Core_Page::instance()->libParams, 'shopId'));

// для тестового узла
$oShop->structure_id = Core_Page::instance()->structure->id;

$filterInit = Core_Array::getRequest('filterInit', FALSE);
$htmlInit = Core_Array::getRequest('htmlInit', FALSE);

/*
 * Раскомментировать если магазин подключен к корню, снижает нагрузку 
 * Все ajax звпросы вынести до этой строчки кода
 */
/*if (Core::$url['path'] == '/' && is_null($filterInit))
	return ;*/

$Shop_Controller_Show = new ASMP_Shop_Controller_Show($oShop);

// для тестового узла
$Shop_Controller_Show->pattern(rawurldecode(Core_Str::rtrimUri(Core_Page::instance()->structure->getPath())) . '({path}/)(user-{user}/)(page-{page}/)(tag/{tag}/)(producer-{producer}/)');

// не кэшировать для админов
$Shop_Controller_Show->cache(!Core_Auth::logged());

/* Количество */
$on_page = intval(Core_Array::getGet('on_page'));
if ($on_page > 0 && $on_page < 150)
{
	$limit = $on_page;

	$Shop_Controller_Show->addEntity(
		Core::factory('Core_Xml_Entity')
			->name('on_page')->value($on_page)
	);
}
else
{
	$limit = $oShop->items_on_page;
}

$Shop_Controller_Show
	->limit($limit)
	->parseUrl();

$modifications = FALSE;

$Shop_Controller_Show
	->tags(TRUE)
	->comments(TRUE)
	->associatedItems(TRUE)
	->modifications($modifications)
	->itemsProperties(TRUE)
	->specialprices(TRUE)
;

$Shop_Controller_Show->addEntity(
	Core::factory('Core_Xml_Entity')
		->name('ajaxShopItem')->value(Core_Array::get(Core_Page::instance()->libParams, 'ajaxShopItem', FALSE))
);

if(!$Shop_Controller_Show->item)
{
	$nestingLevel = Core_Array::get(Core_Page::instance()->libParams, 'nestingLevel', 0);
	$modificationsList = Core_Array::get(Core_Page::instance()->libParams, 'modificationsList', FALSE);
	$filterModificationsChild = Core_Array::get(Core_Page::instance()->libParams, 'filterModificationsChild', FALSE);
	$sortShortcut = Core_Array::get(Core_Page::instance()->libParams, 'sortShortcut', FALSE);

	!$Shop_Controller_Show->group && $nestingLevel = 0;
	!$Shop_Controller_Show->group && $Shop_Controller_Show->filterseo && $Shop_Controller_Show->group(FALSE)->groupsMode('none');

	/* Для определенной группы сделать филттрацию по модификациям (одежда, обувь) */
	//in_array($Shop_Controller_Show->group, array(1254,1255)) && $filterModificationsChild = TRUE;

	$filterModificationsChild && $modificationsList = $modifications = TRUE;

	/* Только в наличии */
	//$Shop_Controller_Show->warehouseMode('in-stock');

	/* Сортировка, сначала в наличии */
	//$Shop_Controller_Show->orderBy('in_stock');

	/* Сортировка, не стирает следующие сортировки */
	/*$Shop_Controller_Show
		->orderBy('in_stock_modification')
		->noClearOrderBy(TRUE)
		->orderBy('sorting', 'ASC')
		->orderBy('shop_items.name', 'ASC')
		->noClearOrderBy(FALSE)
	;*/

	/* Свои условия отбора */
	/*$Shop_Controller_Show
		->shopItemsInit()
			->queryBuilder()
				->where('shop_items.price','>',50000);*/

	$Shop_Controller_Show
		->nestingLevel($nestingLevel) // Максимальный уровень вложенности подгрупп: -1 - без ограничения; 0 - только текущая группа (по умолчанию); 1 - только текущая группа и ее подгруппы; 2 - текущая группа, ее подгрупп и подгруппы подгрупп; ... и так далее.
		->filterShortcuts(Core_Array::get(Core_Page::instance()->libParams, 'filterShortcuts', FALSE)) // выбирать ярлыки товаров текущей группы на уровне товаров группы, по умолчанию FALSE. Используется для фильтрации по дополнительным свойствам
		->modificationsList($modificationsList) // показывать модификации товаров текущей группы на уровне товаров группы, по умолчанию FALSE
		//->warehouseMode('in-stock')
		->filterModificationsChild($filterModificationsChild) // Фильтр родительских товаров по их модификациям, модификации не будут отображаться на уровне товаров группы, но товары будут фильтроваться по параметрам модификации (одежда, обувь)
		->sortShortcut($sortShortcut) // Поле сортировки ярлыков TRUE - свое/FALSE - родительский товар, по умолчанию FALSE
	;

	$Shop_Controller_Show->setFilterConditions($_GET);
	
	$aJSON = array();

	if ($filterInit)
	{
		$Shop_Controller_Show->itemsPropertiesListFilter('json');
		$Shop_Controller_Show->procces();

		$Shop_Controller_Show
			->groupsMode('none')
			->addProducers();
			
		$aJSON = $Shop_Controller_Show->showJson();
		Core::showJson($aJSON);
	}
	elseif($htmlInit)
	{
		$Shop_Controller_Show->itemsPropertiesListFilter('ajax');
		$Shop_Controller_Show->procces();

		$Shop_Controller_Show
			->addProducers();

		$aJSON = $Shop_Controller_Show->showJson();
	}
	else
	{
		$Shop_Controller_Show->procces();
		/* если хотим выводить фильтры в основном шаблоне */
		$Shop_Controller_Show->itemsPropertiesListFilter('filteritem');
	}

	/** настройки XML данных для группы **/
	$Shop_Controller_Show
		->itemsForbiddenTags(array('text'))
		->itemsPropertiesList(FALSE)
		->modifications($modifications);

	// если пришел запрос на ajax подгрузку товаров после фильтрации
	if($htmlInit)
	{
	    Core_Page::instance()->object = $Shop_Controller_Show;
	    
		ob_start();

		$Shop_Controller_Show
			->xsl(
				Core_Entity::factory('Xsl')->getByName(Core_Array::get(Core_Page::instance()->libParams, 'shopXsl'))
			)
			->show();

		$content = ob_get_clean();

		$page = $Shop_Controller_Show->page;

		$aJSON['html'] = trim($content);
		$aJSON['page'] = $page + 1;
		$aJSON['title'] = Core_Page::instance()->title;
		/* title для модуля Мультирегионы */
		//$aJSON['title'] = MultiRegion_Page::instance()->getTitle(Core_Page::instance()->title);

		Core::showJson($aJSON);
	}
}

// Обработка скачивания файла электронного товара
$guid = Core_Array::getGet('download_file');
if ($guid != '')
{
	$oShop_Order_Item_Digital = Core_Entity::factory('Shop_Order_Item_Digital')->getByGuid($guid);

	if (!is_null($oShop_Order_Item_Digital) && $oShop_Order_Item_Digital->Shop_Order_Item->Shop_Order->shop_id == $oShop->id)
	{
		$iDay = 7;

		// Проверяем, доступна ли ссылка (Ссылка доступна в течение недели после оплаты)
		if (Core_Date::sql2timestamp($oShop_Order_Item_Digital->Shop_Order_Item->Shop_Order->payment_datetime) > time() - 24 * 60 * 60 * $iDay)
		{
			$oShop_Item_Digital = $oShop_Order_Item_Digital->Shop_Item_Digital;
			if ($oShop_Item_Digital->filename != '')
			{
				Core_File::download($oShop_Item_Digital->getFullFilePath(), $oShop_Item_Digital->filename);
				exit();
			}
		}
		else
		{
			Core_Message::show(Core::_('Shop_Order_Item_Digital.time_is_up', $iDay));
		}
	}

	Core_Page::instance()->response->status(404)->sendHeaders()->showBody();
	exit();
}

// Сравнение товаров
if (Core_Array::getRequest('compare'))
{
	$shop_item_id = intval(Core_Array::getRequest('compare'));

	if (Core_Entity::factory('Shop_Item', $shop_item_id)->shop_id == $oShop->id)
	{
		Core_Session::start();
		if (isset($_SESSION['hostcmsCompare'][$oShop->id][$shop_item_id]))
		{
			unset($_SESSION['hostcmsCompare'][$oShop->id][$shop_item_id]);
		}
		else
		{
			$_SESSION['hostcmsCompare'][$oShop->id][$shop_item_id] = 1;
		}
	}

	Core_Page::instance()->response
		->status(200)
		->header('Pragma', "no-cache")
		->header('Cache-Control', "private, no-cache")
		->header('Vary', "Accept")
		->header('Last-Modified', gmdate('D, d M Y H:i:s', time()) . ' GMT')
		->header('X-Powered-By', 'HostCMS')
		->header('Content-Disposition', 'inline; filename="files.json"');

	Core_Page::instance()->response
		->body(json_encode('OK'))
		->header('Content-type', 'application/json; charset=utf-8');

	Core_Page::instance()->response
		->sendHeaders()
		->showBody();

	exit();
}

// Избранное
if (Core_Array::getRequest('favorite'))
{
	$shop_item_id = intval(Core_Array::getRequest('favorite'));

	if (Core_Entity::factory('Shop_Item', $shop_item_id)->shop_id == $oShop->id)
	{
		Core_Session::start();
		Core_Session::setMaxLifeTime(86400 * 30);
		if (isset($_SESSION['hostcmsFavorite'][$oShop->id]) && in_array($shop_item_id, $_SESSION['hostcmsFavorite'][$oShop->id]))
		{
			unset($_SESSION['hostcmsFavorite'][$oShop->id][
				array_search($shop_item_id, $_SESSION['hostcmsFavorite'][$oShop->id])
			]);
		}
		else
		{
			$_SESSION['hostcmsFavorite'][$oShop->id][] = $shop_item_id;
		}
	}

	Core_Page::instance()->response
		->status(200)
		->header('Pragma', "no-cache")
		->header('Cache-Control', "private, no-cache")
		->header('Vary', "Accept")
		->header('Last-Modified', gmdate('D, d M Y H:i:s', time()) . ' GMT')
		->header('X-Powered-By', 'HostCMS')
		->header('Content-Disposition', 'inline; filename="files.json"');

	Core_Page::instance()->response
		->body(json_encode('OK'))
		->header('Content-type', 'application/json; charset=utf-8');

	Core_Page::instance()->response
		->sendHeaders()
		->showBody();

	exit();
}

if (!is_null(Core_Array::getGet('vote')))
{
	$oSiteuser = Core_Entity::factory('Siteuser')->getCurrent();
	$entity_id = intval(Core_Array::getGet('id'));

	if ($entity_id && !is_null($oSiteuser))
	{
		$entity_type = strval(Core_Array::getGet('entity_type'));
		$vote = intval(Core_Array::getGet('vote'));

		$oObject = Vote_Controller::instance()->getVotedObject($entity_type, $entity_id);

		if (!is_null($oObject))
		{
			$oVote = $oObject->Votes->getBySiteuser_Id($oSiteuser->id);

			$vote_value = $vote ? 1 : -1;

			$deleteVote = 0;
			// Пользователь не голосовал ранее
			if (is_null($oVote))
			{
				$oVote = Core_Entity::factory('Vote');
				$oVote->siteuser_id = $oSiteuser->id;
				$oVote->value = $vote_value;

				$oObject->add($oVote);
			}
			// Пользователь голосовал ранее, но поставил противоположную оценку
			elseif ($oVote->value != $vote_value)
			{
				$oVote->value = $vote_value;
				$oVote->save();
			}
			// Пользователь голосовал ранее и поставил такую же оценку как и ранее, обнуляем его голосование, как будто он вообще не голосовал
			else
			{
				$deleteVote = 1;
				$oVote->delete();
			}

			$aVotingStatistic = Vote_Controller::instance()->getRate($entity_type, $entity_id);

			Core_Page::instance()->response
			->body(
				json_encode(array('value' => $oVote->value, 'item' => $oObject->id, 'entity_type' => $entity_type,
					'likes' => $aVotingStatistic['likes'], 'dislikes' => $aVotingStatistic['dislikes'],
					'rate' => $aVotingStatistic['rate'], 'delete_vote' => $deleteVote)
				)
			);
		}
	}

	Core_Page::instance()->response
			->status(200)
			->header('Pragma', "no-cache")
			->header('Cache-Control', "private, no-cache")
			->header('Vary', "Accept")
			->header('Last-Modified', gmdate('D, d M Y H:i:s', time()) . ' GMT')
			->header('X-Powered-By', 'HostCMS')
			->header('Content-Disposition', 'inline; filename="files.json"');

	if (strpos(Core_Array::get($_SERVER, 'HTTP_ACCEPT', ''), 'application/json') !== FALSE)
	{
		Core_Page::instance()->response->header('Content-type', 'application/json; charset=utf-8');
	}
	else
	{
		Core_Page::instance()->response
			->header('X-Content-Type-Options', 'nosniff')
			->header('Content-type', 'text/plain; charset=utf-8');
	}

	if(Core_Array::getRequest('_'))
	{
		Core_Page::instance()->response
			->sendHeaders()
			->showBody();
		exit();
	}
}

// Viewed items
if ($Shop_Controller_Show->item && $Shop_Controller_Show->viewed)
{
	$Shop_Controller_Show->addIntoViewed();
}

Core_Page::instance()->object = $Shop_Controller_Show;