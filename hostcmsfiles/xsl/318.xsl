<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>

	<xsl:decimal-format name="my" decimal-separator="," grouping-separator=" "/>

	<!-- Получаем ID родительской группы и записываем в переменную $group -->
	<xsl:variable name="group" select="/shop/group"/>

	<!--Текущая группа-->
	<xsl:variable name="current_group" select="/shop//shop_group[@id = $group]"/>

	<!--Родительская группа-->
	<xsl:variable name="parent_group" select="/shop//shop_group[parent_id = $group]"/>

	<xsl:variable name="shop_filter_seo" select="/shop/shop_filter_seo"/>

	<!--Путь к текущей группе-->
	<xsl:variable name="path">
		<xsl:choose>
			<xsl:when test="$group &gt; 0"><xsl:value-of select="$current_group/url"/></xsl:when>
			<xsl:otherwise><xsl:value-of select="/shop/url"/></xsl:otherwise>
		</xsl:choose>
	</xsl:variable>

	<!-- дополнение пути для action, если выбрана метка -->
	<xsl:variable name="tag_path">
		<xsl:if test="/shop/tag">tag/<xsl:value-of select="/shop/tag[1]/urlencode"/>/</xsl:if>
	</xsl:variable>

	<xsl:variable name="all_property" select="/shop/shop_item_property_filters//property"/>

	<xsl:template match="/">
		<div class="left-block-widget">
			<h4>Фильтр</h4>

			<div class="block-content">
				<xsl:apply-templates select="shop"/>
			</div>
		</div>
	</xsl:template>

	<xsl:template match="shop">
		<form method="get" action="{$path}{$tag_path}" data-asmpfilter="aside" data-filterchange="">
			<div class="filter">
				<xsl:if test="min_price_init != max_price_init and (min_price_init > 0 or max_price_init > 0)">
					<div class="margin-bottom-10" style="font-weight:bold;">Цена, <xsl:value-of select="shop_currency/name"/></div>
					<div class="input-group" data-filterslider="#sliderPrice">
						<span class="input-group-addon">от: </span>
						<input class="form-control" name="price_from" size="5" type="text" value="{min_price_init}" data-min="{min_price_init}" data-tooltipster="#price_to">
							<xsl:if test="price_from">
								<xsl:attribute name="value"><xsl:value-of select="price_from"/></xsl:attribute>
							</xsl:if>
						</input>
						<span class="input-group-addon">до: </span>
						<input id="price_to" class="form-control" name="price_to" size="5" type="text" value="{max_price_init}" data-max="{max_price_init}" data-tooltipster="">
							<xsl:if test="price_to">
								<xsl:attribute name="value"><xsl:value-of select="price_to"/></xsl:attribute>
							</xsl:if>
						</input>
					</div>

					<div id="sliderPrice" class="slider_container"></div>
				</xsl:if>

				<xsl:if test="discountUse > 0">
					<div class="margin-bottom-10">
						<div class="row-checkbox">
							<input type="checkbox" name="in_discount" value="1" id="in_discount" style="padding-top:4px" data-tooltipster="#label_in_discount">
								<xsl:if test="/shop/in_discount">
									<xsl:attribute name="checked">checked</xsl:attribute>
								</xsl:if>
							</input>
							<label id="label_in_discount" for="in_discount" class="filter_enable">Товары со скидкой</label>
						</div>
					</div>
				</xsl:if>

				<xsl:if test="warehouseMode = 'all'">
					<div class="margin-bottom-10">
						<div class="row-checkbox">
							<input type="checkbox" name="in_stock" value="1" id="in_stock" style="padding-top:4px" data-tooltipster="#label_in_stock">
								<xsl:if test="/shop/in_stock">
									<xsl:attribute name="checked">checked</xsl:attribute>
								</xsl:if>
							</input>
							<label id="label_in_stock" for="in_stock" class="filter_enable">Только в наличии</label>
						</div>
					</div>
				</xsl:if>

				<xsl:if test="producers/shop_producer">
					<div class="margin-bottom-10" style="font-weight:bold;">Производители</div>
					<div class="margin-bottom-10">
						<div class="filter-search">
							<xsl:if test="count(producers/shop_producer) &lt; 20">
								<xsl:attribute name="style">display: none;</xsl:attribute>
							</xsl:if>
							<input class="form-control" placeholder="Поиск" data-filtersearch="#shopProducer"/>
						</div>
						<div id="shopProducer" class="propertyInput scroll_block">
							<xsl:apply-templates select="producers/shop_producer" mode="producerList">
								<xsl:sort data-type="number" order="descending" select="sortuse" />
							</xsl:apply-templates>
						</div>
					</div>
				</xsl:if>

				<xsl:if test="sellers/shop_seller">
					<div class="margin-bottom-10" style="font-weight:bold;">Продавцы</div>
					<div class="margin-bottom-10">
						<div class="filter-search">
							<xsl:if test="count(sellers/shop_seller) &lt; 20">
								<xsl:attribute name="style">display: none;</xsl:attribute>
							</xsl:if>
							<input class="form-control" placeholder="Поиск" data-filtersearch="#shopSeller"/>
						</div>
						<div id="shopSeller" class="propertyInput scroll_block">
							<xsl:apply-templates select="sellers/shop_seller" mode="sellerList"/>
						</div>
					</div>
				</xsl:if>

				<xsl:if test="min_weight_init != max_weight_init and (min_weight_init > 0 or max_weight_init > 0)">
					<div class="margin-bottom-10" style="font-weight:bold;">Вес, <xsl:value-of select="shop_measure/name"/></div>
					<div class="input-group" data-filterslider="#sliderWeight">
						<span class="input-group-addon">от: </span>
						<input class="form-control" name="weight_from" size="5" type="text" value="" data-min="{min_weight_init}" data-tooltipster="#weight_to">
							<xsl:if test="weight_from">
								<xsl:attribute name="value"><xsl:value-of select="weight_from"/></xsl:attribute>
							</xsl:if>
						</input>
						<span class="input-group-addon">до: </span>
						<input id="weight_to" class="form-control" name="weight_to" size="5" type="text" value="" data-max="{max_weight_init}" data-tooltipster="">
							<xsl:if test="weight_to">
								<xsl:attribute name="value"><xsl:value-of select="weight_to"/></xsl:attribute>
							</xsl:if>
						</input>
					</div>

					<div id="sliderWeight" class="slider_container"></div>
				</xsl:if>

				<xsl:if test="min_length_init != max_length_init and (min_length_init > 0 or max_length_init > 0)">
					<div class="margin-bottom-10" style="font-length:bold;">Длина, <xsl:value-of select="size_measure/name"/></div>
					<div class="input-group" data-filterslider="#sliderLength">
						<span class="input-group-addon">от: </span>
						<input class="form-control" name="length_from" size="5" type="text" value="" data-min="{min_length_init}" data-tooltipster="#length_to">
							<xsl:if test="length_from">
								<xsl:attribute name="value"><xsl:value-of select="length_from"/></xsl:attribute>
							</xsl:if>
						</input>
						<span class="input-group-addon">до: </span>
						<input id="length_to" class="form-control" name="length_to" size="5" type="text" value="" data-max="{max_length_init}" data-tooltipster="">
							<xsl:if test="length_to">
								<xsl:attribute name="value"><xsl:value-of select="length_to"/></xsl:attribute>
							</xsl:if>
						</input>
					</div>

					<div id="sliderLength" class="slider_container"></div>
				</xsl:if>

				<xsl:if test="min_width_init != max_width_init and (min_width_init > 0 or max_width_init > 0)">
					<div class="margin-bottom-10" style="font-width:bold;">Ширина, <xsl:value-of select="size_measure/name"/></div>
					<div class="input-group" data-filterslider="#sliderWidth">
						<span class="input-group-addon">от: </span>
						<input class="form-control" name="width_from" size="5" type="text" value="" data-min="{min_width_init}" data-tooltipster="#width_to">
							<xsl:if test="width_from">
								<xsl:attribute name="value"><xsl:value-of select="width_from"/></xsl:attribute>
							</xsl:if>
						</input>
						<span class="input-group-addon">до: </span>
						<input id="width_to" class="form-control" name="width_to" size="5" type="text" value="" data-max="{max_width_init}" data-tooltipster="">
							<xsl:if test="width_to">
								<xsl:attribute name="value"><xsl:value-of select="width_to"/></xsl:attribute>
							</xsl:if>
						</input>
					</div>

					<div id="sliderWidth" class="slider_container"></div>
				</xsl:if>

				<xsl:if test="min_height_init != max_height_init and (min_height_init > 0 or max_height_init > 0)">
					<div class="margin-bottom-10" style="font-height:bold;">Высота, <xsl:value-of select="size_measure/name"/></div>
					<div class="input-group" data-filterslider="#sliderHeight">
						<span class="input-group-addon">от: </span>
						<input class="form-control" name="height_from" size="5" type="text" value="" data-min="{min_height_init}" data-tooltipster="#height_to">
							<xsl:if test="height_from">
								<xsl:attribute name="value"><xsl:value-of select="height_from"/></xsl:attribute>
							</xsl:if>
						</input>
						<span class="input-group-addon">до: </span>
						<input id="height_to" class="form-control" name="height_to" size="5" type="text" value="" data-max="{max_height_init}" data-tooltipster="">
							<xsl:if test="height_to">
								<xsl:attribute name="value"><xsl:value-of select="height_to"/></xsl:attribute>
							</xsl:if>
						</input>
					</div>

					<div id="sliderHeight" class="slider_container"></div>
				</xsl:if>

				<xsl:variable name="filter_property" select="$all_property[filter != 0 and filter != 99 and (type = 0 or type = 1 or type = 3 or type = 7 or type = 11 or type = 20)]"/>

				<!-- Фильтр по дополнительным свойствам товара: -->
				<xsl:apply-templates select="$filter_property" mode="propertyList"/>

				<button class="btn btn-secondary" type="submit">Применить</button>
				<button class="btn btn-warning" type="button" onclick="location='{$path}{$tag_path}'">Сбросить</button>
			</div>
		</form>
	</xsl:template>

	<xsl:template match="shop_producer" mode="producerList">
		<div class="row-checkbox" data-filtersearchel="">
			<input type="checkbox" value="{@id}" name="producer_id[]" id="producer_{@id}" data-tooltipster="#label_producer_{@id}">
				<xsl:if test="/shop/producer_id = @id">
					<xsl:attribute name="checked">checked</xsl:attribute>
				</xsl:if>
				<label id="label_producer_{@id}" for="producer_{@id}" data-filtersearchtxt="">
					<xsl:if test="disable and /shop/onlyProducer = 0">
						<xsl:attribute name="class">filter_disabled</xsl:attribute>
					</xsl:if>
					<xsl:choose>
						<xsl:when test="path!=''">
							<a href="{$path}{path}/">
								<xsl:value-of disable-output-escaping="yes" select="name"/>
							</a>
						</xsl:when>
						<xsl:otherwise>
							<xsl:value-of disable-output-escaping="yes" select="name"/>
						</xsl:otherwise>
					</xsl:choose>

					<xsl:if test="count">
						<xsl:text> (</xsl:text>
						<xsl:value-of select="count"/>
						<xsl:text>)</xsl:text>
					</xsl:if>
				</label>
			</input>
		</div>
	</xsl:template>

	<xsl:template match="shop_seller" mode="sellerList">
		<div class="row-checkbox" data-filtersearchel="">
			<input type="checkbox" value="{@id}" name="seller_id[]" id="seller_{@id}" data-tooltipster="#label_seller_{@id}">
				<xsl:if test="/shop/seller_id = @id">
					<xsl:attribute name="checked">checked</xsl:attribute>
				</xsl:if>
				<label id="label_seller_{@id}" for="seller_{@id}" data-filtersearchtxt="">
					<xsl:if test="disable">
						<xsl:attribute name="class">filter_disabled</xsl:attribute>
					</xsl:if>
					<xsl:choose>
						<xsl:when test="path!=''">
							<a href="{$path}{path}/">
								<xsl:value-of disable-output-escaping="yes" select="name"/>
							</a>
						</xsl:when>
						<xsl:otherwise>
							<xsl:value-of disable-output-escaping="yes" select="name"/>
						</xsl:otherwise>
					</xsl:choose>

					<xsl:if test="count">
						<xsl:text> (</xsl:text>
						<xsl:value-of select="count"/>
						<xsl:text>)</xsl:text>
					</xsl:if>
				</label>
			</input>
		</div>
	</xsl:template>

	<!-- Шаблон для фильтра по дополнительным свойствам -->
	<xsl:template match="property" mode="propertyList">
		<xsl:variable name="nodename">property_<xsl:value-of select="@id"/></xsl:variable>
		<xsl:variable name="nodename_from">property_<xsl:value-of select="@id"/>_from</xsl:variable>
		<xsl:variable name="nodename_to">property_<xsl:value-of select="@id"/>_to</xsl:variable>

		<!-- Не флажок -->
		<xsl:if test="filter != 5">
			<div class="margin-bottom-10" style="font-weight:bold;"><xsl:value-of select="name"/></div>
		</xsl:if>
		<div class="margin-bottom-10">
			<xsl:choose>
				<!-- Отображаем список -->
				<xsl:when test="filter = 1 and type = 20">
					<div id="rangeSlider{@id}" class="range_container">
						<input type="text" class="form-control" name="property_{@id}" data-tooltipster="#rangeSlider{@id}" data-filterrange="" data-min="{min_init}" data-max="{max_init}" value="{floor((min_init + max_init) div 2)}" data-step="1" data-grid-num="{max_init - min_init}">
							<xsl:if test="/shop/*[name()=$nodename] != ''">
								<xsl:attribute name="value"><xsl:value-of select="/shop/*[name()=$nodename]"/></xsl:attribute>
							</xsl:if>
						</input>
					</div>
				</xsl:when>
				<xsl:when test="filter = 2">
					<select class="form-control" name="property_{@id}" data-tooltipster="">
						<option value="0">...</option>
						<xsl:apply-templates select="list/list_item"/>
					</select>
				</xsl:when>
				<!-- Отображаем переключатели -->
				<xsl:when test="filter = 3">
					<div class="propertyInput">
						<div class="row-checkbox">
							<input type="radio" name="property_{@id}" value="0" id="id_prop_radio_{@id}_0" data-tooltipster="#label_prop_radio_{@id}_0"></input>
							<label id="label_prop_radio_{@id}_0" for="id_prop_radio_{@id}_0" class="filter_enable">Любой вариант</label>
						</div>
						<xsl:apply-templates select="list/list_item"/>
					</div>
				</xsl:when>
				<!-- Отображаем флажки -->
				<xsl:when test="filter = 4">
					<div class="filter-search">
						<xsl:if test="count(list/list_item) &lt; 20">
							<xsl:attribute name="style">display: none;</xsl:attribute>
						</xsl:if>
						<input class="form-control" placeholder="Поиск" data-filtersearch="#property{@id}"/>
					</div>
					<div id="property{@id}" class="propertyInput scroll_block">
						<xsl:variable name="disable" select="disable"/>
						<xsl:apply-templates select="list/list_item[not(@id=../../disable/@id)]"/>
						<xsl:apply-templates select="list/list_item[@id=../../disable/@id]"/>
					</div>
				</xsl:when>
				<!-- Отображаем флажок -->
				<xsl:when test="filter = 5">
					<div class="row-checkbox">
						<input type="checkbox" name="property_{@id}" id="property_{@id}" style="padding-top:4px" value="1" data-tooltipster="#label_property_{@id}">
							<xsl:if test="/shop/*[name()=$nodename] != ''">
								<xsl:attribute name="checked"><xsl:value-of select="/shop/*[name()=$nodename]"/></xsl:attribute>
							</xsl:if>
						</input>
						<label id="label_property_{@id}" for="property_{@id}">
							<xsl:if test="disable">
								<xsl:attribute name="class">filter_disabled</xsl:attribute>
							</xsl:if>
							<xsl:value-of select="name"/>
							<xsl:if test="count">
								<xsl:text> (</xsl:text>
								<xsl:value-of select="count"/>
								<xsl:text>)</xsl:text>
							</xsl:if>
						</label>
					</div>
				</xsl:when>
				<!-- Отображение полей "от и до" -->
				<xsl:when test="filter = 6">
					<xsl:if test="min_init != max_init and (min_init > 0 or max_init > 0)">
						<div class="input-group" data-filterslider="#sliderProperty{@id}">
							<span class="input-group-addon">от: </span>
							<input class="form-control" name="property_{@id}_from" size="5" type="text" value="{min_init}" data-min="{min_init}" data-tooltipster="#property_{@id}_to">
								<xsl:if test="/shop/*[name()=$nodename_from] != ''">
									<xsl:attribute name="value"><xsl:value-of select="/shop/*[name()=$nodename_from]"/></xsl:attribute>
								</xsl:if>
							</input>
							<span class="input-group-addon">до: </span>
							<input id="property_{@id}_to" class="form-control" name="property_{@id}_to" size="5" type="text" value="{max_init}" data-max="{max_init}" data-tooltipster="">
								<xsl:if test="/shop/*[name()=$nodename_to] != ''">
									<xsl:attribute name="value"><xsl:value-of select="/shop/*[name()=$nodename_to]"/></xsl:attribute>
								</xsl:if>
							</input>
						</div>
						<div id="sliderProperty{@id}" class="slider_container"></div>
						<xsl:if test="property_preset">
							<div class="property_presets">
								<div class="row-checkbox">
									<input type="radio" name="property_preset_{@id}" value="|" data-preset="property_{@id}" id="property_preset_{@id}_0" data-tooltipster="#label_property_preset_{@id}_0"></input>
									<label id="label_property_preset_{@id}_0" for="property_preset_{@id}_0" class="filter_enable">Все</label>
								</div>
								<xsl:apply-templates select="property_preset"/>
							</div>
						</xsl:if>
					</xsl:if>
				</xsl:when>
				<!-- Отображаем список с множественным выбором-->
				<xsl:when test="filter = 7">
					<select class="filter_item form-control" name="property_{@id}[]" multiple="multiple">
						<xsl:apply-templates select="list/list_item"/>
					</select>
				</xsl:when>
			</xsl:choose>
		</div>
	</xsl:template>

	<xsl:template match="property_preset">

		<xsl:variable name="from">
			<xsl:choose>
				<xsl:when test="from > 0"><xsl:value-of select="from"/></xsl:when>
				<xsl:otherwise><xsl:value-of select="../min_init"/></xsl:otherwise>
			</xsl:choose>
		</xsl:variable>
		<xsl:variable name="to">
			<xsl:choose>
				<xsl:when test="to > 0"><xsl:value-of select="to"/></xsl:when>
				<xsl:otherwise><xsl:value-of select="../max_init"/></xsl:otherwise>
			</xsl:choose>
		</xsl:variable>

		<div class="row-checkbox">
			<input type="radio" name="property_preset_{property_id}" value="{$from}|{$to}" data-preset="property_{property_id}" id="property_preset_{@id}" data-tooltipster="#label_property_preset_{@id}"></input>
			<label id="label_property_preset_{@id}" for="property_preset_{@id}" class="filter_enable">
				<xsl:value-of disable-output-escaping="yes" select="name"/>
			</label>
		</div>
	</xsl:template>

	<xsl:template match="list/list_item">

		<xsl:variable name="id" select="@id"/>
		<xsl:variable name="property_id" select="../../@id"/>
		<xsl:variable name="tag_name" select="../../tag_name"/>
		<xsl:variable name="filter" select="../../filter"/>
		<xsl:variable name="value" select="value"/>
		<xsl:variable name="count" select="../../count[@id=$id]" />
		<xsl:variable name="disable" select="../../disable[@id=$id]" />
		<xsl:variable name="shop_filter_seo" select="../../shop_filter_seo[.=$id]"/>
		<xsl:variable name="shop_filter_path" select="/shop/shop_filter_seo[@id = $shop_filter_seo/@id]"/>

		<xsl:if test="$filter = 2">
			<!-- Отображаем список -->
			<xsl:variable name="nodename">property_<xsl:value-of select="../../@id"/></xsl:variable>
			<option value="{@id}">
				<xsl:if test="/shop/*[name()=$nodename] = @id">
					<xsl:attribute name="selected">selected</xsl:attribute>
				</xsl:if>
				<xsl:if test="$disable">
					<xsl:attribute name="class">filter_disabled</xsl:attribute>
					<xsl:attribute name="style">color:#e3e3e3;</xsl:attribute>
				</xsl:if>
				<xsl:value-of disable-output-escaping="yes" select="value"/>
				<xsl:if test="$count">
					<xsl:text> (</xsl:text>
					<xsl:value-of select="$count"/>
					<xsl:text>)</xsl:text>
				</xsl:if>
			</option>
		</xsl:if>
		<xsl:if test="$filter = 3 or $filter = 4">
			<xsl:variable name="nodename">property_<xsl:value-of select="../../@id"/></xsl:variable>
			<div class="row-checkbox" data-filtersearchel="">
				<input type="checkbox" value="{@id}" name="property_{../../@id}[]" id="property_{../../@id}_{@id}" data-tooltipster="#label_property_{../../@id}_{@id}">
					<xsl:if test="$filter = 3">
						<xsl:attribute name="type">radio</xsl:attribute>
						<xsl:attribute name="name">property_<xsl:value-of select="../../@id"/></xsl:attribute>
					</xsl:if>
					<xsl:if test="/shop/*[name()=$nodename] = @id">
						<xsl:attribute name="checked">checked</xsl:attribute>
					</xsl:if>
					<label id="label_property_{../../@id}_{@id}" for="property_{../../@id}_{@id}" data-filtersearchtxt="">
						<xsl:if test="$disable">
							<xsl:attribute name="class">filter_disabled</xsl:attribute>
						</xsl:if>
						<xsl:choose>
							<xsl:when test="$shop_filter_seo and not($shop_filter_path)">
								<a href="{$path}{$shop_filter_seo/@path}/">
									<xsl:value-of disable-output-escaping="yes" select="value"/>
								</a>
							</xsl:when>
							<xsl:otherwise>
								<xsl:value-of disable-output-escaping="yes" select="value"/>
							</xsl:otherwise>
						</xsl:choose>
						<xsl:if test="$count">
							<xsl:text> (</xsl:text>
							<xsl:value-of select="$count"/>
							<xsl:text>)</xsl:text>
						</xsl:if>
					</label>
				</input>
			</div>
		</xsl:if>
		<xsl:if test="$filter = 7">
			<!-- Отображаем список -->
			<xsl:variable name="nodename">property_<xsl:value-of select="../../@id"/></xsl:variable>
			<option value="{@id}">
				<xsl:if test="/shop/*[name()=$nodename] = @id">
					<xsl:attribute name="selected">
					</xsl:attribute>
				</xsl:if>
				<xsl:value-of disable-output-escaping="yes" select="value"/>
			</option>
		</xsl:if>
	</xsl:template>
</xsl:stylesheet>