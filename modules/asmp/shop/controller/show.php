<?php

defined('HOSTCMS') || exit('HostCMS: access denied.');

class ASMP_Shop_Controller_Show extends Shop_Controller_Show
{
	protected $_Shop_Items_Init = NULL;
	protected $_Shop_Items_Filter = NULL;

	protected $_aItem_IDs_Init = array();
	protected $_aItemMod_IDs_Init = array();
	protected $_aItem_IDs_Filter = array();
	protected $_aItemMod_IDs_Filter = array();
	protected $_aAbsolutePricesInit = array();
	protected $_aAbsolutePricesFilter = array();
	protected $_aProducer_IDs_Init = array();
	protected $_aProducer_IDs_Filter = array();
	protected $_aSeller_IDs_Init = array();
	protected $_aSeller_IDs_Filter = array();
	protected $_aMainProps_Init = array();
	protected $_aMainProps_Filter = array();

	protected $_aItem_Filter_Properties = array();

	protected $_ajax = array();

	protected $_aModIDsFilter = array();

	protected $_aGroupIDsFilter = array();

	protected $_shop_group_id = array();

	protected $_aGroupTree = array();

	protected $_tableNameInit = 'tmp_shop_items_init';
	protected $_tableNameModsInit = 'tmp_shop_item_mods_init';
	protected $_tableNameFilter = 'tmp_shop_items_filter';
	protected $_tableNameModsFilter = 'tmp_shop_item_mods_filter';

	public function __construct(Shop_Model $oShop)
	{
		$this->_allowedProperties = array_merge(
			$this->_allowedProperties,
			array(
				'filterseo',
				'nestingLevel',
				'itemsPropertiesListFilter',
				'filterModificationsChild',
				'sortShortcut',
				'prefixTmpTable',
				'glimit',
				'gtotal',
				'groupsUnderFilter',
			)
		);

		parent::__construct($oShop);

		$this->_setShopItemsInit();

		$this->filterseo = $this->nestingLevel = 0;
		$this->itemsPropertiesListFilter = 'none';
		$this->filterModificationsChild = $this->sortShortcut = $this->groupsUnderFilter = FALSE;
		$this->prefixTmpTable = '';
		$this->glimit = $this->gtotal = 0;
	}

	/* Выбора товаров без фильтрации по свойствам */
	protected function _setShopItemsInit()
	{
		$oShop = $this->getEntity();

		$this->_Shop_Items_Init = $oShop->Shop_Items;

		/* убираем сортировку,т.к. она нам не нужна для выборки */

		$this->_Shop_Items_Init
			->queryBuilder()
			->select('shop_items.id','shop_items.shop_group_id', 'shop_items.modification_id', 'shop_items.shop_producer_id', 'shop_items.shop_seller_id', 'shop_items.weight', 'shop_items.length', 'shop_items.width', 'shop_items.height');
			//->where('shop_items.active', '=', 1)
			//->where('shop_items.modification_id', '=', 0)
			;

		$this->_applyItemConditions($this->_Shop_Items_Init);

		return $this;
	}

	public function shopItemsInit($object = NULL)
	{
		if (is_null($object))
		{
			return $this->_Shop_Items_Init;
		}
		else
		{
			$this->_Shop_Items_Init = $object;
			return $this;
		}
	}

	public function shopItemsFilter($object = NULL)
	{
		if (is_null($object))
		{
			return $this->_Shop_Items_Filter;
		}
		else
		{
			$this->_Shop_Items_Filter = $object;
			return $this;
		}
	}

	protected function _setShopItems()
	{
		$oShop = $this->getEntity();

		$this->_Shop_Items = $oShop->Shop_Items;

		switch ($oShop->items_sorting_direction)
		{
			case 1:
				$items_sorting_direction = 'DESC';
			break;
			case 0:
			default:
				$items_sorting_direction = 'ASC';
		}

		$this->_Shop_Items
			->queryBuilder()
			->clearOrderBy();

		// Определяем поле сортировки товаров
		switch ($oShop->items_sorting_field)
		{
			case 1:
				$this->_Shop_Items
					->queryBuilder()
					->orderBy('shop_items.name', $items_sorting_direction);
				break;
			case 2:
				$this->_Shop_Items
					->queryBuilder()
					->orderBy('sorting', $items_sorting_direction) // оставляем вместо 
					->orderBy('shop_items.name', $items_sorting_direction);
				break;
			case 0:
			default:
				$this->_Shop_Items
					->queryBuilder()
					->orderBy('shop_items.datetime', $items_sorting_direction);
		}

		$this->_Shop_Items
			->queryBuilder()
			->select('shop_items.*')
			//->where('shop_items.active', '=', 1)
			//->where('shop_items.modification_id', '=', 0)
			;

		/* убираем _applyItemConditions т.к. он есть в изначальной выборке */

		return $this;
	}

	protected $_filter = FALSE;

	protected $_orderBy = array();

	public function setFilterConditions($aData)
	{
		$aProps = array();

		foreach ($aData as $key => $value)
		{
			switch ($key)
			{
				case 'price_from':
				case 'weight_from':
				case 'length_from':
				case 'width_from':
				case 'height_from':
					$from = intval($value);

					if($from)
					{
						$this->addFilter(str_replace('_from', '', $key), '>=', $from);
						$this->_filter = TRUE;
					}
					break;
				case 'price_to':
				case 'weight_to':
				case 'length_to':
				case 'width_to':
				case 'height_to':
					$to = intval($value);
					if($to)
					{
						$this->addFilter(str_replace('_to', '', $key), '<=', $to);
						$this->_filter = TRUE;
					}
					break;
				case 'producer_id':
				case 'seller_id':
					$this->addFilter($key, 'IN', $value);
					$this->_filter = TRUE;
					break;
				case 'in_stock': // фильтр только в наличии
				case 'in_stock_modification': // фильтр только в наличии
				case 'in_discount': // фильтр товары со скидкой
					$in = intval($value);
					if($in)
					{
						$this->addFilter($key, '=', $in);
						$this->_filter = TRUE;
					}
					break;
				case 'sorting':

					if($value)
					{
						($value == 1 || $value == 2)
							&& $this->_orderBy[] = array('absolute_price', $value == 1 ? 'ASC' : 'DESC');

						($value == 3 || $value == 4)
							&& $this->_orderBy[] = array('shop_items.name', $value== 3 ? 'ASC' : 'DESC');

						($value == 5 || $value == 6) 
							&& $this->_orderBy[] = array('shop_items.datetime', $value== 5 ? 'ASC' : 'DESC');

						$this->addEntity(
							Core::factory('Core_Xml_Entity')->name($key)->value($value)
						);

						$this->setAfilterPath($key, $value);
					}
					break;
				case 'filterInit':
					$this->_filter = TRUE;
					break;
				case 'htmlInit':
					$this->addEntity(
						Core::factory('Core_Xml_Entity')->name('ajaxhtml')->value($value)
					);
					break;
				case 'on_page':
					$this->setAfilterPath($key, $value);
					break;
				/*default:

					if(strpos($key, 'property_') === FALSE)
					{
						$arr = is_array($value) ? $value : array($value);

						foreach ($arr as $val)
						{
							$this->addEntity(
								Core::factory('Core_Xml_Entity')->name($key)->value($val)
							);
						}
					}*/
			}
		}

		$oShop = $this->getEntity();
		$oShop_Item_Property_List = Core_Entity::factory('Shop_Item_Property_List', $oShop->id);

		if($this->group !== FALSE && !count($this->_shop_group_id))
		{
			$aSubGroupsID = $this->fillShopGroup($this->group, $this->nestingLevel);

			$shop_group_id = (is_array($this->group) ? array_map('intval', $this->group) : intval($this->group));
			$this->_shop_group_id = array_merge($aSubGroupsID, (is_array($shop_group_id) ? $shop_group_id : array($shop_group_id)));

			$this->_shop_group_id = array_map('intval', $this->_shop_group_id);
		}

		$aProperties = $this->group !== FALSE && is_null($this->tag)
			? $oShop_Item_Property_List->getPropertiesForGroup($this->_shop_group_id)
			: $oShop_Item_Property_List->Properties->findAll();

		foreach ($aProperties as $oProperty)
		{
			$aPropertiesValue = Core_Array::get($aData, 'property_' . $oProperty->id);
			if ($aPropertiesValue)
			{
				$this->addFilter('property', $oProperty->id, '=', $aPropertiesValue);
				$this->_filter = TRUE;
			}
			elseif (!is_null(Core_Array::get($aData, 'property_' . $oProperty->id . '_from')) || !is_null(Core_Array::get($aData, 'property_' . $oProperty->id . '_to')))
			{
				$tmpFrom = Core_Array::get($aData, 'property_' . $oProperty->id . '_from');
				$tmpTo = Core_Array::get($aData, 'property_' . $oProperty->id . '_to');

				if($tmpFrom != '')
				{
					$this->addFilter('property', $oProperty->id, '>=', $tmpFrom);
					$this->_filter = TRUE;
				}

				if($tmpTo != '')
				{
					$this->addFilter('property', $oProperty->id, '<=', $tmpTo);
					$this->_filter = TRUE;
				}	
			}
		}

		return $this;
	}

	protected $_aFilters = array();

	public function getAFilterProperties()
	{
		return $this->_aFilterProperties;
	}

	public function addFilter()
	{
		$args = func_get_args();

		$iCountArgs = count($args);

		if ($iCountArgs < 3)
		{
			throw new Core_Exception("addFilter() expected at least 3 arguments");
		}

		switch ($args[0])
		{
			case 'property':
				if ($iCountArgs < 4)
				{
					throw new Core_Exception("addFilter('property') expected 4 arguments");
				}

				$oProperty = Core_Entity::factory('Property', $args[1]);

				$aPropertiesValue = $args[3];

				!is_array($aPropertiesValue) && $aPropertiesValue = array($aPropertiesValue);

				switch ($oProperty->type)
				{
					case 3:
					case 5:
					case 12:
					case 7: // checkbox
						$map = 'intval';
					break;
					case 11:
					case 20:
						$map = 'floatval';
					break;
					default:
						$map = 'strval';
				}

				$aPropertiesValue = array_map($map, $aPropertiesValue);

				$this->_aFilterProperties[$oProperty->id][] = array($oProperty, $args[2], $aPropertiesValue);
			break;
			case 'producer_id':
			case 'seller_id':
				$aValue = $args[2];
				!is_array($aValue) && $aValue = array($aValue);
				$this->_aFilters[$args[0]] = array($args[1], $aValue);
				break;
			case 'price':
				// note: переписать в общий массив _aFilters
				$this->_aFilterPrices[] = array($args[1], $args[2]);
			break;
			case 'in_stock':
			case 'in_stock_modification':
			case 'in_discount':
				$this->_aFilters[$args[0]] = array($args[1], $args[2]);
			break;
			case 'weight':
			case 'length':
			case 'width':
			case 'height':
				$this->_aFilters[$args[0]][] = array($args[1], $args[2]);
			break;
			default:
				throw new Core_Exception("The option '%option' doesn't allow",
					array('%option' => $args[0])
				);
		}

		return $this;
	}

	protected $_aRemoveFilterPath = array();
	protected $_filterPath = array();

	public function procces()
	{
		$this->_tableNameInit = $this->_tableNameInit . $this->prefixTmpTable;
		$this->_tableNameModsInit = $this->_tableNameModsInit . $this->prefixTmpTable;
		$this->_tableNameFilter = $this->_tableNameFilter . $this->prefixTmpTable;
		$this->_tableNameModsFilter = $this->_tableNameModsFilter . $this->prefixTmpTable;

		$bJson = $this->itemsPropertiesListFilter == 'json';
		$bAjax = $this->itemsPropertiesListFilter == 'ajax';

		if(!$this->item)
		{
			$oShop = $this->getEntity();

			!is_null($this->tag) && $oTag = Core_Entity::factory('Tag')->getByPath($this->tag);

			$oShop_Group = Core_Entity::factory('Shop_Group', $this->group);

			$this->_ajax['path'] = $oShop->Structure->getPath() . ($this->group ? $oShop_Group->getPath() : '');
			$this->_ajax['tag_path'] = ((!is_null($this->tag) && !is_null($oTag)) ? ('tag/' . rawurlencode($oTag->path)) .'/' : '');

			$iOnlyProducer = TRUE;
			$page = $this->page ? ('page-' . ($this->page + 1) . '/') : '';
			$this->_ajax['filterPage'] = $page;
			$this->_ajax['filterIsUsed'] = $this->_filter;

			$oShop_Filter_Seo = NULL;

			if(count($this->_aFilterProperties)/* && $this->group*/)
			{
				$iOnlyProducer = FALSE;

				$oInnerQB = Core_QueryBuilder::select(
					'shop_filter_seo_properties.shop_filter_seo_id',
					array('COUNT(*)', 'dataConditionsCount')
				)
				->from('shop_filter_seo_properties')
				->join('shop_filter_seos', 'shop_filter_seos.id', '=', 'shop_filter_seo_properties.shop_filter_seo_id', array(
					array('AND' => array('shop_filter_seos.shop_group_id','=', (int)$this->group))
				))
				->groupBy('shop_filter_seo_properties.shop_filter_seo_id');

				$iCount = 0;

				foreach ($this->_aFilterProperties as $property_id => $aTmp)
				{
					foreach ($aTmp as $aValues)
					{
						list($oProperty, $condition, $aPropertiesValue) = $aValues;

						if($condition != '=')
							continue;

						foreach ($aPropertiesValue as $value)
						{
							$this->_aRemoveFilterPath["{$property_id}#{$value}"] = 1;

							$oInnerQB
								->setOr()
								->open()
									->where('shop_filter_seo_properties.property_id', '=', $property_id)
									->where('shop_filter_seo_properties.value', '=', $value)
								->close();

							$iCount++;
						}
					}
				}

				$oInnerQB->having('dataConditionsCount', '=', $iCount);

				$oCore_QueryBuilder_Select = Core_QueryBuilder::select('shop_filter_seos.*', 't1.dataConditionsCount', array('COUNT(*)', 'dataOriginalCount'))
					->from('shop_filter_seos')
					->join(
						array($oInnerQB, 't1'), 'shop_filter_seos.id', '=', 't1.shop_filter_seo_id'
					)
					->join('shop_filter_seo_properties', 'shop_filter_seo_properties.shop_filter_seo_id', '=', 'shop_filter_seos.id')
					->where('shop_filter_seos.shop_id', '=', $oShop->id)
					->where('shop_filter_seos.shop_producer_id', '=', 0)
					->where('shop_filter_seos.active', '=', 1)
					->where('shop_filter_seos.deleted', '=', 0)
					->groupBy('shop_filter_seos.id')
					->clearOrderBy()
					->orderBy('dataOriginalCount', 'DESC')
					->limit(1);

				$oCore_QueryBuilder_Select->having('dataOriginalCount', '=', $iCount);

				$oCore_QueryBuilder_Select->where('shop_filter_seos.shop_group_id', '=', (int)$this->group);

				$oShop_Filter_Seo = $oCore_QueryBuilder_Select->execute()->asObject('Shop_Filter_Seo_Model')->current();

				if(!$oShop_Filter_Seo)
				{
					$this->_aRemoveFilterPath = array();
				}
			}

			foreach ($this->_aFilterProperties as $iPropertyId => $aTmpProperties)
			{
				foreach ($aTmpProperties as $aTmpProperty)
				{
					$iCnt = count($aTmpProperty[2]);

					foreach ($aTmpProperty[2] as $val)
					{
						if(isset($this->_aRemoveFilterPath["{$iPropertyId}#{$val}"]))
							continue;

						switch ($aTmpProperty[1]) {
							case '>=':
								$key = 'property_' . $iPropertyId . '_from';
								break;
							case '<=':
								$key = 'property_' . $iPropertyId . '_to';
								break;
							default:
								$key = 'property_' . $iPropertyId;
						}

						if($iCnt > 1)
						{
							$this->_filterPath[$key][] = $val;
						}
						else
						{
							$this->_filterPath[$key] = $val;
						}
					}

					$this->addCacheSignature('property=' . $iPropertyId . ',' . $aTmpProperty[1] . ',' . implode('#', $aTmpProperty[2]));
				}
			}

			if(count($this->_aFilterPrices))
			{
				$iOnlyProducer = FALSE;

				foreach ($this->_aFilterPrices as $aTmpPrice)
				{
					switch ($aTmpPrice[0]) {
						case '>=':
							$key = 'price_from';
							$this->_filterPath[$key] = $aTmpPrice[1];
							break;
						case '<=':
							$key = 'price_to';
							$this->_filterPath[$key] = $aTmpPrice[1];
							break;
					}

					$this->addCacheSignature('price' . $aTmpPrice[0] . $aTmpPrice[1]);
				}
			}

			foreach ($this->_aFilters as $key => $aTmp)
			{
				if($key !='producer_id')
				{
					$iOnlyProducer = FALSE;
				}

				if($key == 'in_discount' && $this->filterseo)
				{
					$oShop_Filter_Seo = Core_Entity::factory('Shop_Filter_Seo', $this->filterseo);

					if(!$oShop_Filter_Seo->shop_group_id && $oShop_Filter_Seo->path == 'discount')
						continue;
				}

				switch ($key)
				{
					case 'weight':
					case 'length':
					case 'width':
					case 'height':
						foreach ($aTmp as $tmp)
						{
							switch ($tmp[0])
							{
								case '>=':
									$key2 = $key.'_from';
									break;
								case '<=':
									$key2 = $key.'_to';
									break;
							}

							$this->_filterPath[$key2] = $tmp[1];

							$this->addCacheSignature($key2 . $tmp[0] . $tmp[1]);
						}
						break;
					default:
						$this->_filterPath[$key] = $aTmp[1];

						$this->addCacheSignature($key . '=' . $aTmp[0] . ',' . (is_array($aTmp[1]) ? implode('#', $aTmp[1]) : $aTmp[1]));
						break;
				}
			}

			if($oShop_Filter_Seo)
			{
				$oShop_Group = $oShop_Filter_Seo->Shop_Group;

				if(!$this->filterseo)
				{
					$this->filterseo = $oShop_Filter_Seo->id;

					$this->addEntity($oShop_Filter_Seo);
				}
				$this->_ajax['filterPath'] = $oShop_Filter_Seo->Shop->Structure->getPath() . ($oShop_Filter_Seo->shop_group_id ? $oShop_Group->getPath() : NULL) . $oShop_Filter_Seo->path . '/';

				$oCore_Meta = new Core_Meta();
				$oCore_Meta
					->addObject('shop', $oShop)
					->addObject('group', $oShop_Group)
					->addObject('filter', $oShop_Filter_Seo)
					->addObject('this', $this);

				// Title
				if ($oShop_Filter_Seo->seo_title != '')
				{
					$seo_title = $oCore_Meta
						->apply($oShop_Filter_Seo->seo_title);
				}
				elseif ($this->_seoFilterTitle != '')
				{
					$seo_title = $oCore_Meta
						->apply($this->_seoFilterTitle);
				}
				else
				{
					$seo_title = $oShop_Filter_Seo->h1 !='' ? $oShop_Filter_Seo->h1 : $oShop_Filter_Seo->name;
				}

				$seo_title !='' && $this->_title = $seo_title;
				$this->_H1 = $oShop_Filter_Seo->h1 !='' ? $oShop_Filter_Seo->h1 : $oShop_Filter_Seo->name;
			}

			foreach ($this->_orderBy as $array)
			{
				$column = $array[0];

				switch ($column)
				{
					case 'price':
					case 'absolute_price':
						$column = 'absolute_price';
					break;
					case 'in_stock':
					case 'in_stock_modification':
						$column = 'dataInStock';
						break;
				}

				$this->addCacheSignature('orderBy=' . $column . $array[1]);
			}

			$this->_ajax['onlyProducer'] = $iOnlyProducer;

			$this->addEntity(
				Core::factory('Core_Xml_Entity')
					->name('onlyProducer')
					->value(intval($iOnlyProducer))
			);

			/*if(!isset($this->_ajax['filterPath']) && $this->producer)
			{
				$oShop_Group = Core_Entity::factory('Shop_Group', $this->group);
				$oShop_Producer = Core_Entity::factory('Shop_Producer', $this->producer);

				$this->_ajax['filterPath'] = $oShop->Structure->getPath() . ($this->group ? $oShop_Group->getPath() : '') . $oShop_Producer->path . '/';
			}*/

			if(count($this->_filterPath))
			{
				$this->_ajax['onchange'] = $this->_filterPath;
				!isset($this->_ajax['filterPath']) && $this->_ajax['filterPath'] = $oShop->Structure->getPath() . ($this->group ? $oShop_Group->getPath() : '');
				
				$this->_ajax['filterGet'] = '?filter=1&' . http_build_query($this->_filterPath);

				$this->addEntity(
					Core::factory('Core_Xml_Entity')
						->name('filterGet')
						->value($this->_ajax['filterGet'])
				);
			}

			isset($this->_ajax['filterPath']) && $this->addEntity(
				Core::factory('Core_Xml_Entity')
					->name('filterPath')
					->value($this->_ajax['filterPath'])
			);

			isset($this->_ajax['filterPath']) && isset($this->_ajax['tagPath']) && $this->addEntity(
				Core::factory('Core_Xml_Entity')
					->name('tagPath')
					->value($this->_ajax['tagPath'])
			);

			if ($this->limit > 0)
			{
				$this->applyItemCondition($this->_Shop_Items_Init);
				($this->group !== FALSE || $this->nestingLevel !=-1) && $this->applyGroupCondition($this->_Shop_Items_Init);

				$this->_addDiscount();

				$this->addAbsolutePrice($this->_Shop_Items_Init, 'init');
				$this->warehouseMode !='all' && $this->addedWarehouse($this->_Shop_Items_Init, NULL, 'init');

				$this->_Shop_Items_Filter = $this->_Shop_Items_Init;

				!$bJson && (!$bAjax || $bAjax && !$this->_filter) && $this->_preQueryBuilderInit();
				
				if($this->_filter)
				{
					$this->applyFilter();

					$this->_preQueryBuilderFilter();
				}
			}
		}

		Core_Event::notify('ASMP_Shop_Controller_Show.onAfterProcces', $this);

		return $this;
	}

