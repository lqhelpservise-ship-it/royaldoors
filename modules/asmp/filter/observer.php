<?php

defined('HOSTCMS') || exit('HostCMS: access denied.');

class ASMP_Filter_Observer
{
	static public function onBeforeExecute($controller, $args)
	{
		$object = $controller->getObject();
		$modelName = $object->getModelName();

		list($operation, $Admin_Form_Controller) = $args;

		if (is_null($operation))
		{
			switch (get_class($controller))
			{
				case 'Shop_Filter_Seo_Controller_Edit':

					switch ($modelName)
					{
						case 'shop_filter_seo':
							$mainTab = $controller->getTab('main');

							$oPathField = $controller->getField('path')->caption("Путь");

							if ($object->id && $object->path !='')
							{
								$oShop = $object->Shop;
								$oStructure = $oShop->Structure;

								$oSiteAlias = $oShop->Site->getCurrentAlias();
								if ($oSiteAlias)
								{
									$sItemUrl = ($oStructure->https ? 'https://' : 'http://')
										. $oSiteAlias->name
										. $oStructure->getPath()
										. ($object->shop_group_id ? $object->Shop_Group->getPath() : NULL) . $object->path . '/';

									$oPathField
										->add(
											Admin_Form_Entity::factory('A')
												->id('path')
												->target('_blank')
												->href($sItemUrl)
												->class('input-group-addon bg-blue bordered-blue')
												->value('<i class="fa fa-external-link"></i>')
										);
								}
							}

							$mainTab->moveAfter($oPathField, $controller->getField('name'));

							//$aFields = $mainTab->getFields();

							//isset($aFields[10]) && $aFields[10]->class('hidden');
							break;
					}

					break;
			}
		}

		if (!is_null($operation) && $operation != '')
		{
			switch (get_class($controller))
			{
				case 'Shop_Filter_Seo_Controller_Edit':

					switch ($modelName)
					{
						case 'shop_filter_seo':
							$shop_id = Core_Array::getPost('shop_id');
							$path = Core_Array::getPost('path');

							if (strlen($path))
							{
								$shop_group_id = Core_Array::getPost('shop_group_id');

								$oSameShopItem = Core_Entity::factory('Shop', $shop_id)
									->Shop_Items
									->getByGroupIdAndPath($shop_group_id, $path);

								if (!is_null($oSameShopItem))
								{
									$controller->addMessage(
										Core_Message::get(Core::_('Shop_Item.error_URL_shop_item'), 'error')
									);

									return TRUE;
								}

								$oSameShopGroup = Core_Entity::factory('Shop', $shop_id)
									->Shop_Groups
									->getByParentIdAndPath($shop_group_id, $path);

								if (!is_null($oSameShopGroup))
								{
									$controller->addMessage(
										Core_Message::get(Core::_('Shop_Item.error_URL_isset_group'), 'error')
									);

									return TRUE;
								}

								$oSameShopFilterSeos = Core_Entity::factory('Shop', $shop_id)->Shop_Filter_Seos;

								$oSameShopFilterSeos
									->queryBuilder()
										->where('path', 'LIKE', Core_DataBase::instance()->escapeLike($path))
										->where('shop_group_id', '=', $shop_group_id)
										->clearOrderBy()
										->limit(1);

								$aSameShopFilterSeos = $oSameShopFilterSeos->findAll(FALSE);

								if(isset($aSameShopFilterSeos[0]) && $aSameShopFilterSeos[0]->id != Core_Array::getPost('id'))
								{
									$controller->addMessage(
										Core_Message::get('В группе уже существует seofilter с таким названием в URL!', 'error')
									);

									return TRUE;
								}
							}

							break;
					}

					break;
			}
		}
	}

