<?php

defined('HOSTCMS') || exit('HostCMS: access denied.');

class Property_Preset_Model extends Core_Entity
{
	protected $_marksDeleted = NULL;

	protected $_belongsTo = array(
		'property' => array(),
	);

	protected $_preloadValues = array(
		'from' => 0,
		'to' => 0,
	);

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
		return $this;
	}
}