	protected $_aDiscounts = array();
	protected $_setDiscount = FALSE;

	protected function _addDiscount()
	{
		if($this->_setDiscount)
			return $this;

		$current_date = date('Y-m-d H:i:s');

		$oShop = $this->getEntity();

		$oCore_QueryBuilder_Select = Core_QueryBuilder::select('shop_discounts.id')
			->from('shop_discounts')
			->where('shop_discounts.shop_id','=',$oShop->id)
			->where('shop_discounts.start_datetime', '<=', $current_date)
			->open()
				->where('shop_discounts.end_datetime', '>=', $current_date)
				->setOr()
				->where('shop_discounts.end_datetime', '=', '0000-00-00 00:00:00')
			->close()
			->where('shop_discounts.active', '=', 1)
			->where('shop_discounts.coupon', '=', 0)
			->where('shop_discounts.deleted', '=', 0);

		if(count($this->_shop_group_id))
		{
			if($this->filterModificationsChild)
			{
				$oCore_QueryBuilder_Select_Modifications = Core_QueryBuilder::select('shop_items.id')
					->from('shop_items')
					->where('shop_items.shop_id', '=', $oShop->id)
					->where('shop_items.deleted', '=', 0)
					->where('shop_items.active', '=', 1)
					->where('shop_items.shop_group_id', 'IN', $this->_shop_group_id);

				$oCore_QueryBuilder_Select
					->join('shop_item_discounts', 'shop_item_discounts.shop_discount_id','=', 'shop_discounts.id')
					->join('shop_items', 'shop_items.id','=', 'shop_item_discounts.shop_item_id', array(
						array('AND' => array('shop_items.active', '=', 1)),
						array('AND' => array('shop_items.deleted', '=', 0)),
						array('AND (' => array('shop_items.shop_group_id', 'IN', $this->_shop_group_id)),
						array('OR' => array('shop_items.shop_group_id', '=', 0)),
						array('AND' => array('shop_items.modification_id', 'IN', $oCore_QueryBuilder_Select_Modifications)),
						array(')' => NULL),
					))
					->groupBy('shop_discounts.id');
			}
			else
			{
				$oCore_QueryBuilder_Select
					->join('shop_item_discounts', 'shop_item_discounts.shop_discount_id','=', 'shop_discounts.id')
					->join('shop_items', 'shop_items.id','=', 'shop_item_discounts.shop_item_id', array(
						array('AND' => array('shop_items.active', '=', 1)),
						array('AND' => array('shop_items.deleted', '=', 0)),
						array('AND' => array('shop_items.shop_group_id', 'IN', $this->_shop_group_id)),
					))
					->groupBy('shop_discounts.id');
			}
		}

		$aRows = $oCore_QueryBuilder_Select->execute()->asAssoc()->result();

		foreach ($aRows as $row)
		{
			$this->_aDiscounts[$row['id']] = $row['id'];
		}

		$this->addEntity(
			Core::factory('Core_Xml_Entity')
				->name('discountUse')
				->value(count($this->_aDiscounts))
		);

		$this->_setDiscount = TRUE;

		return $this;
	}

	public function getDiscounts()
	{
		return $this->_aDiscounts;
	}

	public function applyFilter()
	{
		$this->_basicFilter();

		return $this;
	}

	public function setAfilterPath($key, $value)
	{
		$this->_filterPath[$key] = $value;
		return $this;
	}

	public function showJson()
	{
		$this->_itemsPropertiesFilter();

		return $this->_ajax;
	}

	public function getPath()
	{
		return $this->_ajax;
	}

	protected $_item404 = FALSE;