	static public function onAfterRedeclaredPrepareForm($controller, $args)
	{
		list($object, $Admin_Form_Controller) = $args;

		$modelName = $object->getModelName();

		switch (get_class($controller))
		{
			case 'Shop_Controller_Edit':
				if($modelName == 'shop')
				{
					//$aTabs = $controller->getTabs();

					$oMainTab = $controller->getTab('main');
					$oShopTabSeoTemplates = $controller->getTab('Seo_Templates');

					$oShopTabSeoTemplates
						->add($oShopProducerBlock = Admin_Form_Entity::factory('Div')->class('well with-header'))
						->add($oShopSeoFilterBlock = Admin_Form_Entity::factory('Div')->class('well with-header'));

					$oShopProducerBlock
						->add($oShopProducerHeaderDiv = Admin_Form_Entity::factory('Div')
							->class('header bordered-darkorange')
							->value(Core::_("ASMP_Filter.seo_producer_header"))
						)
						->add($oShopProducerBlockRow1 = Admin_Form_Entity::factory('Div')->class('row'))
						->add($oShopProducerBlockRow2 = Admin_Form_Entity::factory('Div')->class('row'))
						->add($oShopProducerBlockRow3 = Admin_Form_Entity::factory('Div')->class('row'));

					$oShopProducerHeaderDiv
						->add(Admin_Form_Entity::factory('Code')->html(
							self::showProducerButton()
						));

					$oShopSeoFilterBlock
						->add($oShopSeoFilterHeaderDiv = Admin_Form_Entity::factory('Div')
							->class('header bordered-palegreen')
							->value(Core::_("ASMP_Filter.seo_filter_header"))
						)
						->add($oShopSeoFilterBlockRow1 = Admin_Form_Entity::factory('Div')->class('row'))
						->add($oShopSeoFilterBlockRow2 = Admin_Form_Entity::factory('Div')->class('row'))
						->add($oShopSeoFilterBlockRow3 = Admin_Form_Entity::factory('Div')->class('row'));

					$oShopSeoFilterHeaderDiv
						->add(Admin_Form_Entity::factory('Code')->html(
							self::showSeoFilterButton()
						));

					$oMainTab
						->move($controller->getField('seo_producer_title_template')->divAttr(array('class' => 'form-group col-xs-12')), $oShopProducerBlockRow1)
						->move($controller->getField('seo_producer_description_template')->divAttr(array('class' => 'form-group col-xs-12')), $oShopProducerBlockRow2)
						->move($controller->getField('seo_producer_keywords_template')->divAttr(array('class' => 'form-group col-xs-12')), $oShopProducerBlockRow3)
						->move($controller->getField('seo_filter_title_template')->divAttr(array('class' => 'form-group col-xs-12')), $oShopSeoFilterBlockRow1)
						->move($controller->getField('seo_filter_description_template')->divAttr(array('class' => 'form-group col-xs-12')), $oShopSeoFilterBlockRow2)
						->move($controller->getField('seo_filter_keywords_template')->divAttr(array('class' => 'form-group col-xs-12')), $oShopSeoFilterBlockRow3);
					
				}
				break;
			/*case 'Shop_Item_Property_Controller_Edit':
				if($modelName == 'property')
				{
					$oMainTab = $controller->getTab('main');

					$aFields = $oMainTab->getFields();

					$oFieldType = $controller->getField('type');
					$oFieldType->class('hidden');
					foreach ($aFields as $key => $oField)
					{
						//$oField->add(
						//	Admin_Form_Entity::factory('Div')->value($key)
						//);

						//$key == 19 && $oField->class('hidden');
					}
				}
				break;*/
		}
	}

