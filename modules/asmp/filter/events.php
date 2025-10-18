<?php

if(Core::moduleIsActive('asmp_filter'))
{
	Core_Event::attach('shop_item.onBeforeGetPath', array('ASMP_Filter_Observer', 'onBeforeGetPath'));
}