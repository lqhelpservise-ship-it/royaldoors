<?php
	$oShop = Core_Entity::factory('Shop', Core_Array::get(Core_Page::instance()->libParams, 'shopId'));
	
	$filterInit = Core_Array::getRequest('filterInit', FALSE);
	$htmlInit = Core_Array::getRequest('htmlInit', FALSE);

	/*
	 * Раскомментировать если магазин подключен к корню, снижает нагрузку
	 * Все ajax звпросы вынести до этой строчки кода
	 */
	/*if (Core::$url['path'] == '/' && is_null($filterInit))
		return ;*/

	$Shop_Controller_Show = new ASMP_Shop_Controller_Show($oShop);

	//$Shop_Controller_Show->cache(!Core_Auth::logged());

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
	
	
	/*AVM:: ПОКАЗЫВАТЬ ВСЕ ТОВАРЫ ГРУППЫ НА ОДНОЙ СТРАНИЦЕ:: НАЧАЛО*/
	if($Shop_Controller_Show->group && !$Shop_Controller_Show->item){
		//СТРАНИЦА ГРУППЫ ТОВАРОВ
		//Объект текущей группы
		$oShop_Group = Core_Entity::factory('Shop_Group', $Shop_Controller_Show->group);
		
		//Если это ярлык, получим объект самой группы
		if(!is_null($oShop_Group) && $oShop_Group->shortcut_id > 0){
			$oShop_Group = Core_Entity::factory('Shop_Group', $oShop_Group->shortcut_id);
		}
		
		//Если группа существует
		if(!is_null($oShop_Group)){
			//Получим значение доп. свойства 25 "Показывать все товары группы на одной странице"
			$oProperty = Core_Entity::factory('Property', 25);//ID доп. свойства группы
			$aPropertyValues = $oProperty->getValues($oShop_Group->id);
			$oProperty_Value = isset($aPropertyValues[0]) ? $aPropertyValues[0] : NULL;//т.к. свойство одиночное
			
			if(!is_null($oProperty_Value) && $oProperty_Value->value == 1){//AVM:: Включил для всех групп
				//ПОКАЗАТЬ ВСЕ ТОВАРЫ НА ОДНОЙ СТРАНИЦЕ
				$limit = 9999;
				
				$Shop_Controller_Show
					->limit($limit);
			}
			//
		}
	}
	/*AVM:: ПОКАЗЫВАТЬ ВСЕ ТОВАРЫ ГРУППЫ НА ОДНОЙ СТРАНИЦЕ:: ОКОНЧАНИЕ*/
	
	
	//Переопределяем pattern чтобы не было 404 ошибки при выводе товаров со скидками
	//НЕ РАБОТАЕТ, НАСТРАИВАТЬ
	if (Core_Auth::logged() && Core_Array::getGet('test', '') == 'p'){
		/*$Shop_Controller_Show
			->pattern(Core_Str::rtrimUri($Shop_Controller_Show->getEntity()->Structure->getPath()) . '({path}/)({sales}/)(user-{user}/)(page-{page}/)(tag/{tag}/)(producer-{producer}/)')
			->patternExpressions(array(
				'page' => '\d+',
				'producer' => '\d+',
				'sales' => 'sales'
			))
			->limit($limit)
			->parseUrl();*/
	}
	//end
	

	
	//Делаем замену шаблона если выводим товар
	if ($Shop_Controller_Show->item) {
		Core_Page::instance()->template(Core_Entity::factory('Template', 8));
	}
	
	// Делаем замену шаблоны при подгрузке размеров
	if (isset($_POST['AjaxProperties'])) {
		Core_Page::instance()->template(Core_Entity::factory('Template', 3));
	}
	
	if (!Core_Array::getGet('filter')) {
		$Shop_Controller_Show->orderBy('absolute_price', 'ASC');
	}



	$modifications = TRUE;
	
	/** настройки XML данных для магазина **/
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
	
	
	//СТРАНИЦА ГРУППЫ (ОСНОВНОЕ)
	if(!$Shop_Controller_Show->item){
		$nestingLevel = Core_Array::get(Core_Page::instance()->libParams, 'nestingLevel', 0);
		$modificationsList = Core_Array::get(Core_Page::instance()->libParams, 'modificationsList', FALSE);
		$filterModificationsChild = Core_Array::get(Core_Page::instance()->libParams, 'filterModificationsChild', FALSE);
		$sortShortcut = Core_Array::get(Core_Page::instance()->libParams, 'sortShortcut', FALSE);
	
		/*
		 * Закомментировать если в корне хотите показывать товары из всех подгрупп
		 */
		//!$Shop_Controller_Show->group && $nestingLevel = 0;
	
		/* Для определенной группы сделать филттрацию по модификациям (одежда, обувь) */
		//in_array($Shop_Controller_Show->group, array(1254)) && $filterModificationsChild = TRUE;
	
		$filterModificationsChild && $modificationsList = $modifications = TRUE;
	
		/* Только в наличии */
		//$Shop_Controller_Show->warehouseMode('in-stock');
	
		/* Сортировка, сначала в наличии, стирает следующие сортировки */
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
		
		
		/*AVM:: НЕ ПОКАЗЫВАТЬ ТОВАРЫ ИЗ ПОДГРУПП В ГРУППЕ:: НАЧАЛО*/
		//Примечание: Фактически изменяет переменную $nestingLevel
		if($Shop_Controller_Show->group && !$Shop_Controller_Show->item){
			//СТРАНИЦА ГРУППЫ ТОВАРОВ
			//Объект текущей группы
			$oShop_Group = Core_Entity::factory('Shop_Group', $Shop_Controller_Show->group);
			
			//Если это ярлык, получим объект самой группы
			if(!is_null($oShop_Group) && $oShop_Group->shortcut_id > 0){
				$oShop_Group = Core_Entity::factory('Shop_Group', $oShop_Group->shortcut_id);
			}
			
			//Если группа существует
			if(!is_null($oShop_Group)){
				//Получим значение доп. свойства 26 "Показывать только товары текущей группы"
				$oProperty = Core_Entity::factory('Property', 26);//ID доп. свойства группы
				$aPropertyValues = $oProperty->getValues($oShop_Group->id);
				$oProperty_Value = isset($aPropertyValues[0]) ? $aPropertyValues[0] : NULL;//т.к. свойство одиночное
				
				if(!is_null($oProperty_Value) && $oProperty_Value->value == 1){
					//ПОКАЗЫВАТЬ ТОЛЬКО ТОВАРЫ ТЕКУЩЕЙ ГРУППЫ
					$nestingLevel = 0;
					
					$Shop_Controller_Show
						->nestingLevel($nestingLevel);
				}
				//
			}
		}
		/*AVM:: НЕ ПОКАЗЫВАТЬ ТОВАРЫ ИЗ ПОДГРУПП В ГРУППЕ:: ОКНЧАНИЕ*/
		
		
	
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
		}
	
		/** настройки XML данных для группы **/
		$Shop_Controller_Show
			->itemsForbiddenTags(array('text'))
			->itemsPropertiesList(FALSE)
			->modifications($modifications);
	
		if($htmlInit)
		{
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
	
			Core::showJson($aJSON);
		}
	}
	
	
	//Обработка скачивания файла электронного товара
	$guid = Core_Array::getGet('download_file');
	if ($guid != ''){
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
	
	
	//Сравнение товаров
	if (Core_Array::getRequest('compare')){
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
	
	
	//Избранное
	if (Core_Array::getRequest('favorite')){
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
	
	
	//Vote
	if (!is_null(Core_Array::getGet('vote'))){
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
	
	
	//Viewed items
	if ($Shop_Controller_Show->item && $Shop_Controller_Show->viewed){
		$Shop_Controller_Show->addIntoViewed();
	}
	
	
	Core_Page::instance()->object = $Shop_Controller_Show;
?>