{* ASMP filter *}

{$oShop = $controller->getEntity()}
{$group = $controller->group}
{$aPath = $controller->getPath()}

{* Show shop system groups *}
{function name=showGroups parentId=0}
	{if isset($aShop_Groups[$parentId])}
		{foreach $aShop_Groups[$parentId] as $oShop_Group}
			<a class="nav-link{if $group == $oShop_Group->id} active{/if}" href="{$oShop_Group->Shop->Structure->getPath()|escape}{$oShop_Group->getPath()|escape}">
				{$oShop_Group->name|escape}
			</a>
			<div class="pl-3">
				{showGroups parentId=$oShop_Group->id}
			</div>
		{/foreach}
	{/if}
{/function}

{* Show Filter list items *}
{function name=showFilterListItem aItemFilterProperty=array() aList_Items=array() oProperty=NULL}
	{if !is_null($oProperty)}

		{$filter = $aItemFilterProperty['filter']}

		{if isset($aItemFilterProperty['list_items'])}

			{foreach $aItemFilterProperty['list_items'] as $oList_Item}

				{$disable = $aItemFilterProperty['disable'][$oList_Item->id]|default:0}
				{$count = $aItemFilterProperty['count'][$oList_Item->id]|default:0}

				{$nodename = "property_{$oProperty->id}_{$oList_Item->id}"}

				{if $filter == 2 || $filter == 7}
					<option value="{$oList_Item->id}"{if isset(${$nodename})} selected{/if}{if $disable} class="filter_disabled" style="color:#e3e3e3;"{/if}>
						{$oList_Item->value} ({$count})
					</option>
				{elseif $filter == 3 || $filter == 4}

					{if $filter == 3}
						{$type = 'radio'}
					{else}
						{$type = 'checkbox'}
					{/if}

					<div class="custom-control custom-{$type}" data-filtersearchel="">
						<input class="custom-control-input" type="{$type}" value="{$oList_Item->id}" name="property_{$oProperty->id}{if $filter == 4}[]{/if}" id="property_{$oProperty->id}_{$oList_Item->id}" data-tooltipster="#label_property_{$oProperty->id}_{$oList_Item->id}"{if isset(${$nodename})} checked{/if}>

							<label class="custom-control-label{if $disable} filter_disabled{/if}" id="label_property_{$oProperty->id}_{$oList_Item->id}" for="property_{$oProperty->id}_{$oList_Item->id}" data-filtersearchtxt="">

								{$bg_color = ''}

								{if $oList_Item->icon !=''}
									{$bg_color = $oList_Item->icon}
								{elseif $oList_Item->color !=''}
									{$bg_color = $oList_Item->color}
								{elseif $oList_Item->image_small !=''}
									{$bg_color = "url(\"{$oList_Item->getHref()}{$oList_Item->image_small}\")"}
								{/if}

								{if $oProperty->tag_name == 'color' && $bg_color !=''}
									<span class="filter_list-color" style="background:{$bg_color|escape};"></span>
								{/if}

								{if isset($aItemFilterProperty['shop_filter_seo'][$oList_Item->id][1]) && !is_object($controller->filterSeo)}
									<a href="{$aPath['path']}{$aItemFilterProperty['shop_filter_seo'][$oList_Item->id][1]}/">{$oList_Item->value}</a>
								{else}
									<span>{$oList_Item->value}</span>
								{/if}

								<span class="filter_count">{$count}</span>
							</label>
						</input>
					</div>
				{/if}
			{/foreach}
			
		{/if}

	{/if}
{/function}