	public function show()
	{
		if($this->item)
		{
			parent::show();
			return $this;
		}

		Core_Event::notify('Shop_Controller_Show.onBeforeRedeclaredShow', $this);

		in_array($this->itemsPropertiesListFilter, array('json','filter')) && $this->limit = $this->page = 0;
		in_array($this->itemsPropertiesListFilter, array('json','filter')) && $this->itemsProperties = $this->itemsPropertiesList = FALSE;

		$oShop = $this->getEntity();

		// Load user BEFORE FOUND_ROWS()
		$oUser = Core_Auth::getCurrentUser();

		$this->showPanel && Core::checkPanel()
			&& in_array($this->_mode, array('xsl', 'tpl'))
			&& $oUser && $oUser->checkModuleAccess(array('shop'), $oShop->Site)
			&& $this->_showPanel();

		$hasSessionId = Core_Session::hasSessionId();

		// Before check cache
		if ($hasSessionId)
		{
			$isActive = Core_Session::isActive();
			!$isActive && Core_Session::start();

			if ($this->favorite)
			{
				$hostcmsFavorite = Core_Array::get(Core_Array::getSession('hostcmsFavorite', array()), $oShop->id, array());
				count($hostcmsFavorite) && $this->addCacheSignature('hostcmsFavorite=' . implode(',', $hostcmsFavorite));
			}

			if (isset($_SESSION['hostcmsOrder']['coupon_text']))
			{
				$this->addCacheSignature('coupon=' . $_SESSION['hostcmsOrder']['coupon_text']);
				Shop_Item_Controller::coupon($_SESSION['hostcmsOrder']['coupon_text']);
			}
		}

		$bCache = $this->cache && Core::moduleIsActive('cache');

		if ($bCache)
		{
			$oCore_Cache = Core_Cache::instance(Core::$mainConfig['defaultCache']);
			$inCache = $oCore_Cache->get($cacheKey = strval($this), $this->_cacheName);

			if (is_array($inCache))
			{
				$this->_shownIDs = $inCache['shown'];
				echo $inCache['content'];
				return $this;
			}

			if (is_array($this->group))
			{
				foreach ($this->group as $cacheGroupId)
				{
					$this->_cacheTags[] = 'shop_group_' . intval($cacheGroupId);
				}
			}
			else
			{
				$this->_cacheTags[] = 'shop_group_' . intval($this->group);
			}
		}

		$bTpl = $this->_mode == 'tpl';

		$oShop->showXmlCounts($this->calculateCounts);

		$this->taxes && $oShop->showXmlTaxes(TRUE);

		$oCore_Xml_Entity_Group = Core::factory('Core_Xml_Entity')
			->name('group')
			->value(is_array($this->group) ? Core_Array::first($this->group) : intval($this->group)); // FALSE => 0

		if (is_array($this->group))
		{
			$oCore_Xml_Entity_Group->addAttribute('all', implode(',', $this->group));
		}

		$this->addEntity(
			$oCore_Xml_Entity_Group
		)->addEntity(
			Core::factory('Core_Xml_Entity')
				->name('page')
				->value(intval($this->page))
		)->addEntity(
			Core::factory('Core_Xml_Entity')
				->name('limit')
				->value(intval($this->limit))
		)->addEntity(
			Core::factory('Core_Xml_Entity')
				->name('filterIsUsed')
				->value(intval($this->_filter))
		)->addEntity(
			Core::factory('Core_Xml_Entity')
				->name('warehouseMode')
				->value($this->warehouseMode)
		);

		/*if (!is_null($this->producer))
		{
			$aProducers = is_array($this->producer)
				? $this->producer
				: array($this->producer);

			foreach ($aProducers as $producer_id)
			{
				$this->addEntity(
					Core::factory('Core_Xml_Entity')
						->name('producer_id')
						->value(intval($producer_id))
				);
			}
		}*/

		if ($this->item)
		{
			if ($this->_seoItemH1 != '')
			{
				$oShop_Item = Core_Entity::factory('Shop_Item', $this->item);
				$oCore_Meta = new Core_Meta();
				$oCore_Meta
					->addObject('shop', $oShop)
					->addObject('group', $oShop_Item->Shop_Group)
					->addObject('item', $oShop_Item)
					->addObject('this', $this);

				$this->addEntity(
					Core::factory('Core_Xml_Entity')
						->name('seo_item_h1')
						->value($oCore_Meta->apply($this->_seoItemH1))
				);
			}
		}
		elseif ($this->_seoGroupH1 != '')
		{
			$oCore_Meta = new Core_Meta();
			$oCore_Meta
				->addObject('shop', $oShop)
				->addObject('this', $this);

			if ($this->group)
			{
				$oShop_Group = Core_Entity::factory('Shop_Group', $this->group);
				$oCore_Meta->addObject('group', $oShop_Group);
			}

			$this->addEntity(
				Core::factory('Core_Xml_Entity')
					->name('seo_group_h1')
					->value($oCore_Meta->apply($this->_seoGroupH1))
			);
		}

		// Comparing, favorite and viewed goods
		if ($hasSessionId)
		{
			// Comparing goods
			$this->comparing && $this->_addComparing();

			// Favorite goods
			$this->favorite && $this->_addFavorite();

			// Viewed goods
			$this->viewed && $this->_addViewed();

			// Товары в корзине
			if ($this->cart)
			{
				// Проверяем наличие товара в корзины
				$Shop_Cart_Controller = Shop_Cart_Controller::instance();
				$aShop_Cart = $Shop_Cart_Controller->getAll($oShop);

				if (count($aShop_Cart))
				{
					$this->addEntity(
						$oCartEntity = Core::factory('Core_Xml_Entity')
							->name('items_in_cart')
					);

					foreach ($aShop_Cart as $oShop_Cart)
					{
						$oShop_Item = Core_Entity::factory('Shop_Item')->find($oShop_Cart->shop_item_id);
						if (!is_null($oShop_Item->id) && $oShop_Item->active)
						{
							$oShop_Item_Into_Cart = clone $oShop_Item;
							$oShop_Item_Into_Cart->id($oShop_Item->id);

							Core_Event::notify('Shop_Controller_Show.onBeforeAddCartItem', $this, array($oShop_Item_Into_Cart));

							$this->applyItemsForbiddenTags($oShop_Item_Into_Cart->clearEntities());

							if (isset($this->sortPropertiesValues))
							{
								$this->itemsProperties && $oShop_Item_Into_Cart->showXmlProperties($this->itemsProperties, $this->sortPropertiesValues);
							}
							else
							{
								$this->itemsProperties && $oShop_Item_Into_Cart->showXmlProperties($this->itemsProperties);
							}

							!$this->sets && $oShop_Item_Into_Cart->showXmlSets($this->sets);

							$oCartEntity->addEntity($oShop_Item_Into_Cart);
						}
					}
				}
			}

			!$isActive && Core_Session::close();
		}

		$this->_shownIDs = array();

		if ($bTpl)
		{
			$this->assign('controller', $this);
			$this->assign('aShop_Items', array());
		}

		if ($this->limit == 0 && $this->page)
		{
			return $this->error404();
		}

		// До applyFilter()
		if (!is_null($this->tag) && Core::moduleIsActive('tag'))
		{
			// Заново получаем $this->_oTag, т.к. он может быть изменен между parseUrl() и show()
			$this->_oTag = Core_Entity::factory('Tag')->getByPath($this->tag);

			if ($this->_oTag)
			{
				$this->applyForbiddenAllowedTags('/shop/tag', $this->_oTag);
				$this->addEntity($this->_oTag);
			}
		}

		// До вывода свойств групп
		if ($this->limit > 0)
		{
			$this->_setLimits();

			if(!$this->_filter)
			{
				$this->_Shop_Items
					->queryBuilder()
						->join($this->_tableNameInit, $this->_tableNameInit.'.n', '=', 'shop_items.id')
						//->where('shop_items.id','IN', count($this->_aItem_IDs_Filter) ? $this->_aItem_IDs_Filter : array(-1))
					;
			}
			else
			{
				$this->_Shop_Items
					->queryBuilder()
						->join($this->_tableNameFilter, $this->_tableNameFilter.'.n', '=', 'shop_items.id')
						//->where('shop_items.id','IN', count($this->_aItem_IDs_Filter) ? $this->_aItem_IDs_Filter : array(-1))
					;
			}

			if($this->sortShortcut)
			{
				$group = is_array($this->group) ? Core_Array::first($this->group) : intval($this->group);

				$this->_Shop_Items
					->queryBuilder()
						->select(array(Core_QueryBuilder::expression("@sort:=(SELECT shortcut.sorting FROM shop_items AS shortcut WHERE shortcut.shop_group_id = {$group} AND shortcut.shortcut_id = shop_items.id LIMIT 1)"), 'dataSort'), array(Core_QueryBuilder::expression("CAST(IF(@sort IS NOT NULL, @sort, shop_items.sorting) AS SIGNED)"), 'sorting'));
			}

			foreach ($this->_orderBy as $array)
			{
				$this->orderBy($array[0], $array[1]);
			}

			Core_Event::notify('Shop_Controller_Show.onBeforeSelectShopItems', $this, array($this->_Shop_Items));

			$aShop_Items = $this->_Shop_Items->findAll();

			/*if(Core_Auth::logged())
			{
				$sLastQuery = Core_DataBase::instance()->getLastQuery();

				echo htmlspecialchars($sLastQuery);
			}*/

			if ($this->page && !count($aShop_Items))
			{
				if(!$this->glimit || $this->groupsMode != 'tree')
				{
					return $this->error404();
				}
				else
				{
					$this->_item404 = TRUE;
				}
			}

			if (!$this->_item404 && $this->calculateTotal)
			{
				$this->total = Core_QueryBuilder::select()->getFoundRows();

				$this->addEntity(
					Core::factory('Core_Xml_Entity')
						->name('total')
						->value(intval($this->total))
				);
			}
		}

		// Показывать дополнительные свойства групп
		if ($this->groupsProperties && $this->groupsPropertiesList)
		{
			$oShop_Group_Property_List = Core_Entity::factory('Shop_Group_Property_List', $oShop->id);

			$oProperties = $oShop_Group_Property_List->Properties;
			if (is_array($this->groupsPropertiesList) && count($this->groupsPropertiesList))
			{
				$oProperties->queryBuilder()
					->where('properties.id', 'IN', $this->groupsPropertiesList);
			}
			$aProperties = $oProperties->findAll();

			foreach ($aProperties as $oProperty)
			{
				$this->_aGroup_Properties[$oProperty->property_dir_id][] = $oProperty;
			}

			$aProperty_Dirs = $oShop_Group_Property_List->Property_Dirs->findAll();
			foreach ($aProperty_Dirs as $oProperty_Dir)
			{
				$this->_aGroup_Property_Dirs[$oProperty_Dir->parent_id][] = $oProperty_Dir->clearEntities();
			}

			if (!$bTpl)
			{
				$Shop_Group_Properties = Core::factory('Core_Xml_Entity')
					->name('shop_group_properties');

				$this->addEntity($Shop_Group_Properties);

				Core_Event::notify('Shop_Controller_Show.onBeforeAddGroupsPropertiesList', $this, array($Shop_Group_Properties));

				$this->_addGroupsPropertiesList(0, $Shop_Group_Properties);
			}
		}

		is_array($this->groupsProperties) && $this->groupsProperties = array_combine($this->groupsProperties, $this->groupsProperties);

		// Устанавливаем активность групп
		$this->_setGroupsActivity();

		// Группы магазина
		switch ($this->groupsMode)
		{
			case 'none':
			break;
			// По одной группе от корня до текущего раздела, все потомки текущего раздела
			case 'tree':
				$this->addTreeGroups();
			break;
			case 'tree-current':
				$this->addTreeCurrentGroups();
			break;
			// Все группы
			case 'all':
				$this->addAllGroups();
			break;
			case 'current':
				$this->addCurrentGroups();
			break;
			case 'filter':
				$this->addFilterGroups();
			break;
			default:
				throw new Core_Exception('Group mode "%groupsMode" does not allow', array('%groupsMode' => $this->groupsMode));
			break;
		}

		if(!$this->_item404)
		{
			if($this->itemsPropertiesListFilter !='none')
			{
				$this->_itemsPropertiesFilter();
			}

			// Показывать дополнительные свойства товара
			if ($this->itemsProperties || $this->itemsPropertiesList)
			{
				$aShowPropertyIDs = $this->_itemsProperties();
			}

			// Показывать дополнительные свойства комментариев
			if (isset($this->commentsProperties) && ($this->commentsProperties || $this->commentsPropertiesList))
			{
				$aShowCommentPropertyIDs = $this->_commentsProperties();
			}

			// Показывать SEO-фильтры
			if (isset($this->seoFilters) && ($this->seoFilters && $this->group !== FALSE))
			{
				$oShop_Filter_Seos = $oShop->Shop_Filter_Seos;
				$oShop_Filter_Seos->queryBuilder()
					->select('shop_filter_seos.*')
					->where('shop_filter_seos.active', '=', 1);
					//->where('shop_filter_seos.shop_group_id', is_array($this->group) ? 'IN' : '=', $this->group);

				$this->applyFilterGroupCondition($oShop_Filter_Seos->queryBuilder(), 'shop_filter_seos.shop_group_id');

				$aShop_Filter_Seos = $oShop_Filter_Seos->findAll(FALSE);

				count($aShop_Filter_Seos) && $this->addEntity(
					Core::factory('Core_Xml_Entity')
						->name('shop_filter_seos')
						->addEntities($aShop_Filter_Seos)
				);
			}

			if ($this->limit > 0)
			{
				if ($this->itemsProperties)
				{
					// Показываются свойства, явно указанные пользователем в itemsProperties и разрешенные для товаров
					/*$mShowPropertyIDs = count($aShowPropertyIDs)
						? (array_merge(is_array($this->itemsProperties) ? $this->itemsProperties : array(), $aShowPropertyIDs))
						: $this->itemsProperties;*/

					$mShowPropertyIDs = is_array($this->itemsProperties)
						? $this->itemsProperties
						: $aShowPropertyIDs;

					is_array($mShowPropertyIDs) && !count($mShowPropertyIDs) && $mShowPropertyIDs = FALSE;
				}
				else
				{
					$mShowPropertyIDs = FALSE;
				}

				if (isset($this->commentsProperties))
				{
					if ($this->commentsProperties)
					{
						$mShowCommentPropertyIDs = is_array($this->commentsProperties)
							? $this->commentsProperties
							: $aShowCommentPropertyIDs;

						is_array($mShowCommentPropertyIDs) && !count($mShowCommentPropertyIDs) && $mShowCommentPropertyIDs = FALSE;
					}
					else
					{
						$mShowCommentPropertyIDs = FALSE;
					}
				}

				// Ярлык может ссылаться на товар с истекшим или не наступившим сроком публикации
				$iCurrentTimestamp = time();

				Core_Event::notify('Shop_Controller_Show.onBeforeAddShopItems', $this, array($aShop_Items));

				foreach ($aShop_Items as $oOriginal_Shop_Item)
				{
					$this->_shownIDs[] = $oOriginal_Shop_Item->id;

					// Tagged cache
					$bCache && $this->_cacheTags[] = 'shop_item_' . $oOriginal_Shop_Item->id;

					// Shortcut
					$iShortcut = $oOriginal_Shop_Item->shortcut_id;

					if ($iShortcut)
					{
						$oShortcut_Item = $oOriginal_Shop_Item;
						$oOriginal_Shop_Item = $oOriginal_Shop_Item->Shop_Item;
					}
					else // Так как ярлык не будет иметь dataTmpId и он будет NULL
					{
						// Group modifications in the parent item, both modificationsList and modificationsGroup need
						//$this->modificationsList && $this->modificationsGroup && $oOriginal_Shop_Item->dataTmpId != $oOriginal_Shop_Item->id
						//	&& $oOriginal_Shop_Item = $oOriginal_Shop_Item->Modification;
					}

					$oShop_Item = clone $oOriginal_Shop_Item;

					$oShop_Item
						->id($oOriginal_Shop_Item->id)
						->clearEntities();

					// shortcodes may clear attached entities
					//method_exists($oShop_Item,'clearEntitiesAfterGetXml') && $oShop_Item->clearEntitiesAfterGetXml(FALSE);

					$oShop_Item
						->cartQuantity(1);

					if (!$bTpl)
					{
						// Ярлык может ссылаться на отключенный товар
						$desiredActivity = strtolower($this->itemsActivity) == 'active'
							? 1
							: (strtolower($this->itemsActivity) == 'all' ? $oShop_Item->active : 0);

						if ($oShop_Item->id // Can be shortcut on markDeleted item
							&& $oShop_Item->active == $desiredActivity
							&& (!$iShortcut
								|| (Core_Date::sql2timestamp($oShop_Item->end_datetime) >= $iCurrentTimestamp
									|| $oShop_Item->end_datetime == '0000-00-00 00:00:00')
								&& (Core_Date::sql2timestamp($oShop_Item->start_datetime) <= $iCurrentTimestamp
									|| $oShop_Item->start_datetime == '0000-00-00 00:00:00')
							)
						)
						{
							// ID оригинального ярлыка
							if ($iShortcut)
							{
								$oShop_Item = clone $oShop_Item;
								$oShop_Item
									->id($oOriginal_Shop_Item->id)
									->addForbiddenTag('shortcut_id')
									->addForbiddenTag('shop_group_id')
									->addEntity(
										Core::factory('Core_Xml_Entity')
											->name('shortcut_id')
											->value($oShortcut_Item->id)
									)
									->addEntity(
										Core::factory('Core_Xml_Entity')
											->name('shop_group_id')
											->value($oShortcut_Item->shop_group_id)
									);

								Core_Event::notify('Shop_Controller_Show.onBeforeAddShortcut', $this, array($oShop_Item, $oOriginal_Shop_Item));
							}

							$this->applyItemsForbiddenTags($oShop_Item);

							// Comments
							$oShop_Item
								->showXmlComments($this->comments);

							isset($this->commentsRating) && $oShop_Item->showXmlCommentsRating($this->commentsRating);

							$oShop_Item
								->commentsActivity($this->commentsActivity);
								
							$oShop_Item->showXmlTabs($this->tabs);
							$oShop_Item->showXmlBonuses($this->bonuses);
							$oShop_Item->showXmlBarcodes($this->barcodes);
							$oShop_Item->showXmlWarehousesItems($this->warehousesItems);
							$oShop_Item->showXmlAssociatedItems($this->associatedItems);
							$oShop_Item->showXmlModifications($this->modifications);
							$oShop_Item->showXmlSpecialprices($this->specialprices);
							$oShop_Item->showXmlTags($this->tags);
							$oShop_Item->showXmlVotes($this->votes);

							$oShop_Item->showXmlProperties($mShowPropertyIDs);
							isset($this->commentsProperties) && $oShop_Item->showXmlCommentProperties($mShowCommentPropertyIDs);
							!$this->sets && $oShop_Item->showXmlSets($this->sets);

							// Siteuser
							$oShop_Item->showXmlSiteuser($this->siteuser)
								->showXmlSiteuserProperties($this->siteuserProperties);

							$this->addEntity($oShop_Item);
						}
					}
					else
					{
						$this->append('aShop_Items', $oShop_Item);
					}
				}

				Core_Event::notify('Shop_Controller_Show.onAfterAddShopItems', $this, array($aShop_Items));
			}
		}

		echo $content = $this->get();

		$bCache && $oCore_Cache->set(
			$cacheKey,
			array('content' => $content, 'shown' => $this->_shownIDs),
			$this->_cacheName,
			$this->_cacheTags
		);

		// Clear
		// $this->_aComment_Property_Dirs = $this->_aComment_Properties = array();
		$this->_aShop_Groups = $this->_aItem_Property_Dirs = $this->_aItem_Properties
			= $this->_aGroup_Properties = $this->_aGroup_Property_Dirs = $this->_cacheTags = $this->_aItem_Filter_Properties = array();

		return $this;
	}

	protected function _preQueryBuilderInit()
	{
		$bCache = $this->cache && Core::moduleIsActive('cache');
		$bCacheCheck = FALSE;

		if ($bCache)
		{
			$cacheKey1 = md5(strval($this) . 'idinit');
			$cacheKey2 = md5(strval($this) . 'init');

			$oCore_Cache = Core_Cache::instance(Core::$mainConfig['defaultCache']);
			$inCache1 = $oCore_Cache->get($cacheKey1, $this->_cacheName);
			$inCache2 = $oCore_Cache->get($cacheKey2, $this->_cacheName);

			if (is_array($inCache1) && is_array($inCache2))
			{
				$bCacheCheck = TRUE;
				$this->_aItem_IDs_Init = Core_Array::get($inCache1, '_aItem_IDs_Init', array());
				$this->_aItemMod_IDs_Init = Core_Array::get($inCache2, '_aItemMod_IDs_Init', array());
				$this->_aAbsolutePricesInit = Core_Array::get($inCache2, '_aAbsolutePricesInit', array());
				$this->_aProducer_IDs_Init = Core_Array::get($inCache2, '_aProducer_IDs_Init', array());
				$this->_aSeller_IDs_Init = Core_Array::get($inCache2, '_aSeller_IDs_Init', array());
				$this->_aMainProps_Init = Core_Array::get($inCache2, '_aMainProps_Init', array());
			}
		}

		if(!$bCacheCheck)
		{
			$oCore_QueryBuilder_Select = $this->_Shop_Items_Init->queryBuilder();

			$oCore_QueryBuilder_Select->from('shop_items')->where('shop_items.deleted','=',0);

			$aRows = $oCore_QueryBuilder_Select->execute()->asAssoc()->result();

			if(Core_Auth::logged())
			{
				//echo("<pre>");
				//print_r($oCore_QueryBuilder_Select->build());
				//echo("</pre>");
			}

			foreach ($aRows as $row)
			{
				$shop_item_id = $this->filterModificationsChild && $row['modification_id'] > 0 ? $row['modification_id'] : $row['id'];
				$this->_aItem_IDs_Init[] = $shop_item_id;

				$this->filterModificationsChild && $row['modification_id'] > 0 && $this->_aItemMod_IDs_Init[] = $row['id'];

				Core_Array::get($row, 'absolute_price', 0) > 0 && $this->_aAbsolutePricesInit[] = $row['absolute_price'];

				$shop_item_id = (int)$shop_item_id;

				$shop_producer_id = intval($row['shop_producer_id']);
				$shop_producer_id && $this->_aProducer_IDs_Init[$shop_producer_id][$shop_item_id] = $shop_item_id;

				$shop_seller_id = intval($row['shop_seller_id']);
				$shop_seller_id && $this->_aSeller_IDs_Init[$shop_seller_id][$shop_item_id] = $shop_item_id;

				$weight = floatval($row['weight']);
				$this->_aMainProps_Init['weight'][strval($weight)] = $weight;

				$length = floatval($row['length']);
				$this->_aMainProps_Init['length'][strval($length)] = $length;

				$width = floatval($row['width']);
				$this->_aMainProps_Init['width'][strval($width)] = $width;

				$height = floatval($row['height']);
				$this->_aMainProps_Init['height'][strval($height)] = $height;
			}

			$this->_aItem_IDs_Init = array_map('intval', array_unique($this->_aItem_IDs_Init));
			$this->_aItemMod_IDs_Init = array_map('intval', array_unique($this->_aItemMod_IDs_Init));
			$this->_aAbsolutePricesInit = array_map('floatval', array_unique($this->_aAbsolutePricesInit));

			foreach ($this->_aMainProps_Init as $key => $array) {
				$this->_aMainProps_Init[$key] = array_unique($array);
			}

			$bCache && $oCore_Cache->set(
				$cacheKey1,
				array('_aItem_IDs_Init' => $this->_aItem_IDs_Init),
				$this->_cacheName
			);

			$bCache && $oCore_Cache->set(
				$cacheKey2,
				array('_aItemMod_IDs_Init' => $this->_aItemMod_IDs_Init, '_aAbsolutePricesInit' => $this->_aAbsolutePricesInit, '_aProducer_IDs_Init' => $this->_aProducer_IDs_Init, '_aSeller_IDs_Init' => $this->_aSeller_IDs_Init, '_aMainProps_Init' => $this->_aMainProps_Init),
				$this->_cacheName
			);
		}

		/*if(Core_Auth::logged())
		{
			Core_DataBase::instance()->setQueryType(99)->query("TRUNCATE TABLE `shop_items_init_tmps`");
			Core_DataBase::instance()->setQueryType(99)->query("INSERT INTO `shop_items_init_tmps` (n) VALUES (" . implode('),(', $this->_aItem_IDs_Init) . ")");

			Core_DataBase::instance()->setQueryType(99)->query("TRUNCATE TABLE `shop_item_mods_init_tmps`");
			Core_DataBase::instance()->setQueryType(99)->query("INSERT INTO `shop_item_mods_init_tmps` (n) VALUES (" . implode('),(', $this->_aItemMod_IDs_Init) . ")");

			echo implode(',', $this->_aItem_IDs_Init);
		}*/

		//echo implode(',', $this->_aItem_IDs_Init);

		$this->total = count($this->_aItem_IDs_Init);
		
		$this->_createTemporaryTable($this->_aItem_IDs_Init, $this->_tableNameInit);
		$this->filterModificationsChild && $this->_createTemporaryTable($this->_aItemMod_IDs_Init, $this->_tableNameModsInit);

		return $this;
	}

