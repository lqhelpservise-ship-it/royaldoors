<?php

defined('HOSTCMS') || exit('HostCMS: access denied.');

class ASMP_Filter_Controller
{
	static public $aTypes = array(
		0 => 'int', // Целое число
		1 => 'string', // Строка
		2 => 'file', // Файл
		3 => 'int', // Список
		4 => 'text', // Большое текстовое поле
		5 => 'int', // Элемент информационной системы
		6 => 'text', // Визуальный редактор
		7 => 'int', // Флажок
		8 => 'datetime', // Дата
		9 => 'datetime', // Дата-время
		10 => 'string', // Скрытое поле
		11 => 'float', // Число с плавающей запятой
		12 => 'int', // Товар интернет-магазина
		13 => 'int', // Группа информационной системы
		14 => 'int', // Группа интернет-магазина
		20 => 'float', // Диапазон
	);

	static public $checkboxValues = array('1','ЕСТЬ','ДА');

	static public function string2int($oProperty, $fromTableName = 'property_value_strings')
	{
		$message = NULL;

		$toTableName = 'property_value_ints';

		$update = $fromTableName == $toTableName;

		$oSite = Core_Entity::factory('Site', CURRENT_SITE);

		$oCore_QueryBuilder_Select = Core_QueryBuilder::select('property_id','entity_id','value')
			->from($fromTableName)
			->where('property_id', '=', $oProperty->id);

		$update && $oCore_QueryBuilder_Select->select('id');

		$aRows = $oCore_QueryBuilder_Select->execute()->asAssoc()->result();

		if(!count($aRows))
			return NULL;

		switch ($oProperty->type)
		{
			case 3: // Список
				if (!Core::moduleIsActive('list'))
					return NULL;

				$oList = NULL;

				if($oProperty->list_id)
				{
					$oList = $oProperty->List;
				}
				else
				{
					$oList = $oSite->Lists->getByName($oProperty->name,FALSE);

					if(is_null($oList))
					{
						$oList = Core_Entity::factory('List');
						$oList->name = $oProperty->name;
						$oList->site_id = $oSite->id;
						$oList->save();
					}

					$oProperty->list_id = $oList->id;
					$oProperty->save();

					$listName = Core_Str::escapeJavascriptVariable($oList->name);

					ob_start();
					Core::factory('Core_Html_Entity_Script')
						->value("$.setListProp({$oList->id}, '{$listName}');")
						->execute();
					$message = ob_get_clean();
				}

				if(!is_null($oList))
				{
					foreach ($aRows as $key => $row)
					{
						$value = trim($row['value']);

						$val = NULL;

						if($update)
						{
							$oList_Item = $oList->List_Items->getById($value, FALSE);

							$val = $oList_Item->value;
						}
						else
						{
							$oList_Item = $oList->List_Items->getByValue($value, FALSE);

							if(is_null($oList_Item))
							{
								$oList_Item = Core_Entity::factory('List_Item');
								$oList_Item->value = $value;
								$oList_Item->list_id = $oList->id;
								$oList_Item->save();
							}

							$val = $oList_Item->id;
						}

						if(!is_null($val))
						{
							$aRows[$key]['value'] = $val;
						}
						else
						{
							unset($aRows[$key]);
						}
					}
				}
				break;
			case 5: // Элемент информационной системы
			case 12: // Товар интернет-магазина
			case 13: // Группа информационной системы
			case 14: // Группа интернет-магазина

				$aModels = array(
					5 => array('informationsystem_items','informationsystems','informationsystem_id'),
					12 => array('shop_items','shops','shop_id'),
					13 => array('informationsystem_groups','informationsystems','informationsystem_id'),
					14 => array('shop_groups','shops','shop_id'),
				);

				$aTables = Core_Array::get($aModels, $oProperty->type);

				if(is_null($aTables) || !is_array($aTables) || count($aTables) !=3)
					return NULL;

				foreach ($aRows as $key => $row)
				{
					$value = intval($row['value']);

					if($value)
					{
						$oCore_QueryBuilder_Select = Core_QueryBuilder::select($aTables[0].'.id')
							->from($aTables[0])
							->join($aTables[1], $aTables[1].'.id', '=', $aTables[0].'.'.$aTables[2], array(
								array('AND' => array($aTables[1].'.site_id','=',$oSite->id))
							))
							->where($aTables[0].'.id','=',$value);

						$res = $oCore_QueryBuilder_Select->execute()->asAssoc()->current();

						if($res)
						{
							$aRows[$key]['value'] = $res['id'];
						}
						elseif($update)
						{
							$aRows[$key]['value'] = 0;
						}
						else
						{
							unset($aRows[$key]);
						}
					}
				}
				break;
			case 7: // Флажок
				foreach ($aRows as $key => $row)
				{
					$value = mb_strtoupper(trim($row['value']));

					$aRows[$key]['value'] = in_array($value, self::$checkboxValues) ? 1 : 0;
				}
				break;
			case 0: // Целое число
			default:
				foreach ($aRows as $key => $row)
				{
					$aRows[$key]['value'] = intval(Shop_Controller::convertDecimal($row['value']));
				}
		}

		if($update)
		{
			self::update($aRows, $fromTableName);
		}
		else
		{
			$result = self::insert($aRows, $toTableName);

			if($result)
			{
				Core_QueryBuilder::delete($fromTableName)
					->lowPriority()
					->quick()
					->ignore()
					->where('property_id', '=', $oProperty->id)
					->execute();
			}
		}

		return $message;
	}