	static public function onAfterPrepareForm($controller, $args)
	{
		list($_object, $_Admin_Form_Controller) = $args;

		$modelName = $_object->getModelName();

		switch (get_class($controller))
		{
			case 'Shop_Item_Property_Controller_Edit':

				if($modelName == 'property')
				{
					$oMainTab = $controller->getTab('main');

					$oPresetsTab = Admin_Form_Entity::factory('Tab')
						->caption("Пресеты")
						->name('Presets');

					$controller
						->addTabAfter($oPresetsTab, $oMainTab);

					$oPresetsTab
						->add($oPresetRow1 = Admin_Form_Entity::factory('Div')->class('row'));

					$aListTypes = $controller->getTypes();

					$aListTypes[20] = Core::_('Property.type20');

					$windowId = $_Admin_Form_Controller->getWindowId();

					$aFields = $oMainTab->getFields();

					foreach ($aFields as $k => $oField)
					{
						$aChildren = $oField->getChildren();

						foreach ($aChildren as $key => $oChild)
						{
							if(isset($oChild->name) && $oChild->name == 'type')
							{
								$oField->deleteChild($key);

								$sRadiogroupOnChangeList = implode(',', array_keys($aListTypes));

								// Селектор с группой
								$oSelect_Type = Admin_Form_Entity::factory('Select')
									->options($aListTypes)
									->name('type')
									->value($_object->type)
									->caption(Core::_('Property.type'))
									->onchange("radiogroupOnChange('{$windowId}', $(this).val(), [{$sRadiogroupOnChangeList}])")
									->divAttr(array('class' => 'form-group col-xs-12 col-md-6'));

								$oField->addBefore($oSelect_Type, $aChildren[1]);

								break;
							}
						}
					}

					$oDefaulValueField = $controller->getField('default_value');
					$newAttr = $oDefaulValueField->divAttr;
					$newAttr['class'] = $newAttr['class'] . ' hidden-20';

					$oDefaulValueField->divAttr = $newAttr;

					$aChangeDivFields = array(
						21 => 'list_id',
						22 => 'informationsystem_id',
						23 => 'shop_id',
						26 => 'default_value_date',
						27 => 'default_value_datetime',
						28 => 'default_value_checked'
					);

					foreach ($aChangeDivFields as $k => $name)
					{
						switch ($name) {
							case 'list_id':
								if(!Core::moduleIsActive('list'))
									continue 2;
								break;
							case 'informationsystem_id':
								if(!Core::moduleIsActive('informationsystem'))
									continue 2;
								break;
							case 'shop_id':
								if(!Core::moduleIsActive('shop'))
									continue 2;
								break;
						}

						if(isset($aFields[$k]) && strpos(get_class($aFields[$k]), 'Admin_Form_Entity_Div') !== FALSE) // Интернет-магазин
						{
							$aChildren = $aFields[$k]->getChildren();

							foreach ($aChildren as $key => $oChild)
							{
								if(isset($oChild->name) && $oChild->name == $name)
								{
									$newAttr = $oChild->divAttr;
									$newAttr['class'] = $newAttr['class'] . ' hidden-20';

									$oChild->divAttr = $newAttr;
									break;
								}
							}
						}
					}

					$oPresetName = Admin_Form_Entity::factory('Input')
						->caption("Название")
						->name('presetName_[]')
						->divAttr(array('class' => 'form-group col-xs-6 col-sm-4 col-md-4 col-lg-4'));

					$oPresetFrom = Admin_Form_Entity::factory('Input')
						->caption("Значение от")
						->name('presetFrom_[]')
						->divAttr(array('class' => 'form-group col-xs-4 col-sm-2 col-md-2 col-lg-2'))
						->format(array('maxlen' => array('value' => 12), 'lib' => array('value' => 'decimal')));

					$oPresetTo = Admin_Form_Entity::factory('Input')
						->caption("Значение до")
						->name('presetTo_[]')
						->divAttr(array('class' => 'form-group col-xs-4 col-sm-2 col-md-2 col-lg-2'))
						->format(array('maxlen' => array('value' => 12), 'lib' => array('value' => 'decimal')));

					$oDivOpen = Admin_Form_Entity::factory('Code')->html('<div class="row spec_prices item_div clear" width="600">');
					$oDivClose = Admin_Form_Entity::factory('Code')->html('</div>');

					$oPresetRow1->add($oPresetDiv = Admin_Form_Entity::factory('Div'));

					$aProperty_Presets = $_object->Property_Presets->findAll(FALSE);

					if (count($aProperty_Presets) > 0)
					{
						foreach ($aProperty_Presets as $oProperty_Preset)
						{
							$oPresetName = clone $oPresetName;
							$oPresetFrom = clone $oPresetFrom;
							$oPresetTo = clone $oPresetTo;

							$oPresetDiv
								->class('col-xs-12')
								->add($oDivOpen)
								->add(
									$oPresetName
										->value($oProperty_Preset->name)
										->name("presetName_{$oProperty_Preset->id}")
										->id("presetName_{$oProperty_Preset->id}")
								)
								->add(
									$oPresetFrom
										->value($oProperty_Preset->from)
										->name("presetFrom_{$oProperty_Preset->id}")
										->id("presetFrom_{$oProperty_Preset->id}")
								)
								->add(
									$oPresetTo
										->value($oProperty_Preset->to)
										->name("presetTo_{$oProperty_Preset->id}")
										->id("presetTo_{$oProperty_Preset->id}")
								)
								->add(self::imgBox($windowId))
								->add($oDivClose);
						}
					}
					else
					{
						$oPresetDiv
							->class('col-xs-12')
							->add($oDivOpen)
							->add($oPresetName)
							->add($oPresetFrom)
							->add($oPresetTo)
							->add(self::imgBox($windowId))
							->add($oDivClose);
					}

					/*foreach ($aFields as $key => $oField)
					{
						$oField->add(
							Admin_Form_Entity::factory('Div')->value($key)
						);
					}*/
				}
				break;
		}
	}