	protected function _preQueryBuilderFilter()
	{
		$bCache = $this->cache && Core::moduleIsActive('cache');
		$bCacheCheck = FALSE;

		if ($bCache)
		{
			$cacheKey1 = md5(strval($this) . 'idfilter');
			$cacheKey2 = md5(strval($this) . 'filter');

			$oCore_Cache = Core_Cache::instance(Core::$mainConfig['defaultCache']);
			$inCache1 = $oCore_Cache->get($cacheKey1, $this->_cacheName);
			$inCache2 = $oCore_Cache->get($cacheKey2, $this->_cacheName);

			if (is_array($inCache1) && is_array($inCache2))
			{
				$bCacheCheck = TRUE;
				$this->_aItem_IDs_Filter = Core_Array::get($inCache1, '_aItem_IDs_Filter', array());
				$this->_aItemMod_IDs_Filter = Core_Array::get($inCache2, '_aItemMod_IDs_Filter', array());
				$this->_aModIDsFilter = Core_Array::get($inCache2, '_aModIDsFilter', array());
				$this->_aAbsolutePricesFilter = Core_Array::get($inCache2, '_aAbsolutePricesFilter', array());
				$this->_aProducer_IDs_Filter = Core_Array::get($inCache2, '_aProducer_IDs_Filter', array());
				$this->_aSeller_IDs_Filter = Core_Array::get($inCache2, '_aSeller_IDs_Filter', array());
				$this->_aMainProps_Filter = Core_Array::get($inCache2, '_aMainProps_Filter', array());
				$this->_aGroupIDsFilter = Core_Array::get($inCache2, '_aGroupIDsFilter', array());
			}
		}

		if(!$bCacheCheck)
		{
			$oCore_QueryBuilder_Select = $this->_Shop_Items_Filter->queryBuilder();

			$oCore_QueryBuilder_Select->from('shop_items')->where('shop_items.deleted','=',0);

			$aRows = $oCore_QueryBuilder_Select->execute()->asAssoc()->result();

			if(Core_Auth::logged())
			{
				/*echo("<pre>");
				print_r($oCore_QueryBuilder_Select->build());
				echo("</pre>");*/
			}

			foreach ($aRows as $row)
			{
				$shop_item_id = $this->filterModificationsChild && $row['modification_id'] > 0 ? $row['modification_id'] : $row['id'];
				$this->_aItem_IDs_Filter[] = $shop_item_id;

				$this->filterModificationsChild && $row['modification_id'] > 0 && $this->_aItemMod_IDs_Filter[] = $row['id'];
				$this->filterModificationsChild && $row['modification_id'] > 0 && $this->_aModIDsFilter[(int)$row['modification_id']][] = (int)$row['id'];

				Core_Array::get($row, 'absolute_price', 0) > 0 && $this->_aAbsolutePricesFilter[] = $row['absolute_price'];

				$shop_item_id = (int)$shop_item_id;

				$shop_producer_id = intval($row['shop_producer_id']);
				$shop_producer_id && $this->_aProducer_IDs_Filter[$shop_producer_id][$shop_item_id] = $shop_item_id;

				$shop_seller_id = intval($row['shop_seller_id']);
				$shop_seller_id && $this->_aSeller_IDs_Filter[$shop_seller_id][$shop_item_id] = $shop_item_id;

				$weight = floatval($row['weight']);
				$this->_aMainProps_Filter['weight'][strval($weight)] = $weight;

				$length = floatval($row['length']);
				$this->_aMainProps_Filter['length'][strval($length)] = $length;

				$width = floatval($row['width']);
				$this->_aMainProps_Filter['width'][strval($width)] = $width;

				$height = floatval($row['height']);
				$this->_aMainProps_Filter['height'][strval($height)] = $height;

				$shop_group_id = intval($row['shop_group_id']);

				$shop_group_id > 0 && $this->_aGroupIDsFilter[$shop_group_id] = $shop_group_id;

				if($this->groupsUnderFilter && $this->group && $shop_group_id)
				{
					$aGroupParents = array();

					if(isset($this->_cacheGroupParents[$shop_group_id]))
					{
						$aGroupParents = $this->_cacheGroupParents[$shop_group_id];
					}
					else
					{
						$oTmp_Shop_Group = Core_Entity::factory('Shop_Group', $shop_group_id);

						while($oTmp_Shop_Group->parent_id)
						{
							$aGroupParents[] = $oTmp_Shop_Group->parent_id;
						    $oTmp_Shop_Group = $oTmp_Shop_Group->getParent();
						}

						$this->_cacheGroupParents[$shop_group_id] = $aGroupParents;
					}

					foreach ($aGroupParents as $group_parent_id)
					{
						$this->_aGroupIDsFilter[$group_parent_id] = $group_parent_id;
					}

					$oShop_Item = Core_Entity::factory('Shop_Item', $shop_item_id);
					$aShop_Item_Shortcuts = $oShop_Item->Shop_Items->findAll();

					foreach ($aShop_Item_Shortcuts as $oShop_Item_Shortcut)
					{
						$shop_group_id = $oShop_Item_Shortcut->shop_group_id;

						if(!$oShop_Item_Shortcut->active)
							continue;

						$this->_aGroupIDsFilter[$shop_group_id] = $shop_group_id;

						$aGroupParents = array();

						if(isset($this->_cacheGroupParents[$shop_group_id]))
						{
							$aGroupParents = $this->_cacheGroupParents[$shop_group_id];
						}
						else
						{
							$oTmp_Shop_Group = Core_Entity::factory('Shop_Group', $shop_group_id);

							while($oTmp_Shop_Group->parent_id)
							{
								$aGroupParents[] = $oTmp_Shop_Group->parent_id;
							    $oTmp_Shop_Group = $oTmp_Shop_Group->getParent();
							}

							$this->_cacheGroupParents[$shop_group_id] = $aGroupParents;
						}

						foreach ($aGroupParents as $group_parent_id)
						{
							$this->_aGroupIDsFilter[$group_parent_id] = $group_parent_id;
						}
					}
				}
			}

			$this->_aItem_IDs_Filter = array_map('intval', array_unique($this->_aItem_IDs_Filter));
			$this->_aItemMod_IDs_Filter = array_map('intval', array_unique($this->_aItemMod_IDs_Filter));
			$this->_aAbsolutePricesFilter = array_map('floatval', array_unique($this->_aAbsolutePricesFilter));

			foreach ($this->_aMainProps_Filter as $key => $array) {
				$this->_aMainProps_Filter[$key] = array_unique($array);
			}

			$bCache && $oCore_Cache->set(
				$cacheKey1,
				array('_aItem_IDs_Filter' => $this->_aItem_IDs_Filter),
				$this->_cacheName
			);

			$bCache && $oCore_Cache->set(
				$cacheKey2,
				array('_aItemMod_IDs_Filter' => $this->_aItemMod_IDs_Filter, '_aModIDsFilter' => $this->_aModIDsFilter, '_aAbsolutePricesFilter' => $this->_aAbsolutePricesFilter, '_aProducer_IDs_Filter' => $this->_aProducer_IDs_Filter, '_aSeller_IDs_Filter' => $this->_aSeller_IDs_Filter, '_aMainProps_Filter' => $this->_aMainProps_Filter, '_aGroupIDsFilter' => $this->_aGroupIDsFilter),
				$this->_cacheName
			);
		}

		$this->_createTemporaryTable($this->_aItem_IDs_Filter, $this->_tableNameFilter);
		$this->filterModificationsChild && $this->_createTemporaryTable($this->_aItemMod_IDs_Filter, $this->_tableNameModsFilter);

		$this->total = $this->_ajax['found'] = count($this->_aItem_IDs_Filter);

		return $this;
	}

	public function getCurrentModIDs($id)
	{
		return isset($this->_aModIDsFilter[$id])
			? $this->_aModIDsFilter[$id]
			: NULL;
	}

	public function getGroupIDsFilter()
	{
		return $this->_aGroupIDsFilter;
	}

	protected $_aPropValuesFilter = array();

	protected function _itemsPropertiesFilter()
	{
		if (!count($this->_aItem_Filter_Properties))
		{
			$oShop = $this->getEntity();

			$bTpl = $this->_mode == 'tpl';
			$bAjax = in_array($this->itemsPropertiesListFilter, array('json','ajax'));

			$aPropIDs = array(-1);
			$aPropertyValues = array('init' => array(),'filter' => array());

			$oProperties = Core_Entity::factory('Property');

			$oProperties
				->queryBuilder()
				->distinct()
				->select('properties.*')
				->join('shop_item_properties','shop_item_properties.property_id','=','properties.id',array(
					array('AND' => array('shop_item_properties.shop_id','=',$oShop->id)),
					array('AND' => array('shop_item_properties.filter','NOT IN',array(0)))
				))
				->join('shop_item_property_for_groups','shop_item_property_for_groups.shop_item_property_id','=','shop_item_properties.id',array(
					array('AND' => array('shop_item_property_for_groups.shop_group_id','=', (int)$this->group))
				))
				->orderBy('properties.sorting','ASC')
				->orderBy('properties.name','ASC');

			$aProperties = $oProperties->findAll();

			foreach ($aProperties as $oProperty) {
				$aPropIDs[] = intval($oProperty->id);
			}

			$aPropTables = array('property_value_ints','property_value_floats','property_value_ranges');

			foreach ($aPropTables as $table)
			{
				$i = 0;
				while ($i <= 1)
				{
					if($i == 0 && $bAjax || $i == 1 && !$this->_filter)
					{
						$i++;
						continue;
					}
					switch ($table) {
						case 'property_value_ints':
							$oCore_QueryBuilder_Select = Core_QueryBuilder::select('pv.property_id','pv.value', array(Core_QueryBuilder::expression('COUNT(DISTINCT pv.entity_id)'), 'count'))
								->from(array($table,'pv'))
								->where('pv.property_id','IN',$aPropIDs)
								->where('pv.value','>',0)
								->groupBy('pv.value')
								->groupBy('pv.property_id');
							break;
						case 'property_value_ranges':
							$oCore_QueryBuilder_Select = Core_QueryBuilder::select('pv.property_id','pv.value','pv.max')
								->from(array($table,'pv'))
								->where('pv.property_id','IN',$aPropIDs)
								->open()
									->where('pv.value','>',0)
									->setOr()
									->where('pv.max','>',0)
								->close();
							break;
						default:
							$oCore_QueryBuilder_Select = Core_QueryBuilder::select('pv.property_id','pv.value')
								->from(array($table,'pv'))
								->where('pv.property_id','IN',$aPropIDs)
								->where('pv.value','>',0);
					}

					switch ($i)
					{
						case 0:

							if($this->filterModificationsChild && count($this->_aItemMod_IDs_Init))
							{
								$queryBuilderSelect = "(SELECT {$this->_tableNameInit}.n, {$this->_tableNameInit}.n AS modification_id FROM {$this->_tableNameInit} UNION SELECT {$this->_tableNameModsInit}.n, si1.modification_id FROM {$this->_tableNameModsInit} JOIN shop_items AS si1 ON si1.id = {$this->_tableNameModsInit}.n)";

								$oCore_QueryBuilder_Select
									->clearSelect()
									->select('pv.property_id','pv.value', array(Core_QueryBuilder::expression('COUNT(DISTINCT tmp.modification_id)'), 'count'))
									->join(array(Core_QueryBuilder::expression($queryBuilderSelect), 'tmp'), 'tmp.n', '=', 'pv.entity_id');
							}
							else
							{
								$oCore_QueryBuilder_Select->join($this->_tableNameInit, $this->_tableNameInit.'.n', '=', 'pv.entity_id');
							}
							break;
						case 1:
							if($this->filterModificationsChild && count($this->_aItemMod_IDs_Filter))
							{
								$queryBuilderSelect = "(SELECT {$this->_tableNameFilter}.n, {$this->_tableNameFilter}.n AS modification_id FROM {$this->_tableNameFilter} UNION SELECT {$this->_tableNameModsFilter}.n, si1.modification_id FROM {$this->_tableNameModsFilter} JOIN shop_items AS si1 ON si1.id = {$this->_tableNameModsFilter}.n)";

								$oCore_QueryBuilder_Select
									->clearSelect()
									->select('pv.property_id','pv.value', array(Core_QueryBuilder::expression('COUNT(DISTINCT tmp.modification_id)'), 'count'))
									->join(array(Core_QueryBuilder::expression($queryBuilderSelect), 'tmp'), 'tmp.n', '=', 'pv.entity_id');
							}
							else
							{
								$oCore_QueryBuilder_Select->join($this->_tableNameFilter, $this->_tableNameFilter.'.n', '=', 'pv.entity_id');
							}
							break;
					}

					$aRows = $oCore_QueryBuilder_Select->execute()->asAssoc()->result();

					/*if(Core_Auth::logged() && !$i && $table == 'property_value_ints')
					{
						echo("<pre>");
						print_r($oCore_QueryBuilder_Select->build());
						echo("</pre>");
					}
					if($table == 'property_value_floats')
					{
						echo("<pre>");
						print_r($aRows);
						echo("</pre>");
					}*/

					foreach ($aRows as $rows)
					{
						$propId = intval($rows['property_id']);
						$value = $table == 'property_value_ints' ? (int)$rows['value'] : (float)$rows['value'];
						$max = floatval(Core_Array::get($rows, 'max', 0));

						$count = Core_Array::get($rows, 'count');

						$aPropertyValues[(!$i ? 'init' : 'filter')][$propId]['values'][] = $value;
						$aPropertyValues[(!$i ? 'init' : 'filter')][$propId]['minMax'][(string)$value] = $value;
						$table == 'property_value_ranges' && $aPropertyValues[(!$i ? 'init' : 'filter')][$propId]['minMax'][(string)$max] = $max;
						$aPropertyValues[(!$i ? 'init' : 'filter')][$propId]['count'][(string)$value] = $count;
					}

					$i++;
				}
			}

			if($bAjax)
			{
				foreach ($aPropertyValues['filter'] as $property_id => $array)
				{
					$this->_ajax['filter_available']['property_' . $property_id] = $array['values'];
				}

				return $this;
			}

			if (!$bTpl)
			{
				$Shop_Item_Properties = Core::factory('Core_Xml_Entity')
					->name('shop_item_property_filters');

				$this->addEntity($Shop_Item_Properties);

				Core_Event::notify('Shop_Controller_Show.onBeforeAddItemsPropertiesFilter', $this, array($Shop_Item_Properties));
			}

			foreach ($aProperties as $oProperty)
			{
				$oProperty->clearEntities();

				$aPropValsInit = Core_Array::get(Core_Array::get($aPropertyValues, 'init', array()), $oProperty->id, array());
				$aPropValuesInit = Core_Array::get($aPropValsInit, 'values', array());
				$aPropMinMaxInit = Core_Array::get($aPropValsInit, 'minMax', array());
				$this->_aPropValuesFilter = array();

				if($this->_filter)
				{
					$aPropValsFilter = Core_Array::get(Core_Array::get($aPropertyValues, 'filter', array()), $oProperty->id, array());
					$this->_aPropValuesFilter = Core_Array::get($aPropValsFilter, 'values', array());
					$aPropMinMaxFilter = Core_Array::get($aPropValsFilter, 'minMax', array());
				}

				if(!count($aPropValuesInit))
					continue;

				$oShop_Item_Property = $oProperty->Shop_Item_Property;

				if($oShop_Item_Property->filter == 5)
				{
					$aFilterCounts = Core_Array::get($aPropValsInit, 'count', array());

					$count = array_sum($aFilterCounts);
					$disable = $this->_filter && !count($this->_aPropValuesFilter);

					$this->_aItem_Filter_Properties[$oProperty->id][1]['count'] = $count;
					$this->_aItem_Filter_Properties[$oProperty->id][1]['disable'] = $disable;

					if (!$bTpl)
					{
						$oProperty->addEntity(
							Core::factory('Core_Xml_Entity')
								->name('count')->value($count)
						);

						if($disable)
						{
							$oProperty->addEntity(
								Core::factory('Core_Xml_Entity')
									->name('disable')->value(1)
							);
						}
					}
				}
				
				if($oShop_Item_Property->filter == 6 || $oProperty->type == 20)
				{
					$oProperty->type == 20 && $aPropMinMaxInit = array_filter($aPropMinMaxInit,'floatval');

					$min_init = $oProperty->type == 11 ? min($aPropMinMaxInit) : floor(min($aPropMinMaxInit));
					$max_init = $oProperty->type == 11 ? max($aPropMinMaxInit) : ceil(max($aPropMinMaxInit));

					$this->_aItem_Filter_Properties[$oProperty->id][1]['min_init'] = $min_init;
					$this->_aItem_Filter_Properties[$oProperty->id][1]['max_init'] = $max_init;

					if (!$bTpl)
					{
						$oProperty->addEntity(
							Core::factory('Core_Xml_Entity')
								->name('min_init')
								->value($min_init)
						)->addEntity(
							Core::factory('Core_Xml_Entity')
								->name('max_init')
								->value($max_init)
						);
					}

					if($this->_filter)
					{
						$aPropMinMaxFilter = !count($aPropMinMaxFilter) ? array(0) : $aPropMinMaxFilter;

						$min_filter = $oProperty->type == 11 ? min($aPropMinMaxFilter) : floor(min($aPropMinMaxFilter));
						$max_filter = $oProperty->type == 11 ? max($aPropMinMaxFilter) : ceil(max($aPropMinMaxFilter));

						$this->_aItem_Filter_Properties[$oProperty->id][1]['min_filter'] = $min_filter;
						$this->_aItem_Filter_Properties[$oProperty->id][1]['max_filter'] = $max_filter;

						if (!$bTpl)
						{
							$oProperty->addEntity(
								Core::factory('Core_Xml_Entity')
									->name('min_filter')
									->value($min_filter)
							)->addEntity(
								Core::factory('Core_Xml_Entity')
									->name('max_filter')
									->value($max_filter)
							);
						}
					}
				}

				if($oShop_Item_Property->filter == 6)
				{
					$aProperty_Presets = $oProperty->Property_Presets->findAll();

					if (!$bTpl)
					{
						foreach ($aProperty_Presets as $oProperty_Preset)
						{
							$oProperty_Preset->clearEntities();

							$oProperty->addEntity($oProperty_Preset);
						}
					}
					else
					{
						count($aProperty_Presets) && $this->_aItem_Filter_Properties[$oProperty->id][1]['presets'] = $aProperty_Presets;
					}
				}

				if ($oProperty->type == 3)
				{
					$oProperty->limitListItems($aPropValuesInit);

					$aFilterCounts = Core_Array::get($aPropValsInit, 'count', array());

					foreach ($aFilterCounts as $list_item_id => $count)
					{
						$oProperty->addEntity(
							Core::factory('Core_Xml_Entity')
								->name('count')->value($count)->addAttribute('id', $list_item_id)
						);

						$this->_aItem_Filter_Properties[$oProperty->id][1]['count'] = array();
						$this->_aItem_Filter_Properties[$oProperty->id][1]['count'][$list_item_id] = $count;

						/*
						SELECT shop_filter_seos.*, t1.dataConditionsCount, COUNT(*) AS dataOriginalCount
						FROM shop_filter_seos
						JOIN (SELECT shop_filter_seo_properties.shop_filter_seo_id, COUNT(*) AS dataConditionsCount FROM shop_filter_seo_properties WHERE shop_filter_seo_properties.property_id = 1079 AND shop_filter_seo_properties.value = 2234) AS t1 ON shop_filter_seos.id = t1.shop_filter_seo_id
						JOIN shop_filter_seo_properties ON shop_filter_seo_properties.shop_filter_seo_id = shop_filter_seos.id
						WHERE shop_filter_seos.shop_id = 50 
							AND shop_filter_seos.shop_group_id = 2218 
							AND shop_filter_seos.shop_producer_id = 0 
							AND shop_filter_seos.active = 1 
							AND shop_filter_seos.deleted = 0 
						GROUP BY shop_filter_seos.id
						HAVING dataOriginalCount = 1
						ORDER BY dataOriginalCount DESC
						LIMIT 1
						*/

						$g = (int)$this->group;

						$oCore_QueryBuilder_Select = Core_QueryBuilder::select('shop_filter_seos.id', 'shop_filter_seos.path', array(Core_QueryBuilder::expression('COUNT(*)'), 'dataOriginalCount'))
							->from('shop_filter_seos')
							->join(array(Core_QueryBuilder::expression("(SELECT shop_filter_seo_properties.shop_filter_seo_id FROM shop_filter_seo_properties JOIN shop_filter_seos ON shop_filter_seos.id = shop_filter_seo_properties.shop_filter_seo_id AND shop_filter_seos.shop_group_id = {$g} WHERE shop_filter_seo_properties.property_id = {$oProperty->id} AND shop_filter_seo_properties.value = {$list_item_id})"), 't1'), 'shop_filter_seos.id', '=', 't1.shop_filter_seo_id')
							->join('shop_filter_seo_properties','shop_filter_seo_properties.shop_filter_seo_id','=','shop_filter_seos.id')
							->where('shop_filter_seos.shop_id','=',$oShop->id)
							->where('shop_filter_seos.shop_group_id','=', $g)
							->where('shop_filter_seos.shop_producer_id','=',0)
							->where('shop_filter_seos.active', '=', 1)
							->where('shop_filter_seos.deleted', '=', 0)
							->groupBy('shop_filter_seos.id')
							->having('dataOriginalCount','=',1)
							->limit(1)
						;

						$row = $oCore_QueryBuilder_Select->execute()->asAssoc()->current();

						if($row)
						{
							if (!$bTpl)
							{
								$oProperty->addEntity(
									Core::factory('Core_Xml_Entity')
										->name('shop_filter_seo')->value($list_item_id)->addAttribute('id', $row['id'])->addAttribute('path', $row['path'])
								);
							}

							$this->_aItem_Filter_Properties[$oProperty->id][1]['shop_filter_seo'][$list_item_id] = array($row['id'], $row['path']);
						}
					}

					if($this->_filter)
					{
						foreach ($aPropValuesInit as $list_item_id)
						{
							if(!in_array($list_item_id, $this->_aPropValuesFilter))
							{
								$oProperty->addEntity(
									Core::factory('Core_Xml_Entity')
										->name('disable')->value(1)->addAttribute('id', $list_item_id)
								);

								$this->_aItem_Filter_Properties[$oProperty->id][1]['disable'][$list_item_id] = 1;
							}
						}
					}
				}

				if (!$bTpl)
				{
					$oProperty->addEntity(
						Core::factory('Core_Xml_Entity')->name('prefix')->value($oShop_Item_Property->prefix)
					)
					->addEntity(
						Core::factory('Core_Xml_Entity')->name('filter')->value($oShop_Item_Property->filter)
					)
					->addEntity(
						Core::factory('Core_Xml_Entity')->name('show_in_group')->value($oShop_Item_Property->show_in_group)
					)
					->addEntity(
						Core::factory('Core_Xml_Entity')->name('show_in_item')->value($oShop_Item_Property->show_in_item)
					);

					$oShop_Item_Property->shop_measure_id && $oProperty->addEntity(
						$oShop_Item_Property->Shop_Measure
					);

					$oPropertyClone = clone $oProperty;
					$oPropertyClone->id = $oProperty->id;

					$Shop_Item_Properties->addEntity($oPropertyClone);
				}
				else
				{
					if ($oProperty->type == 3)
					{
						$oList_Items = $oProperty->List->List_Items;
						$oList_Items->queryBuilder()
							->where('list_items.active', '=', 1)
							->where('list_items.id', 'IN', $aPropValuesInit);
		
						$aList_Items = $oList_Items->findAll(FALSE);

						if($this->_filter)
						{
							usort($aList_Items, function($a, $b) {
								return strcmp(intval(in_array($b->id, $this->_aPropValuesFilter)), intval(in_array($a->id, $this->_aPropValuesFilter)));
							});
						}

						$this->_aItem_Filter_Properties[$oProperty->id][1]['list_items'] = $aList_Items;
					}

					$this->_aItem_Filter_Properties[$oProperty->id][1]['prefix'] = $oShop_Item_Property->prefix;
					$this->_aItem_Filter_Properties[$oProperty->id][1]['filter'] = $oShop_Item_Property->filter;
					$this->_aItem_Filter_Properties[$oProperty->id][1]['show_in_group'] = $oShop_Item_Property->show_in_group;
					$this->_aItem_Filter_Properties[$oProperty->id][1]['show_in_item'] = $oShop_Item_Property->show_in_item;
					$oShop_Item_Property->shop_measure_id && $this->_aItem_Filter_Properties[$oProperty->id][1]['shop_measure'] = $oShop_Item_Property->Shop_Measure;

					$this->_aItem_Filter_Properties[$oProperty->id][0] = $oProperty;
				}
			}
		}

		return $this;
	}

