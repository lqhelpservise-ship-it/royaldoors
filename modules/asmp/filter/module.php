<?php

defined('HOSTCMS') || exit('HostCMS: access denied.');

/**
 * ASMP_Filter_Module Module.
 *
 * @package HostCMS
 * @subpackage ASMP_Filter_Module
 * @version 6.x
 * @author art studio Morozov&Pimnev
 * @copyright © 2023 Арт-студия "Морозов и Пимнев" (art studio Morozov&Pimnev LLC), http://www.morozovpimnev.ru
 */
class ASMP_Filter_Module extends Core_Module
{
	public $version = '4.0';

	public $date = '2023-10-11';

	protected $_options = array(
		'custom_url' => array(
			'type' => 'checkbox',
			'default' => FALSE
		),
		'custom_path' => array(
			'type' => 'input',
			'default' => 'good',
		),
	);

	public function getOptions()
	{
		Core_Event::notify(get_class($this) . '.onBeforeGetOptions', $this, array($this->_options));

		$aConfig = Core_Config::instance()->get($this->_moduleName . '_config', array());
		$aConfig = Core_Array::get($aConfig, CURRENT_SITE, $aConfig);

		foreach ($this->_options as $option => $arr)
		{
			isset($aConfig[$option]) && $this->_options[$option]['value'] = $aConfig[$option];
		}

		return $this->_options;
	}

	public function setOptions($data)
	{
		Core_Event::notify(get_class($this) . '.onBeforeSetOptions', $this, array($this->_options));

		$aConfig = Core_Config::instance()->get($this->_moduleName . '_config', array());

		foreach ($this->_options as $option => $arr)
		{
			$aConfig[CURRENT_SITE][$option] = Core_Array::get($data, 'option_' . $option);
		}

		Core_Config::instance()->set($this->_moduleName . '_config', $aConfig);

		return $this;
	}

	protected $_moduleName = 'asmp_filter';

	public function __construct()
	{
		parent::__construct();

		Core_Skin::instance()->addJs('/hostcmsfiles/asmp_filter/script.js');

		if(Core_Auth::logged())
		{
			Core_I18n::instance()->expandLng('property', array('type20' => 'Диапазон'));

			Core_I18n::instance()->expandLng(
				'shop', array(
					'seo_producer_title_template' => 'Шаблон title',
					'seo_producer_description_template' => 'Шаблон description',
					'seo_producer_keywords_template' => 'Шаблон keywords',
					'seo_filter_title_template' => 'Шаблон title',
					'seo_filter_description_template' => 'Шаблон description',
					'seo_filter_keywords_template' => 'Шаблон keywords',
				)
			);

			Core_Event::attach('Admin_Form_Action_Controller_Type_Edit.onBeforeExecute', array('ASMP_Filter_Observer', 'onBeforeExecute'));
			Core_Event::attach('Admin_Form_Action_Controller_Type_Edit.onAfterRedeclaredPrepareForm', array('ASMP_Filter_Observer', 'onAfterRedeclaredPrepareForm'));

			Core_Event::attach('shop_filter_seo.onCalladminName', array('ASMP_Filter_Observer', 'onCalladminName'));
			Core_Event::attach('shop_filter_seo.onAfterIndexing', array('ASMP_Filter_Observer', 'onAfterIndexing'));

			Core_Event::attach('Property_Controller_Edit.onAfterPrepareForm', array('ASMP_Filter_Observer', 'onAfterPrepareForm'));
			Core_Event::attach('Property_Controller_Tab.onSetPropertyType', array('ASMP_Filter_Observer', 'onSetPropertyType'));
			Core_Event::attach('Property_Controller_Tab.onApplyObjectProperty', array('ASMP_Filter_Observer', 'onApplyObjectProperty'));

			Core_Event::attach('Admin_Form_Action_Controller_Type_Edit.onAfterApplyObjectProperty', array('ASMP_Filter_Observer', 'onAfterApplyObjectProperty'));
		}

		Core_Event::attach('property.onAfterRelations', array('ASMP_Filter_Observer', 'onAfterRelations'));
		Core_Event::attach('shop_item.onBeforeSelectModifications', array('ASMP_Filter_Observer', 'onBeforeSelectModifications'));

		Core_Event::attach('Structure_Controller_Breadcrumbs.onBeforeRedeclaredShow', array('ASMP_Filter_Observer', 'onBeforeRedeclaredShow'));
		Core_Event::attach('Structure_Controller_Breadcrumbs.onBeforeAddShopGroups', array('ASMP_Filter_Observer', 'onBeforeAddShopGroups'));
		Core_Event::attach('Structure_Controller_Breadcrumbs.onBeforeAddStructure', array('ASMP_Filter_Observer', 'onBeforeAddStructure'));
	}

	public function install()
	{
		//START_Admin_Form
		$oAdmin_Form = Core_Entity::factory('Admin_Form')->getById(274, FALSE); // SEO-фильтр

		if (!is_null($oAdmin_Form))
		{
			/**
			 * Создаем поле формы
			 */
			$oAdmin_Form_Field = $oAdmin_Form->Admin_Form_Fields->getByName('adminName', FALSE);

			if(is_null($oAdmin_Form_Field))
			{
				$oAdmin_Word = Core_Entity::factory('Admin_Word')->save();

				$oAdmin_Word_Value_RU = Core_Entity::factory('Admin_Word_Value');
				$oAdmin_Word_Value_RU->admin_language_id = 1;
				$oAdmin_Word_Value_RU->name = 'Умные фильтры';
				$oAdmin_Word->add($oAdmin_Word_Value_RU);

				$oAdmin_Word_Value_EN = Core_Entity::factory('Admin_Word_Value');
				$oAdmin_Word_Value_EN->admin_language_id = 2;
				$oAdmin_Word_Value_EN->name = 'Smart filters';
				$oAdmin_Word->add($oAdmin_Word_Value_EN);

				$oAdmin_Word_Value_UA = Core_Entity::factory('Admin_Word_Value');
				$oAdmin_Word_Value_UA->admin_language_id = 3;
				$oAdmin_Word_Value_UA->name = 'Розумні фільтри';
				$oAdmin_Word->add($oAdmin_Word_Value_UA);

				$oAdmin_Form_Field = Core_Entity::factory('Admin_Form_Field');
				$oAdmin_Form_Field->admin_word_id = $oAdmin_Word->id;
				$oAdmin_Form_Field->name = 'adminName';
				$oAdmin_Form_Field->sorting = '20';
				$oAdmin_Form_Field->type = '10';
				$oAdmin_Form_Field->view = '2';
				$oAdmin_Form_Field->filter_type = '1';
				$oAdmin_Form->add($oAdmin_Form_Field);
			}
		}
		//FINISH_Admin_Form

		$oModule = Core_Entity::factory('Module')->getByPath($this->_moduleName, FALSE);
        !is_null($oModule) && $oModule->indexing(0)->save();

        self::moduleInstall();
	}

	static public function moduleInstall($update = FALSE)
    {
        $tmpDir = Market_Controller::instance()->tmpDir;

        if(!$tmpDir || !is_dir($tmpDir))
            return ;

        $tmpDir = $tmpDir . DIRECTORY_SEPARATOR;

        $aOptions = Market_Controller::instance()->options;

        !$update && $update = isset($aOptions['market_update']);

        $aConfig = array();

        $oSite = Core_Entity::factory('Site', Core_Array::get($aOptions, 'market_site_id', CURRENT_SITE));
    }

	public function uninstall(){}
}