	static public function int2int($oProperty)
	{
		return self::string2int($oProperty, 'property_value_ints');
	}

	static public function float2int($oProperty)
	{
		return self::string2int($oProperty, 'property_value_floats');
	}

	static public function string2float($oProperty, $oBeforeProperty = NULL, $fromTableName = 'property_value_strings')
	{
		$message = NULL;

		$toTableName = 'property_value_floats';

		$update = $fromTableName == $toTableName;

		$oSite = Core_Entity::factory('Site', CURRENT_SITE);

		$oCore_QueryBuilder_Select = Core_QueryBuilder::select('property_id','entity_id','value')
			->from($fromTableName)
			->where('property_id', '=', $oProperty->id);

		$update && $oCore_QueryBuilder_Select->select('id');

		$aRows = $oCore_QueryBuilder_Select->execute()->asAssoc()->result();

		if(!count($aRows))
			return NULL;
		
		switch ($oProperty->type)
		{
			case 11: // Число с плавающей запятой
			case 20: // Диапазон
			default:
				if(!is_null($oBeforeProperty))
				{
					switch ($oBeforeProperty->type)
					{
						case 3: // Список
							if (!Core::moduleIsActive('list'))
								return NULL;

							foreach ($aRows as $key => $row)
							{
								$oList_Item = Core_Entity::factory('List_Item')->find($row['value']);

								if(!is_null($oList_Item->id))
								{
									$aRows[$key]['value'] = $oList_Item->value;
								}
								else
								{
									unset($aRows[$key]);
								}
							}
							break;
					}
				}
				
				foreach ($aRows as $key => $row)
				{
					$aRows[$key]['value'] = floatval(Shop_Controller::convertDecimal($row['value']));
				}
		}

		if($update)
		{
			self::update($aRows, $fromTableName);
		}
		else
		{
			$result = self::insert($aRows, $toTableName);

			if($result)
			{
				Core_QueryBuilder::delete($fromTableName)
					->lowPriority()
					->quick()
					->ignore()
					->where('property_id', '=', $oProperty->id)
					->execute();
			}
		}

		return $message;
	}

	static public function int2float($oProperty, $oBeforeProperty = NULL)
	{
		self::string2float($oProperty, $oBeforeProperty, 'property_value_ints');
	}

	static public function int2string($oProperty, $oBeforeProperty = NULL, $fromTableName = 'property_value_ints')
	{
		$message = NULL;

		$toTableName = 'property_value_strings';

		$update = $fromTableName == $toTableName;

		$oSite = Core_Entity::factory('Site', CURRENT_SITE);

		$oCore_QueryBuilder_Select = Core_QueryBuilder::select('property_id','entity_id','value')
			->from($fromTableName)
			->where('property_id', '=', $oProperty->id);

		$update && $oCore_QueryBuilder_Select->select('id');

		$aRows = $oCore_QueryBuilder_Select->execute()->asAssoc()->result();

		if(!count($aRows))
			return NULL;

		if(!is_null($oBeforeProperty))
		{
			switch ($oBeforeProperty->type)
			{
				case 3: // Список
					if (!Core::moduleIsActive('list'))
						return NULL;

					foreach ($aRows as $key => $row)
					{
						$oList_Item = Core_Entity::factory('List_Item')->find($row['value']);

						if(!is_null($oList_Item->id))
						{
							$aRows[$key]['value'] = $oList_Item->value;
						}
						else
						{
							unset($aRows[$key]);
						}
					}
					break;
			}

			foreach ($aRows as $key => $row)
			{
				$aRows[$key]['value'] = sprintf('"%s"', $row['value']);
			}
		}

		if($update)
		{
			self::update($aRows, $fromTableName);
		}
		else
		{
			$result = self::insert($aRows, $toTableName);

			if($result)
			{
				Core_QueryBuilder::delete($fromTableName)
					->lowPriority()
					->quick()
					->ignore()
					->where('property_id', '=', $oProperty->id)
					->execute();
			}
		}

		return $message;
	}

	static public function float2string($oProperty, $oBeforeProperty = NULL)
	{
		self::int2string($oProperty, $oBeforeProperty, 'property_value_floats');
	}

	static public function update($aRows, $tableName)
	{
		foreach ($aRows as $row)
		{
			$oCore_QueryBuilder_Update = Core_QueryBuilder::update($tableName)
				->set('value', $row['value'])
				->where('id', '=', $row['id'])
				->execute();
		}
	}

	static public function insert($aRows, $tableName)
	{
		if(count($aRows))
		{
			$sInsertInto = "INSERT INTO {$tableName} (property_id, entity_id, value) VALUES ";

			$query = $content = '';
			$iCounter = 0;

			foreach ($aRows as $row)
			{
				$iCounter % 100 == 0
					? $content .= ($iCounter == 0 ? $sInsertInto : ";\r\n" . $sInsertInto)
					: $content .= ", ";

				$content .= "(" . implode(',', $row) . ")";

				$iCounter++;
			}

			$query .= $content . ";\r\n";

			try
			{
				$oCore_DataBase = Core_DataBase::instance()
					->setQueryType(1)
					->query($query);

				return TRUE;

			} catch (Exception $e) {
	    		echo $e->getMessage() . "\n";
	    		return FALSE;
			}
		}

		return TRUE;
	}
}