	public function getItemFilterProperties()
	{
		return $this->_aItem_Filter_Properties;
	}

	public function applyItemCondition($_Shop_Items = NULL)
	{
		return $this->_itemCondition($_Shop_Items);
	}

	protected function _itemCondition($_Shop_Items = NULL)
	{
		$_Shop_Items = is_null($_Shop_Items) ? $this->_Shop_Items : $_Shop_Items;
		// Товары
		if ($this->item)
		{
			$_Shop_Items
				->queryBuilder()
				->where('shop_items.id', '=', intval($this->item));
		}
		elseif (!is_null($this->tag))
		{
			if (Core::moduleIsActive('tag'))
			{
				$oTag = Core_Entity::factory('Tag')->getByPath($this->tag);

				if ($oTag)
				{
					$this->addEntity($oTag);

					$_Shop_Items
						->queryBuilder()
						->where('tag_shop_items.tag_id', '=', $oTag->id);

					if($this->filterModificationsChild)
					{
						$_Shop_Items
							->queryBuilder()
								->leftJoin('tag_shop_items', 'tag_shop_items.shop_item_id', '=', Core_QueryBuilder::expression('(IF (`shop_items`.`modification_id` = 0, `shop_items`.`id`, `shop_items`.`modification_id`))'), array(
									array('OR' => array('tag_shop_items.shop_item_id','=', 'shop_items.id'))
								));
					}
					else
					{
						$_Shop_Items
							->queryBuilder()
								->leftJoin('tag_shop_items', 'shop_items.id', '=', 'tag_shop_items.shop_item_id');
					}

					// В корне при фильтрации по меткам вывод идет из всех групп
					$this->group == 0 && $this->group = FALSE;
				}
			}
		}
		elseif (!is_null($this->producer) && $this->group == 0)
		{
			$_Shop_Items
				->queryBuilder()
				->where('shop_items.shop_producer_id', '=', $this->producer);
		}

		$this->_setItemsActivity_($_Shop_Items->queryBuilder());

		return $this;
	}

	protected function _setItemsActivity_(Core_QueryBuilder_Select $oCore_QueryBuilder_Select, $tableName = 'shop_items')
	{
		$this->itemsActivity = strtolower($this->itemsActivity);
		if ($this->itemsActivity != 'all')
		{
			$oCore_QueryBuilder_Select
				->where($tableName . '.active', '=', $this->itemsActivity == 'inactive' ? 0 : 1);
		}

		return $this;
	}

	protected function forbidSelectShortcuts($_Shop_Items = NULL)
	{
		$_Shop_Items = is_null($_Shop_Items) ? $this->_Shop_Items : $_Shop_Items;

		$_Shop_Items
			->queryBuilder()
			->where('shop_items.shortcut_id', '=', 0);

		return $this;
	}

	public function forbidSelectModifications($_Shop_Items = NULL)
	{
		$_Shop_Items = is_null($_Shop_Items) ? $this->_Shop_Items : $_Shop_Items;

		$_Shop_Items
			->queryBuilder()
			->where('shop_items.modification_id', '=', 0);

		return $this;
	}

	public function applyGroupCondition($_Shop_Items = NULL)
	{
		return $this->_groupCondition($_Shop_Items);
	}

	protected function _groupCondition($_Shop_Items = NULL)
	{
		if($this->parentItem)
		{
			parent::_groupCondition();
			return $this;
		}

		$_Shop_Items = is_null($_Shop_Items) ? $this->_Shop_Items : $_Shop_Items;

		$oShop = $this->getEntity();

		$aSubGroupsID = $this->fillShopGroup($this->group, $this->nestingLevel);

		$shop_group_id = (is_array($this->group) ? array_map('intval', $this->group) : intval($this->group));
		$this->_shop_group_id = array_merge($aSubGroupsID, (is_array($shop_group_id) ? $shop_group_id : array($shop_group_id)));

		$this->_shop_group_id = array_map('intval', $this->_shop_group_id);

		//$this->_createTemporaryTable($this->_shop_group_id, 'tmp_shop_groups');

		$_Shop_Items
			->queryBuilder()
			//->join('tmp_shop_groups', 'tmp_shop_groups.n', '=', 'shop_items.shop_group_id')
			->open()
			->where('shop_items.shop_group_id', 'IN', $this->_shop_group_id)
		;

		/*$this->_Shop_Items
			->queryBuilder()
			->open()
			->where('shop_items.shop_group_id', 'IN', $this->_shop_group_id);*/

		// Отключаем выбор ярлыков
		$this->filterShortcuts && $this->forbidSelectShortcuts($_Shop_Items);

		// Отключаем выбор модификаций
		!$this->_selectModifications && $this->forbidSelectModifications($_Shop_Items);

		// Вывод модификаций на одном уровне в списке товаров
		if (!$this->item && $this->modificationsList)
		{
			$oCore_QueryBuilder_Select_Modifications = Core_QueryBuilder::select('shop_items.id')
				->from('shop_items')
				->where('shop_items.shop_id', '=', $oShop->id)
				->where('shop_items.deleted', '=', 0)
				->where('shop_items.active', '=', 1)
				->where('shop_items.shop_group_id', is_array($this->_shop_group_id) ? 'IN' : '=', $this->_shop_group_id);

			// Стандартные ограничения для товаров
			$this->_applyItemConditionsQueryBuilder($oCore_QueryBuilder_Select_Modifications);

			Core_Event::notify('Shop_Controller_Show.onBeforeSelectModifications', $this, array($oCore_QueryBuilder_Select_Modifications));

			$_Shop_Items
				->queryBuilder()
				->setOr()
				->where('shop_items.shop_group_id', '=', 0)
				->where('shop_items.modification_id', 'IN', $oCore_QueryBuilder_Select_Modifications);

			// Совместное modificationsList + filterShortcuts
			if ($this->filterShortcuts)
			{
				$oCore_QueryBuilder_Select_Shortcuts_For_Modifications = Core_QueryBuilder::select('shop_items.shortcut_id')
					->from('shop_items')
					->where('shop_items.shop_id', '=', $oShop->id)
					->where('shop_items.deleted', '=', 0)
					->where('shop_items.active', '=', 1)
					->where('shop_items.shop_group_id', is_array($this->_shop_group_id) ? 'IN' : '=', $this->_shop_group_id)
					->where('shop_items.shortcut_id', '>', 0);

				$_Shop_Items
					->queryBuilder()
					->setOr()
					->where('shop_items.shop_group_id', '=', 0)
					->where('shop_items.modification_id', 'IN', $oCore_QueryBuilder_Select_Shortcuts_For_Modifications);
			}
		}

		if ($this->filterShortcuts)
		{
			$oCore_QueryBuilder_Select_Shortcuts = Core_QueryBuilder::select('shop_items.shortcut_id')
				->from('shop_items')
				->where('shop_items.deleted', '=', 0)
				->where('shop_items.active', '=', 1)
				->where('shop_items.shop_group_id', is_array($this->_shop_group_id) ? 'IN' : '=', $this->_shop_group_id)
				->where('shop_items.shortcut_id', '>', 0);

			// Стандартные ограничения для товаров
			$this->_applyItemConditionsQueryBuilder($oCore_QueryBuilder_Select_Shortcuts);

			$_Shop_Items
				->queryBuilder()
				->setOr()
				->where('shop_items.id', 'IN', $oCore_QueryBuilder_Select_Shortcuts);
		}

		$_Shop_Items
			->queryBuilder()
			->close();

		return $this;
	}

	protected $_addedWarehouse = array(
		'init' => FALSE,
		'show' => FALSE
	);

	public function addedWarehouse($_Shop_Items = NULL, $mode = NULL, $procces = 'show')
	{
		if (!Core_Array::get($this->_addedWarehouse, $procces, FALSE))
		{
			$this->_addedWarehouse[$procces] = TRUE;

			$_Shop_Items = is_null($_Shop_Items) ? $this->_Shop_Items : $_Shop_Items;

			$this->_applyWarehouseConditions($_Shop_Items, $mode);
		}

		return $this;
	}