	static public function onSetPropertyType($controller, $args)
	{
		list($oAdmin_Form_Entity_Section, $oProperty, $aProperty_Values) = $args;

		switch ($oProperty->type)
		{
			case 20:
				$iPropertyCounter = rand(1,100);

				$aFormat = $oProperty->obligatory
					? array('minlen' => array('value' => 1))
					: array();

				$oAdmin_Form_Entity = Admin_Form_Entity::factory('Input')
					->format($aFormat + array('lib' => array('value' => 'decimal')))
					->name("property_{$oProperty->id}[]")
					->id("id_property_{$oProperty->id}_00{$iPropertyCounter}")
					->caption(sprintf("%s, от", htmlspecialchars($oProperty->name)))
					->value($oProperty->default_value)
					->divAttr(array('class' => 'form-group col-xs-4'));

				$oAdmin_Form_EntityMax = Admin_Form_Entity::factory('Input')
					->format($aFormat + array('lib' => array('value' => 'decimal')))
					->name("max_property_{$oProperty->id}[]")
					->id("id_max_property_{$oProperty->id}_00{$iPropertyCounter}")
					->caption("до")
					->value($oProperty->default_value)
					->divAttr(array('class' => 'form-group col-xs-4'));

				// Значений св-в нет для объекта
				if (count($aProperty_Values) == 0)
				{
					$oAdmin_Form_Entity_Section->add(
						Admin_Form_Entity::factory('Div')
							->class('row')
							->id("property_{$oProperty->id}")
							->add($oAdmin_Form_Entity)
							->add($oAdmin_Form_EntityMax)
					);

					$oProperty->multiple && $controller->imgBox($oAdmin_Form_EntityMax, $oProperty);
				}
				else
				{
					foreach ($aProperty_Values as $oProperty_Value)
					{
						$oNewAdmin_Form_Entity = clone $oAdmin_Form_Entity;
						$oNewAdmin_Form_EntityMax = clone $oAdmin_Form_EntityMax;

						$oNewAdmin_Form_Entity->value($oProperty_Value->value);
						$oNewAdmin_Form_EntityMax->value($oProperty_Value->max);

						$oNewAdmin_Form_Entity
							->name("property_{$oProperty->id}_{$oProperty_Value->id}")
							->id("id_property_{$oProperty->id}_{$oProperty_Value->id}");

						$oNewAdmin_Form_EntityMax
							->name("max_property_{$oProperty->id}_{$oProperty_Value->id}")
							->id("id_max_property_{$oProperty->id}_{$oProperty_Value->id}");

						$oAdmin_Form_Entity_Section->add(
							Admin_Form_Entity::factory('Div')
								->class('row')
								->id("property_{$oProperty->id}")
								->add($oNewAdmin_Form_Entity)
								->add($oNewAdmin_Form_EntityMax)
						);

						$oProperty->multiple
							&& $controller->imgBox($oNewAdmin_Form_EntityMax, $oProperty, '$.cloneProperty', $controller->getImgDeletePath());
					}
				}
				break;
		}
	}

	static public function onApplyObjectProperty($controller, $args)
	{
		list($oProperty, $aProperty_Values) = $args;

		$_object = $controller->getObject();
		$_Admin_Form_Controller = $controller->getAdmin_Form_Controller();
		$windowId = $_Admin_Form_Controller->getWindowId();

		switch ($oProperty->type)
		{
			case 20:
				// Values already exist
				foreach ($aProperty_Values as $oProperty_Value)
				{
					$oProp = $oProperty_Value->Property;

					if($oProp->type != 20)
						continue;

					$value = Core_Array::getPost("property_{$oProperty->id}_{$oProperty_Value->id}");
					$max = Core_Array::getPost("max_property_{$oProperty->id}_{$oProperty_Value->id}");

					// 000227947
					if (!is_null($value) || !is_null($max))
					{
						$oProperty_Value
							->value($value)
							->max($max)
							->save();
					}
				}

				// New values of property
				$aNewValue = Core_Array::getPost("property_{$oProperty->id}", array());
				$aNewMax = Core_Array::getPost("max_property_{$oProperty->id}", array());

				// New values of property
				if (is_array($aNewValue))
				{
					foreach ($aNewValue as $key => $newValue)
					{
						$newMax = Core_Array::get($aNewMax, $key);

						if ($newValue !== '' || $newMax !=='')
						{
							$oNewValue = $oProperty->createNewValue($_object->id);

							$oNewValue
								->value($newValue)
								->max($newMax)
								->save();

							ob_start();
							Core::factory('Core_Html_Entity_Script')
								->value("$(\"#{$windowId} *[name='property_{$oProperty->id}\\[\\]']\").eq(0).attr('name', 'property_{$oProperty->id}_{$oNewValue->id}');$(\"#{$windowId} *[name='max_property_{$oProperty->id}\\[\\]']\").eq(0).attr('name', 'max_property_{$oProperty->id}_{$oNewValue->id}')")
								->execute();

							$_Admin_Form_Controller->addMessage(ob_get_clean());
						}
					}
				}
				break;
		}
	}