{* Show ASMP filter *}
{function name=showFilter}

	{$min_price_init = $min_price_init|default:0}
	{$max_price_init = $max_price_init|default:0}

	{if $min_price_init != $max_price_init && ($min_price_init > 0 || $max_price_init > 0)}
		<div class="filter_list-block">
			<div class="filter_list-title">Цена, {$oShop->Shop_Currency->sign}</div>
			<div class="filter_list-b">
				<div id="sliderPrice" class="slider_container"></div>
				<div class="filter_list-range" data-filterslider="#sliderPrice">
					<input class="form-control" name="price_from" size="5" type="text" value="{$price_from|default:''}" data-min="{$min_price_init}" data-tooltipster="#price_to" placeholder="от {number_format($min_price_init, 0, '', ' ')}"/>
					<input id="price_to" class="form-control" name="price_to" size="5" type="text" value="{$price_to|default:''}" data-max="{$max_price_init}" data-tooltipster="" placeholder="до {number_format($max_price_init, 0, '', ' ')}"/>
				</div>
			</div>
		</div>
	{/if}

	{if $controller->warehouseMode == 'all'}
		<div class="filter_list-block">
			<div class="filter_list-b">
				<div class="custom-control custom-switch">
					<input type="checkbox" class="custom-control-input" name="in_stock" value="1" id="in_stock" data-tooltipster="#label_in_stock"{if isset($in_stock)} checked{/if}/>
					<label class="custom-control-label filter_enable" id="label_in_stock" for="in_stock">Только в наличии</label>
				</div>
			</div>
		</div>
	{/if}

	{if $discountUse}
		<div class="filter_list-block">
			<div class="filter_list-b">
				<div class="custom-control custom-switch">
					<input type="checkbox" class="custom-control-input" name="in_discount" value="1" id="in_discount" data-tooltipster="#label_in_discount"{if isset($in_discount)} checked{/if}/>
					<label class="custom-control-label filter_enable" id="label_in_discount" for="in_discount">Товары со скидкой</label>
				</div>
			</div>
		</div>
	{/if}

	{$aProducerIDs = $controller->getProducerIDs()}
	{$aShop_Producers = $controller->getShopProducers()}

	{$aProducer_IDs = $aProducerIDs['init']}

	{if count($aShop_Producers) && !$controller->producer}
		<div class="filter_list-block">
			<div class="filter_list-title">Бренды</div>
			<div class="filter_list-b">
				<div class="filter-search{if count($aShop_Producers) < 20} d-none{/if}">
					<input class="form-control" placeholder="Поиск" data-filtersearch="#shopProducer" />
				</div>
				<div id="shopProducer" class="scroll_block">
					{foreach $aShop_Producers as $oShop_Producer}

						{$disable = 0}

						{if $controller->filterIsUsed() && !isset($aProducerIDs['filter'][$oShop_Producer->id])}
							{$disable = 1}
						{/if}

						{$count = 0}

						{if isset($aProducer_IDs[$oShop_Producer->id])}
							{$count = count($aProducer_IDs[$oShop_Producer->id])}
						{/if}

						{$nodename = "producer_id_{$oShop_Producer->id}"}

						<div class="custom-control custom-checkbox" data-filtersearchel="">
							<input class="custom-control-input" type="checkbox" value="{$oShop_Producer->id}" name="producer_id[]" id="producer_{$oShop_Producer->id}" data-tooltipster="#label_producer_{$oShop_Producer->id}"{if isset(${$nodename})} checked{/if}>

								<label class="custom-control-label{if $disable && !$onlyProducer} filter_disabled{/if}" id="label_producer_{$oShop_Producer->id}" for="producer_{$oShop_Producer->id}" data-filtersearchtxt="">
									{if $oShop_Producer->path !=''}
										<a href="{$aPath['path']}{$oShop_Producer->path|escape}/">
											{$oShop_Producer->name|escape}
										</a>
									{else}
										{$oShop_Producer->name|escape}
									{/if}

									<span class="filter_count">{$count}</span>
								</label>
							</input>
						</div>
					{/foreach}
				</div>
			</div>
		</div>
	{elseif $controller->producer}
		<input type="hidden" name="producer_id[]" value="{$controller->producer}" />
	{/if}

	{$min_weight_init = $min_weight_init|default:0}
	{$max_weight_init = $max_weight_init|default:0}
	
	{if $min_weight_init != $max_weight_init && ($min_weight_init > 0 || $max_weight_init > 0)}
		<div class="filter_list-block">
			<div class="filter_list-title">Вес, {$oShop->Shop_Measure->name}</div>
			<div class="filter_list-b">
				<div id="sliderWeight" class="slider_container"></div>
				<div class="filter_list-range" data-filterslider="#sliderWeight">
					<input class="form-control" name="weight_from" size="5" type="text" value="{$weight_from|default:''}" data-min="{$min_weight_init}" data-tooltipster="#weight_to" placeholder="от {$min_weight_init}"/>
					<input id="weight_to" class="form-control" name="weight_to" size="5" type="text" value="{$weight_to|default:''}" data-max="{$max_weight_init}" data-tooltipster="" placeholder="до {$max_weight_init}"/>
				</div>
			</div>
		</div>
	{/if}

	{$min_length_init = $min_length_init|default:0}
	{$max_length_init = $max_length_init|default:0}
	
	{if $min_length_init != $max_length_init && ($min_length_init > 0 || $max_length_init > 0)}
		<div class="filter_list-block">
			<div class="filter_list-title">Длина, {Core::_("Shop.size_measure_{$oShop->size_measure}")}</div>
			<div class="filter_list-b">
				<div id="sliderLength" class="slider_container"></div>
				<div class="filter_list-range" data-filterslider="#sliderLength">
					<input class="form-control" name="length_from" size="5" type="text" value="{$length_from|default:''}" data-min="{$min_length_init}" data-tooltipster="#length_to" placeholder="от {$min_length_init}"/>
					<input id="length_to" class="form-control" name="length_to" size="5" type="text" value="{$length_to|default:''}" data-max="{$max_length_init}" data-tooltipster="" placeholder="до {$max_length_init}"/>
				</div>
			</div>
		</div>
	{/if}

	{$min_width_init = $min_width_init|default:0}
	{$max_width_init = $max_width_init|default:0}
	
	{if $min_width_init != $max_width_init && ($min_width_init > 0 || $max_width_init > 0)}
		<div class="filter_list-block">
			<div class="filter_list-title">Ширина, {Core::_("Shop.size_measure_{$oShop->size_measure}")}</div>
			<div class="filter_list-b">
				<div id="sliderWidth" class="slider_container"></div>
				<div class="filter_list-range" data-filterslider="#sliderWidth">
					<input class="form-control" name="width_from" size="5" type="text" value="{$width_from|default:''}" data-min="{$min_width_init}" data-tooltipster="#width_to" placeholder="от {$min_width_init}"/>
					<input id="width_to" class="form-control" name="width_to" size="5" type="text" value="{$width_to|default:''}" data-max="{$max_width_init}" data-tooltipster="" placeholder="до {$max_width_init}"/>
				</div>
			</div>
		</div>
	{/if}

	{$min_height_init = $min_height_init|default:0}
	{$max_height_init = $max_height_init|default:0}
	
	{if $min_height_init != $max_height_init && ($min_height_init > 0 || $max_height_init > 0)}
		<div class="filter_list-block">
			<div class="filter_list-title">Высота, {Core::_("Shop.size_measure_{$oShop->size_measure}")}</div>
			<div class="filter_list-b">
				<div id="sliderHeight" class="slider_container"></div>
				<div class="filter_list-range" data-filterslider="#sliderHeight">
					<input class="form-control" name="height_from" size="5" type="text" value="{$height_from|default:''}" data-min="{$min_height_init}" data-tooltipster="#height_to" placeholder="от {$min_height_init}"/>
					<input id="height_to" class="form-control" name="height_to" size="5" type="text" value="{$height_to|default:''}" data-max="{$max_height_init}" data-tooltipster="" placeholder="до {$max_height_init}"/>
				</div>
			</div>
		</div>
	{/if}

	{$aItemFilterProperties = $controller->getItemFilterProperties()}

	{foreach $aItemFilterProperties as $aItemFilterProperty}

		{$oProperty = $aItemFilterProperty[0]}
		{$filter = $aItemFilterProperty[1]['filter']}

		{$nodename = "property_{$oProperty->id}"}
		{$nodename_from = "property_{$oProperty->id}_from"}
		{$nodename_to = "property_{$oProperty->id}_to"}

		<div class="filter_list-block">
			{if !in_array($filter, array(5,6))}
				<div class="filter_list-title">
					{$oProperty->name}
					{if isset($aItemFilterProperty[1]['shop_measure'])}
						, {$aItemFilterProperty[1]['shop_measure']->name}
					{/if}
					{if $oProperty->description !=''}
						<span class="prop_question" data-toggle="tooltip" data-placement="right" data-html="true" title="{$oProperty->description}">?</span>
					{/if}
				</div>
			{elseif $filter == 6}

				{$min_init = $aItemFilterProperty[1]['min_init']}
				{$max_init = $aItemFilterProperty[1]['max_init']}

				{$has_init = $min_init != $max_init and ($min_init > 0 or $max_init > 0)}

				{if $has_init}
					<div class="filter_list-title">
						{$oProperty->name}
						{if isset($aItemFilterProperty[1]['shop_measure'])}
							, {$aItemFilterProperty[1]['shop_measure']->name}
						{/if}
						{if $oProperty->description !=''}
							<span class="prop_question" data-toggle="tooltip" data-placement="right" data-html="true" title="{$oProperty->description}">?</span>
						{/if}
					</div>
				{/if}
			{/if}

			<div class="filter_list-b">
				{* Отображаем диапазон *}
				{if $filter == 1 && $oProperty->type == 20}

					{$min_init = $aItemFilterProperty[1]['min_init']}
					{$max_init = $aItemFilterProperty[1]['max_init']}

					<div id="rangeSlider{$oProperty->id}" class="range_container">
						<input type="text" class="form-control" name="property_{$oProperty->id}" data-tooltipster="#rangeSlider{$oProperty->id}" data-filterrange="" data-min="{$min_init}" data-max="{$max_init}" value="{if isset(${$nodename}) }{${$nodename}}{else}{floor(($min_init + $max_init) / 2)}{/if}" data-step="1" data-grid-num="{$max_init - $min_init}"/>
					</div>
				{* Отображаем список select *}
				{elseif $filter == 2}
					<select class="form-control" name="property_{$oProperty->id}" data-tooltipster="">
						<option value="0">...</option>
						{if isset($aItemFilterProperty[1]['list_items'])}
							{showFilterListItem aItemFilterProperty=$aItemFilterProperty[1] oProperty=$oProperty}
						{/if}
					</select>
				{* Отображаем переключатели radio *}
				{elseif $filter == 3}
					<div class="custom-control custom-radio">
						<input class="custom-control-input" type="radio" name="property_{$oProperty->id}" value="0" id="id_prop_radio_{$oProperty->id}_0" data-tooltipster="#label_prop_radio_{$oProperty->id}_0"/>
						<label id="label_prop_radio_{$oProperty->id}_0" for="id_prop_radio_{$oProperty->id}_0" class="custom-control-label filter_enable">Любой вариант</label>
					</div>

					{if isset($aItemFilterProperty[1]['list_items'])}
						{showFilterListItem aItemFilterProperty=$aItemFilterProperty[1] oProperty=$oProperty}
					{/if}
				{* Отображаем список checkbox *}
				{elseif $filter == 4}
					<div class="filter-search"{if count($aItemFilterProperty[1]['list_items']) < 20 } style="display: none;"{/if}>
						<input class="form-control" placeholder="Поиск" data-filtersearch="#property{$oProperty->id}" />
					</div>
					<div id="property{$oProperty->id}" class="scroll_block">
						{if isset($aItemFilterProperty[1]['list_items'])}
							{showFilterListItem aItemFilterProperty=$aItemFilterProperty[1] oProperty=$oProperty}
						{/if}
					</div>
				{* Отображаем checkbox *}
				{elseif $filter == 5}
					{$disable = isset($aItemFilterProperty[1]['disable'])}
					{$count = isset($aItemFilterProperty[1]['count'])}
					<div class="custom-control custom-checkbox">
						<input class="custom-control-input" type="checkbox" name="property_{$oProperty->id}" id="property_{$oProperty->id}" value="1" data-tooltipster="#label_property_{$oProperty->id}"{if isset(${$nodename})} checked{/if}/>
						<label id="label_property_{$oProperty->id}" for="property_{$oProperty->id}" class="custom-control-label{if $disable} filter_disabled{/if}">
							{$oProperty->name}
							{if $count}
								<span class="filter_count">{$count}</span>
							{/if}
						</label>
					</div>
				{* Отображаем "от и до" *}
				{elseif $filter == 6}

					{if $has_init}

						<div id="sliderProperty{$oProperty->id}" class="slider_container"></div>
						<div class="filter_list-range" data-filterslider="#sliderProperty{$oProperty->id}">
							<input class="form-control" name="property_{$oProperty->id}_from" size="5" type="text" value="{if isset(${$nodename_from})}{${$nodename_from}}{/if}" data-min="{$min_init}" data-tooltipster="#property_{$oProperty->id}_to" placeholder="от {$min_init}{if isset($aItemFilterProperty[1]['shop_measure'])} {$aItemFilterProperty[1]['shop_measure']->name}{/if}"/>
							<input id="property_{$oProperty->id}_to" class="form-control" name="property_{$oProperty->id}_to" size="5" type="text" value="{if isset(${$nodename_to})}{${$nodename_to}}{/if}" data-max="{$max_init}" data-tooltipster="" placeholder="до {$max_init}{if isset($aItemFilterProperty[1]['shop_measure'])} {$aItemFilterProperty[1]['shop_measure']->name}{/if}"/>
						</div>

						{if isset($aItemFilterProperty[1]['presets']) }
							<div class="property_presets mt-3">
								<div class="custom-control custom-radio">
									<input class="custom-control-input" type="radio" name="property_preset_{$oProperty->id}" value="|" data-preset="property_{$oProperty->id}" id="property_preset_{$oProperty->id}_0" data-tooltipster="#label_property_preset_{$oProperty->id}_0">
										<label class="custom-control-label filter_enable" id="label_property_preset_{$oProperty->id}_0" for="property_preset_{$oProperty->id}_0">
											<span>Все</span>
										</label>
									</input>
								</div>

								{foreach $aItemFilterProperty[1]['presets'] as $oProperty_Preset}

									{if $oProperty_Preset->from > 0}
										{$from = $oProperty_Preset->from}
									{else}
										{$from = $min_init}
									{/if}

									{if $oProperty_Preset->to > 0}
										{$to = $oProperty_Preset->to}
									{else}
										{$to = $max_init}
									{/if}

									<div class="custom-control custom-radio">
										<input class="custom-control-input" type="radio" name="property_preset_{$oProperty->id}" value="{$from}|{$to}" data-preset="property_{$oProperty->id}" id="property_preset_{$oProperty->id}" data-tooltipster="#label_property_preset_{$oProperty->id}">
											<label class="custom-control-label filter_enable" id="label_property_preset_{$oProperty->id}" for="property_preset_{$oProperty->id}">
												<span>{$oProperty_Preset->name}</span>
											</label>
										</input>
									</div>
								{/foreach}
							</div>
						{/if}
					{/if}
				{* Отображаем список select multiple *}
				{elseif $filter == 7}
					<select class="form-control" name="property_{$oProperty->id}[]" multiple="multiple" data-tooltipster="">
						{if isset($aItemFilterProperty[1]['list_items'])}
							{showFilterListItem aItemFilterProperty=$aItemFilterProperty[1] oProperty=$oProperty}
						{/if}
					</select>
				{/if}
			</div>
		</div>
	{/foreach}

	<div class="filter_list-action">
		<button class="btn btn-theme btn-block" type="submit">Применить</button>
		<button class="btn btn-light btn-block" type="button" onclick="location='{$aPath['path']}{$aPath['tag_path']}'">Сбросить</button>
	</div>
{/function}