	protected function _applyWarehouseConditions(Shop_Item_Model $oShop_Items, $mode = NULL)
	{
		$mode = is_null($mode) ? $this->warehouseMode : $mode;

		if (!$this->item)
		{
			if($mode == 'in-stock-modification' || $this->_dataInStock == 'in_stock_modification')
			{
				// Модификации и остатки на складах модификаций
				$oShop_Items
					->queryBuilder()
						->select(array(Core_QueryBuilder::expression('IF((COALESCE(SUM(shop_warehouse_items.count),0) + COALESCE(SUM(modifications_shop_warehouse_items.count),0)) > 0, 0, 1)'),'dataInStock'))
						->leftJoin('shop_warehouse_items', 'shop_warehouse_items.shop_item_id', '=', 'shop_items.id')
						->leftJoin(array('shop_items', 'modifications'), 'modifications.modification_id', '=', 'shop_items.id')
						->leftJoin(array('shop_warehouse_items', 'modifications_shop_warehouse_items'), 'modifications_shop_warehouse_items.shop_item_id', '=', 'modifications.id');
			}
			else
			{
				$oShop_Items
					->queryBuilder()
						->select(array(Core_QueryBuilder::expression('IF(COALESCE(SUM(shop_warehouse_items.count),0) > 0, 0, 1)'),'dataInStock'))
						->leftJoin('shop_warehouse_items', 'shop_warehouse_items.shop_item_id', '=', 'shop_items.id');
			}

			$oShop_Items
				->queryBuilder()
					->groupBy('shop_items.id');
		}

		switch ($mode)
		{
			case 'in-stock':
				$oShop_Items
					->queryBuilder()
					->having('SUM(shop_warehouse_items.count)', '>', 0);
			break;
			case 'in-stock-modification':
				$oShop_Items
					->queryBuilder()
					// Есть остатки на основном складе
					->havingOpen()
					->having('SUM(shop_warehouse_items.count)', '>', 0)
					// Или
					->setOr()
					// Есть остатки на складах у модификаций
					->having('SUM(modifications_shop_warehouse_items.count)', '>', 0)
					->havingClose();
			break;
		}

		return $this;
	}

	protected $_addedAbsolutePrice = array(
		'init' => FALSE,
		'show' => FALSE
	);

	public function addAbsolutePrice($shopItems = NULL, $procces = 'show')
	{
		if (!Core_Array::get($this->_addedAbsolutePrice, $procces, FALSE))
		{
			$this->_addedAbsolutePrice[$procces] = TRUE;

			$oQB = is_null($shopItems) ? $this->shopItems()->queryBuilder() : $shopItems->queryBuilder();

			$this->_applyAbsolutePrice($oQB);
		}

		return $this;
	}

	protected function _applyAbsolutePrice($oQB, $tableName = 'shop_items')
	{
		//$oShop = $this->getEntity();

		//$tableName = Core_DataBase::instance()->quoteTableName($tableName);

		$query_tax = 'IF(`shop_taxes`.`id` IS NOT NULL AND `shop_taxes`.`tax_is_included` = 0, (`shop_taxes`.`rate` / 100 * (`shop_items`.`price` * `shop_currencies`.`exchange_rate`)), 0)';

		$query_tax_mod = 'IF(`tmp_taxes`.`id` IS NOT NULL AND `tmp_taxes`.`tax_is_included` = 0, (`tmp_taxes`.`rate` / 100 * (`tmp`.`price` * `tmp_currencies`.`exchange_rate`)), 0)';

		if(count($this->_aDiscounts))
		{
			$query_currency_switch = "(`shop_items`.`price` * `shop_currencies`.`exchange_rate`) - IF(`shop_discounts`.`id` IS NOT NULL, IF(`shop_discounts`.`type` = 0, (`shop_items`.`price` * `shop_currencies`.`exchange_rate` * `shop_discounts`.`value` / 100), `shop_discounts`.`value`), 0) + {$query_tax}";

			$query_currency_switch_mod = "(`tmp`.`price` * `tmp_currencies`.`exchange_rate`) - IF(`tmp_discounts`.`id` IS NOT NULL, IF(`tmp_discounts`.`type` = 0, (`tmp`.`price` * `tmp_currencies`.`exchange_rate` * `tmp_discounts`.`value` / 100), `tmp_discounts`.`value`), 0) + {$query_tax_mod}";
		}
		else
		{
			$query_currency_switch = "(`shop_items`.`price` * `shop_currencies`.`exchange_rate`) + {$query_tax}";
			$query_currency_switch_mod = "(`tmp`.`price` * `tmp_currencies`.`exchange_rate`) + {$query_tax_mod}";
		}

		if($this->filterModificationsChild)
		{
			$query_currency_switch = "IF (shop_items.modification_id = 0 AND shop_items.price = 0 AND mods.id IS NOT NULL, `mods`.`abs_price`, {$query_currency_switch})";

			$oSubQueryBuilder = Core_QueryBuilder::select('tmp.id', array("({$query_currency_switch_mod})", 'abs_price'), 'tmp.modification_id')
				->from(array('shop_items', 'tmp'))
				->leftJoin(array('shop_taxes', 'tmp_taxes'), 'tmp_taxes.id', '=', 'tmp.shop_tax_id')
				->leftJoin(array('shop_currencies', 'tmp_currencies'), 'tmp_currencies.id', '=', 'tmp.shop_currency_id')
				->where('tmp.active', 1)
				->where('tmp.deleted', 0)
				->groupBy('tmp.modification_id')
				->having('abs_price', '>', 0)
				->orderBy('abs_price')
			;

			if(count($this->_aDiscounts))
			{
				$oSubQueryBuilder
					->leftJoin(array('shop_item_discounts', 'tmp_item_discounts'), 'tmp_item_discounts.shop_item_id', '=', 'tmp.id')
					->leftJoin(array('shop_discounts', 'tmp_discounts'), 'tmp_discounts.id', '=', 'tmp_item_discounts.shop_discount_id', array(
						array('AND' => array('tmp_discounts.id', 'IN', $this->_aDiscounts))
					));
			}

			$oQB
				->leftJoin(array($oSubQueryBuilder, 'mods'), 'mods.modification_id', '=', 'shop_items.id');
		}

		$oQB
			->select(array(Core_QueryBuilder::expression($query_currency_switch), 'absolute_price'))
			->leftJoin('shop_taxes', 'shop_taxes.id', '=', 'shop_items.shop_tax_id')
			->leftJoin('shop_currencies', 'shop_currencies.id', '=', 'shop_items.shop_currency_id')
			->groupBy('shop_items.id');

		if(count($this->_aDiscounts))
		{
			$oQB
				->leftJoin('shop_item_discounts', 'shop_items.id', '=', 'shop_item_discounts.shop_item_id')
				->leftJoin('shop_discounts', 'shop_item_discounts.shop_discount_id', '=', 'shop_discounts.id', array(
					array('AND ' => array('shop_discounts.id', 'IN', $this->_aDiscounts))
				));
		}

		return $oQB;
	}

	public function filterIsUsed()
	{
		return $this->_filter;
	}

	protected function _basicFilter()
	{
		// Filter by properties
		if (count($this->_aFilterProperties))
		{
			$aTableNames = array();

			$this->shopItemsFilter()->queryBuilder()
				->leftJoin('shop_item_properties', 'shop_items.shop_id', '=', 'shop_item_properties.shop_id')
				->setAnd()
				->open();

			$havingCount = 0;

			foreach ($this->_aFilterProperties as $iPropertyId => $aTmpProperties)
			{
				foreach ($aTmpProperties as $aTmpProperty)
				{
					list($oProperty, $condition, $aPropertyValues) = $aTmpProperty;

					$tableName = $oProperty->createNewValue(0)->getTableName();

					!in_array($tableName, $aTableNames) && $aTableNames[] = $tableName;

					$this->shopItemsFilter()->queryBuilder()
						->where('shop_item_properties.property_id', '=', $oProperty->id);

					// Для строк фильтр LIKE %...%
					if ($oProperty->type == 1)
					{
						foreach ($aPropertyValues as $propertyValue)
						{
							$this->shopItemsFilter()->queryBuilder()
								->where($tableName . '.value', 'LIKE', "%{$propertyValue}%");
						}
					}
					elseif ($oProperty->type == 20)
					{
						foreach ($aPropertyValues as $propertyValue)
						{
							$this->shopItemsFilter()->queryBuilder()
								->open()
									->where(Core_QueryBuilder::expression($propertyValue), '>=', Core_QueryBuilder::expression("`{$tableName}`.`value`"))
									->setOr()
									->where("{$tableName}.value", '=', 0)
								->close()
								->setAnd()
								->open()
									->where(Core_QueryBuilder::expression($propertyValue), '<=', Core_QueryBuilder::expression("`{$tableName}`.`max`"))
									->setOr()
									->where("{$tableName}.max", '=', 0)
								->close();
						}
					}
					else
					{
						// 7 - Checkbox
						$oProperty->type == 7 && $aPropertyValues[0] != '' && $aPropertyValues = array(1);

						// 7 - Checkbox, 3 - List
						$bCheckUnset = !$this->filterStrictMode
							&& $oProperty->type != 7
							&& $oProperty->type != 3;
						
						$bCheckUnset && $this->shopItemsFilter()->queryBuilder()->open();

						$this->shopItemsFilter()->queryBuilder()
							->where(
								$tableName . '.value',
								count($aPropertyValues) == 1 ? $condition : 'IN',
								count($aPropertyValues) == 1 ? $aPropertyValues[0] : $aPropertyValues
							);

						$bCheckUnset && $this->shopItemsFilter()->queryBuilder()
							->setOr()
							->where($tableName . '.value', 'IS', NULL)
							->close();
					}

					// Между значениями значение по AND (например, значение => 10 и значение <= 99)
					/*if(count($aTmpProperties) > 1)
					{
						$this->shopItemsFilter()->queryBuilder()->setOr();
					}
					else
					{*/
						$this->shopItemsFilter()->queryBuilder()->setAnd();
					//}
					

					$this->_addFilterPropertyToXml($oProperty, $condition, $aPropertyValues);
				}

				// при смене свойства сравнение через OR
				$this->shopItemsFilter()->queryBuilder()->setOr();

				$havingCount++;

				//count($aTmpProperties) > 1 && $havingCount += (count($aTmpProperties) - 1);
			}

			$this->shopItemsFilter()->queryBuilder()
				->close()
				->groupBy('shop_items.id');

			foreach ($aTableNames as $tableName)
			{
				$this->shopItemsFilter()->queryBuilder()
					->leftJoin($tableName, 'shop_items.id', '=', $tableName . '.entity_id',
						array(
							array('AND' => array('shop_item_properties.property_id', '=', Core_QueryBuilder::expression($tableName . '.property_id')))
						)
					);
			}

			//$havingCount = count($this->_aFilterProperties);

			$havingCount > 1
				&& $this->shopItemsFilter()->queryBuilder()
						->having(Core_Querybuilder::expression('COUNT(DISTINCT `shop_item_properties`.`property_id`)'), '=', $havingCount);

			// при фильтрации по одному тому же доп. свойству, но разные значения для одного товара
			//$havingCount > 1
			//	&& $this->shopItemsFilter()->queryBuilder()
			//			->having(Core_Querybuilder::expression('COUNT(`shop_item_properties`.`property_id`)'), '=', $havingCount);
		}

		// Filter by prices
		if (count($this->_aFilterPrices))
		{
			$this->addAbsolutePrice($this->shopItemsFilter(), 'init');

			foreach ($this->_aFilterPrices as $aTmpPrice)
			{
				list($condition, $value) = $aTmpPrice;

				$this->shopItemsFilter()->queryBuilder()->having('absolute_price', $condition, $value);

				$this->_addFilterPriceToXml($condition, $value, 'price');
			}
		}

		if (count($this->_aFilters))
		{
			foreach ($this->_aFilters as $key => $aTmp)
			{
				switch ($key)
				{
					case 'producer_id':
					case 'seller_id':
						$this->shopItemsFilter()->queryBuilder()->where('shop_items.shop_'.$key, $aTmp[0], $aTmp[1]);

						$this->_addFilterToXml($aTmp[0], $aTmp[1], $key);
						break;
					case 'in_stock':
					case 'in_stock_modification':

						$this->addedWarehouse($this->shopItemsFilter(), str_replace('_', '-', $key), 'init');

						$this->_addFilterToXml($key, $aTmp[1]);
						break;
					case 'in_discount':
						if(count($this->_aDiscounts))
						{
							$this->addAbsolutePrice($this->shopItemsFilter(), 'init');
							$this->shopItemsFilter()
								->queryBuilder()
									->where('shop_discounts.id', 'IS NOT', NULL);
							$this->_addFilterToXml($key, $aTmp[1]);
						}
						break;
					case 'weight':
					case 'length':
					case 'width':
					case 'height':

						foreach ($aTmp as $value)
						{
							$this->shopItemsFilter()->queryBuilder()->where('shop_items.'.$key, $value[0], $value[1]);

							$this->_addFilterToXml($value[0], $value[1], $key);
						}
						
						break;
				}
			}
		}

		return $this;
	}

	protected function _addFilterPropertyToXml($oProperty, $condition, $aPropertyValues)
	{
		$bTpl = $this->_mode == 'tpl';

		switch ($condition)
		{
			case '>=':
				$xmlName = 'property_' . $oProperty->id . '_from';
			break;
			case '<=':
				$xmlName = 'property_' . $oProperty->id . '_to';
			break;
			default:
				$xmlName = 'property_' . $oProperty->id;
		}

		foreach ($aPropertyValues as $propertyValue)
		{
			switch ($oProperty->type)
			{
				case 8: // date
					$propertyValue = $propertyValue == '0000-00-00 00:00:00'
						? ''
						: Core_Date::sql2date($propertyValue);
				break;
				case 9: // datetime
					$propertyValue = $propertyValue == '0000-00-00 00:00:00'
						? ''
						: Core_Date::sql2datetime($propertyValue);
				break;
			}

			$this->addEntity(
				Core::factory('Core_Xml_Entity')
					->addAttribute('condition', $condition)
					->name($xmlName)
					->value($propertyValue)
			);

			$this->addEntity(
				Core::factory('Core_Xml_Entity')
					->name($xmlName . "_{$propertyValue}")
					->value($propertyValue)
			);
		}

		return $this;
	}

	protected function _addFilterToXml($condition, $value, $key = NULL)
	{
		switch ($condition)
		{
			case 'IN':
				$xmlName = $key;
			break;
			case '>=':
				$xmlName = $key.'_from';
			break;
			case '<=':
				$xmlName = $key.'_to';
			break;
			case 'in_stock':
			case 'in_stock_modification':
			case 'in_discount':
				$xmlName = $condition;
				break;
		}

		!is_array($value) && $value = array($value);

		foreach ($value as $val)
		{
			$this->addEntity(
				Core::factory('Core_Xml_Entity')
					->name($xmlName)
					->value($val)
					->addAttribute('condition', $condition)
			);

			$this->addEntity(
				Core::factory('Core_Xml_Entity')
					->name($xmlName . "_{$val}")
					->value($val)
			);
		}

		return $this;
	}

	protected $_noClearOrderBy = FALSE;

	public function noClearOrderBy($bool = FALSE)
	{
		$this->_noClearOrderBy = $bool;
		return $this;
	}

	protected $_dataInStock;

	public function orderBy($column, $direction = 'ASC')
	{
		switch ($column)
		{
			case 'price':
			case 'absolute_price':
				$this->addAbsolutePrice();

				$column = 'absolute_price';
				break;
			case 'in_stock':
			case 'in_stock_modification':
				$this->_dataInStock = $column;

				$this->addedWarehouse();

				$column = 'dataInStock';
				break;
		}

		!$this->_noClearOrderBy && $this->shopItems()->queryBuilder()->clearOrderBy();

		if(strpos($column, 'property_') !== FALSE)
		{
			$aProp = explode('_', $column);

			if(isset($aProp[1]) && intval($aProp[1]))
			{
				$oProperty = Core_Entity::factory('Property', intval($aProp[1]));

				$tableName = $oProperty->createNewValue(0)->getTableName();

				$this
					->shopItems()
						->queryBuilder()
							->leftJoin(array($tableName, $column), "{$column}.entity_id", '=', 'shop_items.id', array(
								array('AND' => array("{$column}.property_id",'=', $oProperty->id))
							))
							->orderBy("{$column}.value", $direction);
			}
		}
		else
		{
			$this->shopItems()->queryBuilder()->orderBy($column, $direction);
		}

		$this->addCacheSignature('orderBy=' . $column . $direction);

		return $this;
	}

	public function fillShopGroup($iShopGroupParentId = 0, $iMaxlevel = -1, $iLevel = 0)
	{
		$iShopGroupParentId = intval($iShopGroupParentId);
		$iMaxlevel = intval($iMaxlevel);
		$iLevel = intval($iLevel);

		if ($iMaxlevel >= 0 && $iLevel >= $iMaxlevel)
		{
			return array();
		}

		if ($iLevel == 0)
		{
			$oShop = $this->getEntity();

			$oCore_QueryBuilder_Select = Core_QueryBuilder::select(array(Core_QueryBuilder::expression("IF(shop_groups.shortcut_id, shop_groups.shortcut_id, shop_groups.id)"), 'id'), 'shop_groups.parent_id')
				->from('shop_groups')
				->where('shop_groups.shop_id', '=', $oShop->id)
				->where('shop_groups.siteuser_group_id', 'IN', $this->_aSiteuserGroups)
				->where('shop_groups.deleted', '=', 0);

			$this->groupsActivity = strtolower($this->groupsActivity);

			if ($this->groupsActivity != 'all')
			{
				$oCore_QueryBuilder_Select
					//->where('shop_groups.shortcut_id', '=', 0)
					->where('shop_groups.active', '=', $this->groupsActivity == 'inactive' ? 0 : 1);
			}

			$aTmp = $oCore_QueryBuilder_Select->execute()->asAssoc()->result();

			foreach ($aTmp as $aGroup)
			{
				$this->_aGroupTree[$aGroup['parent_id']][] = $aGroup;
			}
		}

		$aReturn = array();

		if (isset($this->_aGroupTree[$iShopGroupParentId]))
		{
			foreach ($this->_aGroupTree[$iShopGroupParentId] as $childrenGroup)
			{
				$aReturn[] = $childrenGroup['id'];
				$aReturn = array_merge($aReturn, $this->fillShopGroup($childrenGroup['id'], $iMaxlevel, $iLevel + 1));
			}
		}

		//$iLevel == 0 && $this->_aGroupTree = array();

		return $aReturn;
	}