	static public function onAfterApplyObjectProperty($controller, $args)
	{
		list($_Admin_Form_Controller) = $args;

		$object = $controller->getObject();
		$modelName = $object->getModelName();
		$windowId = $_Admin_Form_Controller->getWindowId();

		switch (get_class($controller))
		{
			case 'Shop_Item_Property_Controller_Edit':

				if($modelName == 'property')
				{
					$aProperty_Presets = $object->Property_Presets->findAll();

					foreach ($aProperty_Presets as $oProperty_Preset)
					{
						if (!is_null(Core_Array::getPost("presetName_{$oProperty_Preset->id}")))
						{
							$oProperty_Preset
								->name(Core_Array::getPost("presetName_{$oProperty_Preset->id}"))
								->from(Shop_Controller::instance()->convertPrice(Core_Array::getPost("presetFrom_{$oProperty_Preset->id}", 0)))
								->to(Shop_Controller::instance()->convertPrice(Core_Array::getPost("presetTo_{$oProperty_Preset->id}", 0)));

							$oProperty_Preset->name && ($oProperty_Preset->from || $oProperty_Preset->to)
								? $oProperty_Preset->save()
								: $oProperty_Preset->delete();
						}
						else
						{
							$oProperty_Preset->delete();
						}
					}

					$aPresetNames = Core_Array::getPost('presetName_');

					if ($aPresetNames)
					{
						$aPresetFrom = Core_Array::getPost('presetFrom_');
						$aPresetTo = Core_Array::getPost('presetTo_');

						foreach ($aPresetNames as $key => $name)
						{
							$from = Shop_Controller::instance()->convertPrice(Core_Array::get($aPresetFrom, $key));
							$to = Shop_Controller::instance()->convertPrice(Core_Array::get($aPresetTo, $key));

							if ($name && ($from || $to))
							{
								$oProperty_Preset = Core_Entity::factory('Property_Preset')
									->property_id($object->id)
									->name($name)
									->from($from)
									->to($to);

								$oProperty_Preset->save();

								ob_start();
								Core::factory('Core_Html_Entity_Script')
									->value("$(\"#{$windowId} input[name='presetName_\\[\\]']\").eq(0).prop('name', 'presetName_{$oProperty_Preset->id}');
									$(\"#{$windowId} input[name='presetFrom_\\[\\]']\").eq(0).prop('name', 'presetFrom_{$oProperty_Preset->id}');
									$(\"#{$windowId} input[name='presetTo_\\[\\]']\").eq(0).prop('name', 'presetTo_{$oProperty_Preset->id}');
									")
									->execute();

								$_Admin_Form_Controller->addMessage(ob_get_clean());
							}
						}
					}
				}
				break;
		}
	}

	static public function onAfterRelations($model)
	{
		$modelName = $model->getModelName();

        switch ($modelName)
        {
        	case 'property':

        		$aRelation = $model->getRelations();

        		$aRelation['property_value_ranges'] = array(
                    'type' => 'many',
                    'model' => 'property_value_range',
                    'foreign_key' => 'property_id',
                    'through' => NULL,
                    'through_table_name' => NULL,
                    'dependent_key' => NULL
                );

                $aRelation['property_presets'] = array(
                    'type' => 'many',
                    'model' => 'property_preset',
                    'foreign_key' => 'property_id',
                    'through' => NULL,
                    'through_table_name' => NULL,
                    'dependent_key' => NULL
                );

				$model->setRelations($aRelation);

        		break;
        }
	}

	static public function onCalladminName($object, $args)
	{
		$oCore_Html_Entity_Div = Core::factory('Core_Html_Entity_Div')->value(
			htmlspecialchars($object->name)
		);

		$sPath = $object->Shop->Structure->getPath() . ($object->shop_group_id ? $object->Shop_Group->getPath() : NULL) . $object->path . '/';

		if (!$object->active)
		{
			$oCore_Html_Entity_Div->class('inactive');
		}

		$object->path !='' && $oCore_Html_Entity_Div->add(
			Core::factory('Core_Html_Entity_A')
				->href($sPath)
				->target('_blank')
				->add(
					Core::factory('Core_Html_Entity_I')->class('fa fa-external-link')
				)
		);

		$oCore_Html_Entity_Div->execute();
	}

	static public function onBeforeSelectModifications($model, $args)
	{
		list($oShop_Items_Modifications) = $args;

		if(!$model->modification_id)
		{
			$oCore_Page = Core_Page::instance();

			$object = $oCore_Page->object;

			$iObjCheck = is_object($object) && $object instanceof ASMP_Shop_Controller_Show && $object->filterIsUsed() && $object->filterModificationsChild && $object->group && !$object->item;

			if($iObjCheck)
			{
				$aCurrentModIDs = $object->getCurrentModIDs($model->id);

				!is_null($aCurrentModIDs) && $oShop_Items_Modifications->queryBuilder()->where('shop_items.id','IN',$aCurrentModIDs);
			}
		}
	}

	static public function onBeforeRedeclaredShow($controller)
	{
		$object = Core_Page::instance()->object;

		$iObjCheck = $controller->showShop && is_object($object) && $object instanceof ASMP_Shop_Controller_Show && !$object->item;

		if ($iObjCheck)
		{
			$controller->addCacheSignature('filterseo=' . $object->filterseo);
			$controller->addCacheSignature('producer=' . $object->producer);
		}
	}

	static public function onBeforeAddStructure($controller, $args)
	{
		list($oStructure) = $args;

		$object = Core_Page::instance()->object;

		$iObjCheck = $controller->showShop && is_object($object) && $object instanceof ASMP_Shop_Controller_Show && !$object->group && !$object->item;

		if ($iObjCheck)
		{
			if($object->filterseo)
			{
				$oShop_Filter_Seo = Core_Entity::factory('Shop_Filter_Seo', $object->filterseo);

				$oShop_Filter_Seo
					->clearEntities()
					->addForbiddenTag('url')
					->addEntity(
						Core::factory('Core_Xml_Entity')
							->name('link')
							->value(
								$oShop_Filter_Seo->Shop->Structure->getPath() . $oShop_Filter_Seo->path . '/'
							)
					)->addEntity(
						Core::factory('Core_Xml_Entity')
							->name('show')
							->value($oShop_Filter_Seo->active)
					);

				$controller->addBreadcrumb($oShop_Filter_Seo);
			}
			elseif($object->producer)
			{
				$oShop_Producer = Core_Entity::factory('Shop_Producer', $object->producer);

				$oShop_Producer
					->clearEntities()
					->addForbiddenTag('url')
					->addEntity(
						Core::factory('Core_Xml_Entity')
							->name('link')
							->value(
								$oShop_Producer->Shop->Structure->getPath() . $oShop_Producer->path . '/'
							)
					)->addEntity(
						Core::factory('Core_Xml_Entity')
							->name('show')
							->value($oShop_Producer->active)
					);

				$controller->addBreadcrumb($oShop_Producer);
			}
		}
	}

	static public function onBeforeAddShopGroups($controller, $args)
	{
		list($groupId) = $args;

		$object = Core_Page::instance()->object;

		$iObjCheck = $controller->showShop && is_object($object) && $object instanceof ASMP_Shop_Controller_Show && $object->group && !$object->item;

		if ($iObjCheck)
		{
			if($object->filterseo)
			{
				$oShop_Filter_Seo = Core_Entity::factory('Shop_Filter_Seo', $object->filterseo);

				$oShop_Filter_Seo
					->clearEntities()
					->addForbiddenTag('url')
					->addEntity(
						Core::factory('Core_Xml_Entity')
							->name('link')
							->value(
								$oShop_Filter_Seo->Shop->Structure->getPath() . $oShop_Filter_Seo->Shop_Group->getPath() . $oShop_Filter_Seo->path . '/'
							)
					)->addEntity(
						Core::factory('Core_Xml_Entity')
							->name('show')
							->value($oShop_Filter_Seo->active)
					);

				$controller->addBreadcrumb($oShop_Filter_Seo);
			}
			elseif($object->producer)
			{
				$oShop_Group = Core_Entity::factory('Shop_Group', $object->group);
				$oShop_Producer = Core_Entity::factory('Shop_Producer', $object->producer);

				$oShop_Producer
					->clearEntities()
					->addForbiddenTag('url')
					->addEntity(
						Core::factory('Core_Xml_Entity')
							->name('link')
							->value(
								$oShop_Producer->Shop->Structure->getPath() . $oShop_Group->getPath() . $oShop_Producer->path . '/'
							)
					)->addEntity(
						Core::factory('Core_Xml_Entity')
							->name('show')
							->value($oShop_Producer->active)
					);

				$controller->addBreadcrumb($oShop_Producer);
			}
		}
	}

	static public function showProducerButton()
	{
		$html = '
			<script>
				var lastFocusedProducer;

				$(function() {

					$("textarea[name^=\'seo_producer_\']").on("focus", function() {

						lastFocusedProducer = $(document.activeElement);
					});
				})
			</script>
			<div class="btn-group pull-right">
				<a class="btn btn-sm btn-default"><i class="fa fa-plus"></i></a>
				<a class="btn btn-sm btn-default dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-angle-down"></i></a>
				<ul class="dropdown-menu dropdown-default" role="menu">
					<li class="disabled">
						<a class="bold">' . Core::_("Shop.seo_template_shop") . '</a>
					</li>
					<li>
						<a onclick="$.insertSeoTemplate(lastFocusedProducer, \'\{shop.name\}\')">' . Core::_("Shop.seo_template_shop_name") . '</a>
					</li>
					<li class="divider"></li>
					<li class="disabled">
						<a class="bold">' . Core::_("Shop.seo_template_group") . '</a>
					</li>
					<li>
						<a onclick="$.insertSeoTemplate(lastFocusedProducer, \'\{group.name\}\')">' . Core::_("Shop.seo_template_group_name") . '</a>
					</li>
					<li>
						<a onclick="$.insertSeoTemplate(lastFocusedProducer, \'\{group.description\}\')">' . Core::_("Shop.seo_template_group_description") . '</a>
					</li>
					<li>
						<a onclick="$.insertSeoTemplate(lastFocusedProducer, \'\{group.propertyValue ID\}\')">' . Core::_("Shop.seo_template_property_value") . '</a>
					</li>
					<li>
						<a onclick="$.insertSeoTemplate(lastFocusedProducer, \'\{group.groupPathWithSeparator \x22 → \x22 1\}\')">' . Core::_("Shop.seo_template_group_path") . '</a>
					</li>
					<li>
						<a onclick="$.insertSeoTemplate(lastFocusedProducer, \'\{this.pageNumber \x22, ' . Core::_("Shop.seo_template_group_page") . ' %d\x22\}\')">' . Core::_("Shop.seo_template_group_page_number") . '</a>
					</li>
					<li class="divider"></li>
					<li class="disabled">
						<a class="bold">' . Core::_("ASMP_Filter.seo_template_producer") . '</a>
					</li>
					<li>
						<a onclick="$.insertSeoTemplate(lastFocusedProducer, \'\{producer.name\}\')">' . Core::_("ASMP_Filter.seo_template_producer_name") . '</a>
					</li>
					<li>
						<a onclick="$.insertSeoTemplate(lastFocusedProducer, \'\{producer.description\}\')">' . Core::_("ASMP_Filter.seo_template_producer_description") . '</a>
					</li>
				</ul>
			</div>
		';

		return $html;
	}

	static public function showSeoFilterButton()
	{
		$html = '
			<script>
				var lastFocusedFilter;

				$(function() {

					$("textarea[name^=\'seo_filter_\']").on("focus", function() {

						lastFocusedFilter = $(document.activeElement);
					});
				})
			</script>
			<div class="btn-group pull-right">
				<a class="btn btn-sm btn-default"><i class="fa fa-plus"></i></a>
				<a class="btn btn-sm btn-default dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-angle-down"></i></a>
				<ul class="dropdown-menu dropdown-default" role="menu">
					<li class="disabled">
						<a class="bold">' . Core::_("Shop.seo_template_shop") . '</a>
					</li>
					<li>
						<a onclick="$.insertSeoTemplate(lastFocusedFilter, \'\{shop.name\}\')">' . Core::_("Shop.seo_template_shop_name") . '</a>
					</li>
					<li class="divider"></li>
					<li class="disabled">
						<a class="bold">' . Core::_("Shop.seo_template_group") . '</a>
					</li>
					<li>
						<a onclick="$.insertSeoTemplate(lastFocusedFilter, \'\{group.name\}\')">' . Core::_("Shop.seo_template_group_name") . '</a>
					</li>
					<li>
						<a onclick="$.insertSeoTemplate(lastFocusedFilter, \'\{group.description\}\')">' . Core::_("Shop.seo_template_group_description") . '</a>
					</li>
					<li>
						<a onclick="$.insertSeoTemplate(lastFocusedFilter, \'\{group.propertyValue ID\}\')">' . Core::_("Shop.seo_template_property_value") . '</a>
					</li>
					<li>
						<a onclick="$.insertSeoTemplate(lastFocusedFilter, \'\{group.groupPathWithSeparator \x22 → \x22 1\}\')">' . Core::_("Shop.seo_template_group_path") . '</a>
					</li>
					<li>
						<a onclick="$.insertSeoTemplate(lastFocusedFilter, \'\{this.pageNumber \x22, ' . Core::_("Shop.seo_template_group_page") . ' %d\x22\}\')">' . Core::_("Shop.seo_template_group_page_number") . '</a>
					</li>
					<li class="divider"></li>
					<li class="disabled">
						<a class="bold">' . Core::_("ASMP_Filter.seo_template_filter") . '</a>
					</li>
					<li>
						<a onclick="$.insertSeoTemplate(lastFocusedFilter, \'\{filter.name\}\')">' . Core::_("ASMP_Filter.seo_template_filter_name") . '</a>
					</li>
					<li>
						<a onclick="$.insertSeoTemplate(lastFocusedFilter, \'\{filter.h1\}\')">' . Core::_("ASMP_Filter.seo_template_filter_h1") . '</a>
					</li>
					<li>
						<a onclick="$.insertSeoTemplate(lastFocusedFilter, \'\{filter.text\}\')">' . Core::_("ASMP_Filter.seo_template_filter_description") . '</a>
					</li>
				</ul>
			</div>
		';

		return $html;
	}

	static public function imgBox($windowId, $addFunction = '$.cloneSpecialPrice', $deleteOnclick = '$.deleteNewSpecialprice(this)')
	{
		ob_start();
			Admin_Form_Entity::factory('Div')
				->class('no-padding add-remove-property margin-top-23 pull-left')
				->add(
					Admin_Form_Entity::factory('Div')
						->class('btn btn-palegreen')
						->add(Admin_Form_Entity::factory('Code')->html('<i class="fa fa-plus-circle close"></i>'))
						->onclick("{$addFunction}('{$windowId}', this);")
				)
				->add(
					Admin_Form_Entity::factory('Div')
						->class('btn btn-darkorange btn-delete')
						->add(Admin_Form_Entity::factory('Code')->html('<i class="fa fa-minus-circle close"></i>'))
						->onclick($deleteOnclick)
				)
				->execute();

		return Admin_Form_Entity::factory('Code')->html(ob_get_clean());
	}

	static public function onAfterIndexing($model, $args)
	{
		list($oSearch_Page) = $args;

		$oSiteAlias = $model->Shop->Site->getCurrentAlias();

		$url = ($model->Shop->Structure->https ? 'https://' : 'http://')
			. $oSiteAlias->name;

		$sPath = $url . $model->Shop->Structure->getPath() . ($model->shop_group_id ? $model->Shop_Group->getPath() : NULL) . $model->path . '/';

		$oSearch_Page->url = $sPath;
	}

	static public function onBeforeGetPath($object)
	{
		$site_id = $object->Shop->site_id;

		$aConfig = Core::$config->get('asmp_filter_config');
		$aConfig = Core_Array::get($aConfig, $site_id, $aConfig);

		if(isset($aConfig['custom_url']) && $aConfig['custom_url'] == 1)
		{
			$path = Core_Array::get($aConfig, 'custom_path','');
			$path = Core_Str::trimUri($path);

			$sPath = ($object->path == ''
				? $object->id
				: rawurlencode($object->path)) . '/';

			return strlen($path) ? ($path . '/' . $sPath) : $sPath;
		}
	}
}