{$aShop_Groups = $controller->getShopGroups()}

{if isset($aShop_Groups[0]) && count($aShop_Groups[0])}
	<div class="mb-sm-3 d-none d-md-block">
		<div class="categories_list">
			<div class="category_list-title">Категории</div>
			<nav class="nav flex-column">
				{showGroups parentId=0}
			</nav>
		</div>
	</div>
	<hr class="d-none d-md-block" />
{/if}
<button class="btn btn-block d-block d-md-none toggle_filter">
	<svg xmlns="http://www.w3.org/2000/svg" width="19" viewBox="0 0 19 18"><g transform="translate(-286 -3753)"><rect width="19" height="2" rx="1" transform="translate(286 3754)"/><rect width="19" height="2" rx="1" transform="translate(286 3761)"/><rect width="19" height="2" rx="1" transform="translate(286 3768)"/><circle cx="2" cy="2" r="2" transform="translate(289 3760)"/><circle cx="2" cy="2" r="2" transform="translate(297 3767)"/><circle cx="2" cy="2" r="2" transform="translate(299 3753)"/></g></svg> Фильтры
</button>
<div class="mb-sm-3 hc_sticky mfilter">
	<button class="btn d-block d-md-none mfilter-close toggle_filter">
		<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 11.422 11.422" fill="currentColor">
			<path d="M5.715 7.129l-4.3 4.293L0 10l4.3-4.289L0 1.422 1.418 0l4.3 4.3 4.3-4.3 1.41 1.422-4.299 4.289L11.422 10l-1.41 1.418z"></path>
		</svg>
	</button>
	<div class="filters_list">
		<form method="get" action="{$aPath['path']}{$aPath['tag_path']}" data-asmpfilter="aside" data-filterchange="">
			{showFilter}
		</form>
	</div>
</div>