	public function getAbsolutePricesInit()
	{
		return $this->_aAbsolutePricesInit;
	}

	public function getAbsolutePrices()
	{
		return array('init' => $this->_aAbsolutePricesInit, 'filter' => $this->_aAbsolutePricesFilter);
	}

	public function addMinMaxPrice()
	{
		$bAjax = in_array($this->itemsPropertiesListFilter, array('json','ajax'));

		if($bAjax)
			return $this;

		if (count($this->_aAbsolutePricesInit))
		{
			$this->addEntity(
				Core::factory('Core_Xml_Entity')
					->name('min_price_init')
					->value(
						floor(min($this->_aAbsolutePricesInit))
					)
			)->addEntity(
				Core::factory('Core_Xml_Entity')
					->name('max_price_init')
					->value(
						ceil(max($this->_aAbsolutePricesInit))
					)
			);
		}

		if (count($this->_aAbsolutePricesFilter))
		{
			$this->addEntity(
				Core::factory('Core_Xml_Entity')
					->name('min_price_filter')
					->value(
						floor(min($this->_aAbsolutePricesFilter))
					)
			)->addEntity(
				Core::factory('Core_Xml_Entity')
					->name('max_price_filter')
					->value(
						ceil(max($this->_aAbsolutePricesFilter))
					)
			);
		}

		return $this;
	}

	protected $_aShop_Producers = array();

	public function getShopProducers()
	{
		return $this->_aShop_Producers;
	}

	public function getProducerIDs()
	{
		return array('init' => $this->_aProducer_IDs_Init, 'filter' => $this->_aProducer_IDs_Filter);
	}

	public function addProducers()
	{
		$oShop = $this->getEntity();

		$bTpl = $this->_mode == 'tpl';
		$bAjax = in_array($this->itemsPropertiesListFilter, array('json','ajax'));

		$aProd = array(-1);

		$aProducer_IDs = (!$bAjax || !$this->_filter) ? $this->_aProducer_IDs_Init : $this->_aProducer_IDs_Filter;

		if(!count($aProducer_IDs))
			return $this;

		foreach ($aProducer_IDs as $producer_id => $array)
		{
			$aProd[] = $producer_id;
		}

		$oShop_Producers = $oShop->Shop_Producers;

		$oShop_Producers->queryBuilder()
			->select('shop_producers.*')
			->distinct()
			->where('shop_producers.active', '=', 1)
			->where('shop_producers.id', 'IN', $aProd);

		$this->_aShop_Producers = $oShop_Producers->findAll();

		if($bAjax)
		{
			foreach ($this->_aShop_Producers as $oShop_Producer)
			{
				$this->_ajax['filter_available']['producer_id'][] = $oShop_Producer->id;
			}

			return $this;
		}

		if (!$bTpl)
		{
			// XML-сущность, к которой будут добавляться производители
			$oProducersXmlEntity = Core::factory('Core_Xml_Entity')->name('producers');

			$this->addEntity($oProducersXmlEntity);

			foreach ($this->_aShop_Producers as $oShop_Producer)
			{
				$oShop_Producer->clearEntities();

				if(isset($aProducer_IDs[$oShop_Producer->id]))
				{
					$oShop_Producer->addEntity(
						Core::factory('Core_Xml_Entity')
							->name('count')
							->value(count(Core_Array::get($aProducer_IDs, $oShop_Producer->id, array())))
					);
				}

				if($this->_filter && !isset($this->_aProducer_IDs_Filter[$oShop_Producer->id]))
				{
					$oShop_Producer->addEntity(
						Core::factory('Core_Xml_Entity')
							->name('disable')->value(1)
					);
				}

				$oShop_Producer->addEntity(
					Core::factory('Core_Xml_Entity')
						->name('sortuse')->value(intval(isset($this->_aProducer_IDs_Filter[$oShop_Producer->id])))
				);
				
				$oProducersXmlEntity->addEntity($oShop_Producer);
			}
		}
		else
		{
			usort($this->_aShop_Producers, function($a, $b) {
				return strcmp(intval(isset($this->_aProducer_IDs_Filter[$b->id])), intval(isset($this->_aProducer_IDs_Filter[$a->id])));
			});
		}

		return $this;
	}

	public function addSellers()
	{
		$oShop = $this->getEntity();

		$bAjax = in_array($this->itemsPropertiesListFilter, array('json','ajax'));

		$aSell = array();

		$aSeller_IDs = (!$bAjax || !$this->_filter) ? $this->_aSeller_IDs_Init : $this->_aSeller_IDs_Filter;

		if(!count($aSeller_IDs))
			return $this;

		foreach ($aSeller_IDs as $seller_id => $array)
		{
			$aSell[] = $seller_id;
		}

		$oShop_Sellers = $oShop->Shop_Sellers;

		$oShop_Sellers->queryBuilder()
			->select('shop_sellers.*')
			->distinct()
			->where('shop_sellers.id', 'IN', $aSell);

		$aShop_Sellers = $oShop_Sellers->findAll();

		if($bAjax)
		{
			foreach ($aShop_Sellers as $oShop_Seller)
			{
				$this->_ajax['filter_available']['seller_id'][] = $oShop_Seller->id;
			}

			return $this;
		}

		// XML-сущность, к которой будут добавляться производители
		$oSellersXmlEntity = Core::factory('Core_Xml_Entity')->name('sellers');

		$this->addEntity($oProducersXmlEntity);

		foreach ($aShop_Sellers as $oShop_Seller)
		{
			$oShop_Seller->clearEntities();

			if(isset($aSeller_IDs[$oShop_Seller->id]))
			{
				$oShop_Seller->addEntity(
					Core::factory('Core_Xml_Entity')
						->name('count')
						->value(count(Core_Array::get($aSeller_IDs, $oShop_Seller->id, array())))
				);
			}

			if($this->_filter && !isset($this->_aSeller_IDs_Filter[$oShop_Seller->id]))
			{
				$oShop_Producer->addEntity(
					Core::factory('Core_Xml_Entity')
						->name('disable')->value(1)
				);
			}
			
			$oSellersXmlEntity->addEntity($oShop_Seller);
		}

		return $this;
	}

	public function getMinMaxMainProp()
	{
		return array('init' => $this->_aMainProps_Init, 'filter' => $this->_aMainProps_Filter);
	}

	public function addMinMaxMainProp()
	{
		$bAjax = in_array($this->itemsPropertiesListFilter, array('json','ajax'));

		if($bAjax)
			return $this;

		foreach ($this->_aMainProps_Init as $key => $array)
		{
			if(!count($array))
				continue;

			$this->addEntity(
				Core::factory('Core_Xml_Entity')
					->name("min_{$key}_init")
					->value(
						floor(min($array))
					)
			)->addEntity(
				Core::factory('Core_Xml_Entity')
					->name("max_{$key}_init")
					->value(
						ceil(max($array))
					)
			);
		}

		foreach ($this->_aMainProps_Filter as $key => $array)
		{
			if(!count($array))
				continue;
			
			$this->addEntity(
				Core::factory('Core_Xml_Entity')
					->name("min_{$key}_init")
					->value(
						floor(min($array))
					)
			)->addEntity(
				Core::factory('Core_Xml_Entity')
					->name("max_{$key}_init")
					->value(
						ceil(max($array))
					)
			);
		}

		return $this;
	}

	protected $_title;
	protected $_H1;

	protected $_seoProducerTitle = NULL;
	protected $_seoProducerDescription = NULL;
	protected $_seoProducerKeywords = NULL;

	protected $_seoFilterTitle = NULL;
	protected $_seoFilterDescription = NULL;
	protected $_seoFilterKeywords = NULL;

	public function getTitle()
	{
		return $this->_title;
	}

	public function getH1()
	{
		return $this->_H1;
	}

