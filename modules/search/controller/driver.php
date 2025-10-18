<?php

defined('HOSTCMS') || exit('HostCMS: access denied.');

/**
 * Search.
 *
 * @package HostCMS
 * @subpackage Search
 * @version 7.x
 * @author Hostmake LLC
 * @copyright © 2005-2022 ООО "Хостмэйк" (Hostmake LLC), http://www.hostcms.ru
 */
abstract class Search_Controller_Driver extends Core_Servant_Properties {
	/**
	 * Allowed object properties
	 * @var array
	 */
	protected $_allowedProperties = array(
		'site',
		'offset',
		'page',
		'limit',
		'modules',
		'inner',
		'total',
		'orderField', // weight, datetime
		'orderDirection',
	);

	/**
	 * Remove all indexed data
	 * @return self
	 */
	abstract public function truncate();

	/**
	 * Get pages count
	 * @param int $site_id site ID
	 * @return string count of pages
	 */
	abstract protected function getPageCount($site_id);

	/**
	 * Find
	 * @param string $query Search query
	 * @return array Array of Search_Page_Model
	 * @hostcms-event Search_Controller_Hostcms.onBeforeExecuteFind
	 */
	abstract public function find($query);

	/**
	 * Config
	 * @var array
	 */
	protected $_config = array();

	/**
	 * Constructor
	 * @param array $aConfig
	 */
	public function __construct($aConfig)
	{
		parent::__construct();

		$this->setConfig($aConfig);

		$this->orderField = 'weight';
		$this->orderDirection = 'DESC';
	}

	/**
	 * Set config
	 * @param array $aConfig
	 * @return self
	 */
	public function setConfig($aConfig)
	{
		$this->_config = $aConfig;
		return $this;
	}

	/**
	 * @var string
	 */
	protected $_asObject = 'Search_Page_Model';

	/**
	 * Set object
	 * @return self
	 */
	public function asObject($objectName)
	{
		$this->_asObject = $objectName;
		return $this;
	}
}