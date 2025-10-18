<?php

defined('HOSTCMS') || exit('HostCMS: access denied.');

class Property_Value_Range_Model extends Core_Entity
{
	protected $_modelName = 'property_value_range';

	protected $_marksDeleted = NULL;

	protected $_nameColumn = 'id';

	protected $_belongsTo = array(
		'property' => array(),
	);

	protected $_forbiddenTags = array(
		'entity_id'
	);

	protected $_tagName = 'property_value';

	public function getXml()
	{
		Core_Event::notify($this->_modelName . '.onBeforeRedeclaredGetXml', $this);

		$this->_prepareData();

		return parent::getXml();
	}

	public function getStdObject($attributePrefix = '_')
	{
		Core_Event::notify($this->_modelName . '.onBeforeRedeclaredGetStdObject', $this);

		$this->_prepareData();

		return parent::getStdObject($attributePrefix);
	}

	protected function _prepareData()
	{
		$oProperty = $this->Property;

		$this->clearXmlTags()
			->addXmlTag('property_dir_id', $this->Property->property_dir_id)
			->addXmlTag('tag_name', $oProperty->tag_name);

		return $this;
	}
}