	public function parseUrl()
	{
		Core_Event::notify('Shop_Controller_Show.onBeforeParseUrl', $this);

		$oShop = $this->getEntity();

		// Group: set shop's SEO templates
		$oShop->seo_group_title_template != ''
			&& $this->_seoGroupTitle = $oShop->seo_group_title_template;
		$oShop->seo_group_description_template != ''
			&& $this->_seoGroupDescription = $oShop->seo_group_description_template;
		$oShop->seo_group_keywords_template != ''
			&& $this->_seoGroupKeywords = $oShop->seo_group_keywords_template;
		$oShop->seo_group_h1_template != ''
			&& $this->_seoGroupH1 = $oShop->seo_group_h1_template;

		$oShop->seo_producer_title_template != ''
			&& $this->_seoProducerTitle = $oShop->seo_producer_title_template;
		$oShop->seo_producer_description_template != ''
			&& $this->_seoProducerDescription = $oShop->seo_producer_description_template;
		$oShop->seo_producer_keywords_template != ''
			&& $this->_seoProducerKeywords = $oShop->seo_producer_keywords_template;
		$oShop->seo_item_h1_template != ''
			&& $this->_seoItemH1 = $oShop->seo_item_h1_template;

		$oShop->seo_filter_title_template != ''
			&& $this->_seoFilterTitle = $oShop->seo_filter_title_template;
		$oShop->seo_filter_description_template != ''
			&& $this->_seoFilterDescription = $oShop->seo_filter_description_template;
		$oShop->seo_filter_keywords_template != ''
			&& $this->_seoFilterKeywords = $oShop->seo_filter_keywords_template;

		// Item: set shop's SEO templates
		$oShop->seo_item_title_template != ''
			&& $this->_seoItemTitle = $oShop->seo_item_title_template;
		$oShop->seo_item_description_template != ''
			&& $this->_seoItemDescription = $oShop->seo_item_description_template;
		$oShop->seo_item_keywords_template != ''
			&& $this->_seoItemKeywords = $oShop->seo_item_keywords_template;

		$Core_Router_Route = new Core_Router_Route($this->pattern, $this->patternExpressions);
		$this->patternParams = $matches = $Core_Router_Route->applyPattern(Core::$url['path']);

		if (isset($matches['page']) && is_numeric($matches['page']))
		{
			if ($matches['page'] > 1)
			{
				$this->page($matches['page'] - 1)
					->offset($this->limit * $this->page);
			}
			else
			{
				return $this->error404();
			}
		}

		if (isset($matches['tag']) && $matches['tag'] != '' && Core::moduleIsActive('tag'))
		{
			$this->tag($matches['tag']);

			$this->_oTag = Core_Entity::factory('Tag')->getByPath($this->tag);
			if (is_null($this->_oTag))
			{
				return $this->error404();
			}
		}

		if (isset($matches['producer']) && $matches['producer'] != '')
		{
			return $this->error404();
		}

		// Cookie для аффилиат-программы
		if (isset($matches['user']))
		{
			setcookie('affiliate_name', $matches['user'], time() + 31536000, '/');
		}

		$path = isset($matches['path'])
			? Core_Str::ltrimUri($matches['path'])
			: NULL;

		$oShop_Filter_Seo = NULL;

		$this->group = $this->filterseo = 0;

		$aConfig = Core::$config->get('asmp_filter_config');
		$aConfig = Core_Array::get($aConfig, $oShop->site_id, $aConfig);

		if ($path != '')
		{
			$oProperty = NULL;
			$aPropertyValuesToSet = array();

			$step = 'group';
			$aPath = explode('/', $path);
			$iPathCount = count($aPath);

			$iCustomItemPath = FALSE;

			$iCustomUrl = isset($aConfig['custom_url']) && $aConfig['custom_url'] == 1;

			if($iCustomUrl)
			{
				$custom_path = Core_Array::get($aConfig, 'custom_path','');
				$custom_path = Core_Str::trimUri($custom_path);

				$aСustomPath = explode('/', $custom_path);
				$aСustomPath = array_filter($aСustomPath);

				$iСustomPathCount = count($aСustomPath);

				$iCoincidence = 0;

				foreach ($aСustomPath as $key => $sСustomPath)
				{
					if(isset($aPath[$key]) && $sСustomPath == $aPath[$key])
					{
						unset($aPath[$key]);
						$iCoincidence++;
					}
				}

				if($iСustomPathCount && $iCoincidence == $iСustomPathCount)
				{
					$iCustomItemPath = TRUE;
					$step = 'item';
				}
			}

			foreach ($aPath as $key => $sPath)
			{
				// Attempt to receive Shop_Group
				switch ($step)
				{
					case 'group':

						$oShop_Groups = $oShop->Shop_Groups;

						$this->groupsActivity = strtolower($this->groupsActivity);
						if ($this->groupsActivity != 'all')
						{
							$oShop_Groups
								->queryBuilder()
								->where('shortcut_id', '=', 0)
								->where('active', '=', $this->groupsActivity == 'inactive' ? 0 : 1);
						}

						$oShop_Group = $oShop_Groups->getByParentIdAndPath($this->group, $sPath);

						if (!is_null($oShop_Group))
						{
							if (in_array($oShop_Group->getSiteuserGroupId(), $this->_aSiteuserGroups))
							{
								$this->group = $oShop_Group->id;

								// Group: set shop's SEO templates
								$oShop_Group->seo_group_title_template != ''
									&& $this->_seoGroupTitle = $oShop_Group->seo_group_title_template;
								$oShop_Group->seo_group_description_template != ''
									&& $this->_seoGroupDescription = $oShop_Group->seo_group_description_template;
								$oShop_Group->seo_group_keywords_template != ''
									&& $this->_seoGroupKeywords = $oShop_Group->seo_group_keywords_template;
								$oShop_Group->seo_group_h1_template != ''
									&& $this->_seoGroupH1 = $oShop_Group->seo_group_h1_template;

								// Item: set shop's SEO templates
								$oShop_Group->seo_item_title_template != ''
									&& $this->_seoItemTitle = $oShop_Group->seo_item_title_template;
								$oShop_Group->seo_item_description_template != ''
									&& $this->_seoItemDescription = $oShop_Group->seo_item_description_template;
								$oShop_Group->seo_item_keywords_template != ''
									&& $this->_seoItemKeywords = $oShop_Group->seo_item_keywords_template;
								$oShop_Group->seo_group_h1_template != ''
									&& $this->_seoGroupH1 = $oShop_Group->seo_group_h1_template;
							}
							else
							{
								return $this->error403();
							}

							break;
						}
						else
						{
							$step = 'producer';
						}
					case 'producer':

						$oShop_Producer = $oShop->Shop_Producers;

						$oShop_Producer
							->queryBuilder()
								->select('shop_producers.*')
								->where('shop_producers.active', '=', 1);

						$oShop_Producer = $oShop_Producer->getByPath($sPath);

						$step = 'filter';

						if (!is_null($oShop_Producer))
						{
							$this->producer = $oShop_Producer->id;
							$this->addFilter('producer_id', 'IN', $oShop_Producer->id);
							$this->_filter = TRUE;

							$oShop_Filter_Seos = $oShop->Shop_Filter_Seos;

							$oShop_Filter_Seos
								->queryBuilder()
									->where('shop_group_id','=', (int)$this->group)
									->where('shop_producer_id','=',$this->producer)
									->where('active','=',1)
									->limit(1);

							$aShop_Filter_Seos = $oShop_Filter_Seos->findAll();

							if(isset($aShop_Filter_Seos[0]))
							{
								$oShop_Filter_Seo = $aShop_Filter_Seos[0];
							}

							break;
						}
					case 'filter':

						$step = 'item';

						$oShop_Filter_Seos = $oShop->Shop_Filter_Seos;

						$oShop_Filter_Seos
							->queryBuilder()
								->where('shop_group_id','=', (int)$this->group)
								->where('path','=',$sPath)
								->where('shop_producer_id','=',0)
								->where('active','=',1)
								->limit(1);

						$aShop_Filter_Seos = $oShop_Filter_Seos->findAll();

						if(isset($aShop_Filter_Seos[0]))
						{
							$break = FALSE;
							
							$step = 'nothing';
							
							$oShop_Filter_Seo = $aShop_Filter_Seos[0];
							$this->filterseo = $oShop_Filter_Seo->id;

							$aShop_Filter_Seo_Properties = $oShop_Filter_Seo->Shop_Filter_Seo_Properties->findAll();

							/*if(Core_Auth::logged())
							{
								echo("<pre>");
								print_r(count($aShop_Filter_Seo_Properties));
								echo("</pre>");
							}*/

							if(count($aShop_Filter_Seo_Properties))
							{
								$this->_filter = TRUE;

								$aValues = array();

								foreach ($aShop_Filter_Seo_Properties as $oShop_Filter_Seo_Property)
								{
									$oProperty = $oShop_Filter_Seo_Property->Property;

									if($oProperty->Shop_Item_Property->filter == 6)
									{
										$this
											->addFilter('property', $oProperty->id, '>=', $oShop_Filter_Seo_Property->value)
											->addFilter('property', $oProperty->id, '<=', $oShop_Filter_Seo_Property->value_to)
										;
									}
									else
									{
										$aValues[$oProperty->id][] = $oShop_Filter_Seo_Property->value;
									}
								}

								foreach ($aValues as $property_id => $arr)
								{
									$cntVal = count($arr);

									$this
										->addFilter('property', $property_id, ($cntVal > 1 ? 'IN' : '='), $cntVal > 1 ? $arr : $arr[0]);
								}

								$break = TRUE;
							}
							elseif($sPath == 'discount')
							{
								$this->addFilter('in_discount', '=', 1);
								$this->_filter = TRUE;

								$break = TRUE;
							}

							if($oShop_Filter_Seo->price_from > 0 || $oShop_Filter_Seo->price_to > 0)
							{
								$oShop_Filter_Seo->price_from && $this->addFilter('price', '>=', $oShop_Filter_Seo->price_from);
								$oShop_Filter_Seo->price_to && $this->addFilter('price', '<=', $oShop_Filter_Seo->price_to);
								$this->_filter = TRUE;

								$break = TRUE;
							}

							if($break)
								break;
						}
	
					case 'item':

						// Attempt to receive Shop_Item
						$oShop_Items = $oShop->Shop_Items;

						$this->itemsActivity = strtolower($this->itemsActivity);
						if ($this->itemsActivity != 'all')
						{
							$oShop_Items
								->queryBuilder()
								->where('shop_items.active', '=', $this->itemsActivity == 'inactive' ? 0 : 1);
						}

						$this->_applyItemConditions($oShop_Items);
						$this->warehouseMode !='all' && $this->_applyWarehouseConditions($oShop_Items);

						//$this->forbidSelectModifications();
						$oShop_Items->queryBuilder()->where('shop_items.modification_id', '=', 0);

						$oShop_Item = NULL;

						if($iCustomUrl)
						{
							if($iCustomItemPath || (!$iСustomPathCount && $iPathCount == 1))
							{
								$oShop_Items
									->queryBuilder()
										->where('shop_items.shortcut_id', '=', 0);

								$oShop_Item = $oShop_Items->getByPath($sPath);

								if(!is_null($oShop_Item))
								{
									$isActive = TRUE;

									$oTmpItem = $oShop_Item;

									if ($oTmpItem->shop_group_id)
									{
										$oTmpGroup = $oTmpItem->Shop_Group;

										do {
											if (!$oTmpGroup->active)
											{
												$isActive = FALSE;
											}
										} while ($oTmpGroup = $oTmpGroup->getParent());
									}

									!$isActive && $oShop_Item = NULL;
								}
							}
						}
						else
						{
							$oShop_Item = $oShop_Items->getByGroupIdAndPath($this->group, $sPath);
						}
						
						$step = 'modification';

						if (!is_null($oShop_Item))
						{
							if (in_array($oShop_Item->getSiteuserGroupId(), $this->_aSiteuserGroups))
							{
								$this->group = $oShop_Item->shop_group_id;
								$this->item = $oShop_Item->id;

								break;
							}
							else
							{
								return $this->error403();
							}
						}

					case 'modification':
						// Товар был уже определен, по пути ищем модификацию
						if ($this->item)
						{
							$oShop_Modification_Items = $oShop->Shop_Items;
							$oShop_Modification_Items
								->queryBuilder()
								->where('active', '=', 1)
								->where('shop_items.modification_id', '=', $this->item);

							$oShop_Modification_Item = $oShop_Modification_Items->getByGroupIdAndPath(0, $sPath);

							$step = 'nothing';

							if (!is_null($oShop_Modification_Item))
							{
								// Родительский товар для модификации
								$this->parentItem = $this->item;

								// Модификация в основной товар
								$this->item = $oShop_Modification_Item->id;

								break;
							}
							else
							{
								$this->group = FALSE;
								$this->item = FALSE;
								$this->filterseo = FALSE;
								return $this->error404();
							}
						}
						else
						{
							$this->group = FALSE;
							$this->filterseo = FALSE;
							return $this->error404();
						}
					break;
					case 'finish':
						// Nothing to do
					break;
					default:
						$this->group = FALSE;
						$this->item = FALSE;
						$this->filterseo = FALSE;
						return $this->error404();
				}
			}
		}
		elseif (is_null($path))
		{
			return $this->error404();
		}

		// Ограничение на список товаров
		//!$this->item && is_null($this->tag) && $this->forbidSelectModifications();
		!$this->item && is_null($this->tag) && $this->_selectModifications = FALSE;

		$seo_title = $seo_description = $seo_keywords = NULL;

		// Apply SEO templates
		if ($this->item)
		{
			$oShop_Item = Core_Entity::factory('Shop_Item', $this->item);

			$oCore_Meta = new Core_Meta();
			$oCore_Meta
				->addObject('shop', $oShop)
				->addObject('group', $oShop_Item->Shop_Group)
				->addObject('item', $oShop_Item)
				->addObject('this', $this);

			// Title
			if ($oShop_Item->seo_title != '')
			{
				$seo_title = $oShop_Item->seo_title;
			}
			elseif ($this->_seoItemTitle != '')
			{
				$seo_title = $oCore_Meta->apply($this->_seoItemTitle);
			}
			else
			{
				$seo_title = $oShop_Item->name;
			}

			// Description
			if ($oShop_Item->seo_description != '')
			{
				$seo_description = $oShop_Item->seo_description;
			}
			elseif ($this->_seoItemDescription != '')
			{
				$seo_description = $oCore_Meta->apply($this->_seoItemDescription);
			}
			else
			{
				$seo_description = $oShop_Item->name;
			}

			// Keywords
			if ($oShop_Item->seo_keywords != '')
			{
				$seo_keywords = $oShop_Item->seo_keywords ;
			}
			elseif ($this->_seoItemKeywords != '')
			{
				$seo_keywords = $oCore_Meta->apply($this->_seoItemKeywords);
			}
			else
			{
				$seo_keywords = $oShop_Item->name;
			}
		}
		else
		{
			if($oShop_Filter_Seo)
			{	
				$this->filterSeo = $oShop_Filter_Seo;

				$this->applyForbiddenAllowedTags('/shop/shop_filter_seo', $oShop_Filter_Seo);

				$this->addEntity($oShop_Filter_Seo);

				$oShop_Group = Core_Entity::factory('Shop_Group', $this->group);

				$oCore_Meta = new Core_Meta();
				$oCore_Meta
					->addObject('shop', $oShop)
					->addObject('group', $oShop_Group)
					->addObject('filter', $oShop_Filter_Seo)
					->addObject('this', $this);

				// Title
				if ($oShop_Filter_Seo->seo_title != '')
				{
					$seo_title = $oCore_Meta
						->apply($oShop_Filter_Seo->seo_title);
				}
				elseif ($this->_seoFilterTitle != '')
				{
					$seo_title = $oCore_Meta
						->apply($this->_seoFilterTitle);
				}
				else
				{
					$seo_title = $oShop_Filter_Seo->h1 !='' ? $oShop_Filter_Seo->h1 : $oShop_Filter_Seo->name;
				}

				// Description
				if ($oShop_Filter_Seo->seo_description != '')
				{
					$seo_description = $oShop_Filter_Seo->seo_description;
				}
				elseif ($this->_seoFilterDescription != '')
				{
					$seo_description = $oCore_Meta->apply($this->_seoFilterDescription);
				}
				else
				{
					$seo_description = $oShop_Filter_Seo->h1 !='' ? $oShop_Filter_Seo->h1 : $oShop_Filter_Seo->name;
				}

				// Keywords
				if ($oShop_Filter_Seo->seo_keywords != '')
				{
					$seo_keywords = $oShop_Filter_Seo->seo_keywords ;
				}
				elseif ($this->_seoFilterKeywords != '')
				{
					$seo_keywords = $oCore_Meta->apply($this->_seoFilterKeywords);
				}
				else
				{
					$seo_keywords = $oShop_Filter_Seo->h1 !='' ? $oShop_Filter_Seo->h1 : $oShop_Filter_Seo->name;
				}
			}
			else
			{
				if (is_null($this->tag))
				{
					if (is_numeric($this->group) && $this->group)
					{
						$oShop_Group = Core_Entity::factory('Shop_Group', $this->group);

						$oCore_Meta = new Core_Meta();
						$oCore_Meta
							->addObject('shop', $oShop)
							->addObject('group', $oShop_Group)
							->addObject('this', $this);

						// Title
						if ($oShop_Group->seo_title != '')
						{
							$seo_title = $oShop_Group->seo_title;
						}
						elseif ($this->_seoGroupTitle != '')
						{
							$seo_title = $oCore_Meta->apply($this->_seoGroupTitle);
						}
						else
						{
							$seo_title = $oShop_Group->name;
						}

						// Description
						if ($oShop_Group->seo_description != '')
						{
							$seo_description = $oShop_Group->seo_description;
						}
						elseif ($this->_seoGroupDescription != '')
						{
							$seo_description = $oCore_Meta->apply($this->_seoGroupDescription);
						}
						else
						{
							$seo_description = $oShop_Group->name;
						}

						// Keywords
						if ($oShop_Group->seo_keywords != '')
						{
							$seo_keywords = $oShop_Group->seo_keywords ;
						}
						elseif ($this->_seoGroupKeywords != '')
						{
							$seo_keywords = $oCore_Meta->apply($this->_seoGroupKeywords);
						}
						else
						{
							$seo_keywords = $oShop_Group->name;
						}

						$this->_H1 = $oShop_Group->name;
					}
					else
					{
						$oCore_Meta = new Core_Meta();
						$oCore_Meta
							->addObject('shop', $oShop)
							->addObject('this', $this);

						// Title
						$oShop->seo_root_title_template != ''
							&& $seo_title = $oCore_Meta->apply($oShop->seo_root_title_template);

						// Description
						$oShop->seo_root_description_template != ''
							&& $seo_description = $oCore_Meta->apply($oShop->seo_root_description_template);

						// Keywords
						$oShop->seo_root_keywords_template != ''
							&& $seo_keywords = $oCore_Meta->apply($oShop->seo_root_keywords_template);

						// H1
						$oShop->seo_root_h1_template != ''
							&& $this->_seoGroupH1 = $oShop->seo_root_h1_template;
					}
				}
				elseif (!is_null($this->tag) && Core::moduleIsActive('tag'))
				{
					$seo_title = $this->_oTag->seo_title != ''
						? $this->_oTag->seo_title
						: Core::_('Shop.tag', $this->_oTag->name, FALSE);

					$seo_description = $this->_oTag->seo_description != ''
						? $this->_oTag->seo_description
						: $this->_oTag->name;

					$seo_keywords = $this->_oTag->seo_keywords != ''
						? $this->_oTag->seo_keywords
						: $this->_oTag->name;
				}

				// SEO от производителя только при указании в корне (или FALSE) и без фильтрации
				//if (is_numeric($this->producer) && $this->group == 0 && !count($this->_aFilterProperties))
				if (is_numeric($this->producer))
				{
					$oShop_Producer = Core_Entity::factory('Shop_Producer', $this->producer);

					$this->addEntity($oShop_Producer);

					$oShop_Group = Core_Entity::factory('Shop_Group', $this->group);

					$oCore_Meta = new Core_Meta();
					$oCore_Meta
						->addObject('shop', $oShop)
						->addObject('group', $oShop_Group)
						->addObject('producer', $oShop_Producer)
						->addObject('this', $this);

					// Title
					if ($oShop_Producer->seo_title != '')
					{
						$seo_title = $oShop_Producer->seo_title;
					}
					elseif ($this->_seoProducerTitle != '')
					{
						$seo_title = $oCore_Meta
							->apply($this->_seoProducerTitle);
					}
					else
					{
						$seo_title = $oShop_Producer->name;
					}

					// Description
					if ($oShop_Producer->seo_description != '')
					{
						$seo_description = $oShop_Producer->seo_description;
					}
					elseif ($this->_seoProducerDescription != '')
					{
						$seo_description = $oCore_Meta->apply($this->_seoProducerDescription);
					}
					else
					{
						$seo_description = $oShop_Producer->name;
					}

					// Keywords
					if ($oShop_Producer->seo_keywords != '')
					{
						$seo_keywords = $oShop_Producer->seo_keywords ;
					}
					elseif ($this->_seoProducerKeywords != '')
					{
						$seo_keywords = $oCore_Meta->apply($this->_seoProducerKeywords);
					}
					else
					{
						$seo_keywords = $oShop_Producer->name;
					}
				}
			}
		}

		$seo_title != '' && Core_Page::instance()->title($seo_title);
		$seo_title !='' && $this->_title = $seo_title;
		$seo_description != '' && Core_Page::instance()->description($seo_description);
		$seo_keywords != '' && Core_Page::instance()->keywords($seo_keywords);

		Core_Event::notify('Shop_Controller_Show.onAfterParseUrl', $this);

		return $this;
	}

	public function addTreeGroups()
	{
		$this->_aShop_Groups = array();

		$group_id = intval(!$this->parentItem
			? (is_array($this->group)
				? Core_Array::first($this->group)
				: $this->group
			)
			: Core_Entity::factory('Shop_Item', $this->parentItem)->shop_group_id
		);

		$aShop_Groups = $this->_Shop_Groups->getByParentId($group_id);

		foreach ($aShop_Groups as $oShop_Group)
		{
			$this->_groupIntoArray($oShop_Group);
		}

		if($this->glimit)
		{
			$glimit = intval($this->glimit);
			$offset = $this->page * $glimit;

			$this->gtotal = isset($this->_aShop_Groups[$group_id]) ? count($this->_aShop_Groups[$group_id]) : 0;

			$aCurrentGroup = isset($this->_aShop_Groups[$group_id]) ? array_slice($this->_aShop_Groups[$group_id], $offset, $glimit) : array();

			if($this->page && !count($aCurrentGroup) && $this->_item404)
			{
				return $this->error404();
			}

			$this->_aShop_Groups[$group_id] = $aCurrentGroup;

			$this->addEntity(
				Core::factory('Core_Xml_Entity')
					->name('gtotal')
					->value(intval($this->gtotal))
			);
		}

		if ($group_id != 0)
		{
			$oShop_Group = Core_Entity::factory('Shop_Group', $group_id)
				->clearEntities();

			do {
				$this->applyGroupsForbiddenTags($oShop_Group);

				$this->_aShop_Groups[$oShop_Group->parent_id][] = $oShop_Group;
			} while ($oShop_Group = $oShop_Group->getParent());
		}

		$this->_addGroupsByParentId(0, $this);

		return $this;
	}

	public function addCurrentGroups()
	{
		$group_id = intval(!$this->parentItem
			? (is_array($this->group)
				? Core_Array::first($this->group)
				: $this->group
			)
			: Core_Entity::factory('Shop_Item', $this->parentItem)->shop_group_id
		);

		if ($group_id != 0)
		{
			$oShop_Group = Core_Entity::factory('Shop_Group', $group_id)
				->clearEntities();

			$this->applyGroupsForbiddenTags($oShop_Group);

			$this->_aShop_Groups[0][] = $oShop_Group;
		}

		$this->_addGroupsByParentId(0, $this);

		return $this;
	}

	public function addFilterGroups()
	{
		if(count($this->_aGroupIDsFilter))
		{
			$aShop_Groups = $this->_Shop_Groups->getAllById($this->_aGroupIDsFilter, TRUE, 'IN');

			foreach ($aShop_Groups as $oShop_Group)
			{
				$oShop_Group->clearEntities();

				$this->applyGroupsForbiddenTags($oShop_Group);

				$this->_aShop_Groups[0][] = $oShop_Group;
			}
		}

		$this->_addGroupsByParentId(0, $this);
		
		return $this;
	}

	protected $_tmpTable = array();

	protected function _createTemporaryTable($aIDs, $tableName)
	{
		$tableExists = isset($this->_tmpTable[$tableName]);

		if (!$tableExists)
		{
			$this->_tmpTable[$tableName] = TRUE;

			Core_DataBase::instance()->setQueryType(99)->query("CREATE TEMPORARY TABLE IF NOT EXISTS `{$tableName}` (n INT NOT NULL PRIMARY KEY) ENGINE=MEMORY");
		}
		else
		{
			Core_DataBase::instance()->setQueryType(99)->query("TRUNCATE TABLE `{$tableName}`");
		}

		if (count($aIDs))
		{
			$offset = 0;
			$limit = 50000;

			$ids = array_slice($aIDs, $offset, $limit);

			while(count($ids))
			{
				Core_DataBase::instance()->setQueryType(99)->query("INSERT INTO `{$tableName}` (n) VALUES (" . implode('),(', $ids) . ")");
				$offset += $limit;
				$ids = array_slice($aIDs, $offset, $limit);
			}
		}
	}
}