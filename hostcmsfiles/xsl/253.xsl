<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>

	<!--МагазинКаталогТоваровСтандартныеФильтрыСайт2-->
	
	<xsl:decimal-format name="my" decimal-separator="," grouping-separator=" "/>


	<xsl:template match="/">
		<xsl:apply-templates select="/shop"/>
	</xsl:template>
	
	
	<xsl:template match="/shop">
		<!-- Получаем ID родительской группы и записываем в переменную $group -->
		<xsl:variable name="group" select="group"/>

		<!--Текущая группа-->
		<xsl:variable name="current_group" select="/shop//shop_group[@id = $group]"/>


		<!--ЗАГОЛОВОК H1 И ОПИСАНИЕ:: НАЧАЛО-->
		<!--Примечание: заголовок вместе с текстом описания находится внутри контейнера для перемещения в левую колонку на мобильных-->
		<div class="avm-replace-in-left-column-mobile">
			<xsl:choose>
				<!--Страница SEO фильтра-->
				<xsl:when test="shop_filter_seo/node()">
					<h1>
						<xsl:choose>
							<xsl:when test="shop_filter_seo/h1 !=''">
								<xsl:value-of disable-output-escaping="yes" select="shop_filter_seo/h1"/>
							</xsl:when>
							<xsl:otherwise>
								<xsl:value-of disable-output-escaping="yes" select="shop_filter_seo/name"/>
							</xsl:otherwise>
						</xsl:choose>
					</h1>
				</xsl:when>
				<!--Страница производителя-->
				<xsl:when test="shop_producer/node()">
					<h1>
						Все товары <xsl:value-of select="shop_producer/name"/>
					</h1>
				</xsl:when>
				<!--Страница скидок-->
				<xsl:when test="sales/node() and $group = 0">
					<h1>
						Все товары со скидками
					</h1>
				</xsl:when>
				<!--Страница тега-->
				<xsl:when test="count(tag) &gt; 0">
					<h1>
						<xsl:value-of select="tag/name"/>
					</h1>
				</xsl:when>
				<!--Корень каталога-->
				<xsl:when test="$group = 0">
					<h1>
						<xsl:value-of select="name"/>
					</h1>
				</xsl:when>
				<!--ПРОЧИЕ СЛУЧАИ-->
				<xsl:otherwise>
					<h1>
						<!--Выравнивание заголовка по центру (если нужно)-->
						<xsl:if test="$current_group/property_value[tag_name = 'bHeaderH1CenterAlign']/value = 1">
							<xsl:attribute name="class">avm-text-align-center</xsl:attribute>
						</xsl:if>

						<xsl:choose>
							<xsl:when test="$current_group/property_value[tag_name = 'HeaderH1']/value != ''">
								<xsl:value-of select="$current_group/property_value[tag_name = 'HeaderH1']/value"/>
							</xsl:when>
							<xsl:otherwise><xsl:value-of select="$current_group/name"/></xsl:otherwise>
						</xsl:choose>
					</h1>

					<!--Описание группы-->
					<!--Примечание: только для некоторых групп по ID-->
					<xsl:if test="$current_group/property_value[tag_name = 'bShowDescriptionOnTop']/value = 1">
						<!--Описание группы-->
						<xsl:if test="page = 0 and .//shop_group[@id = $group]/description != ''">
							<div class="avm-shop-group-description">
								<!--Выравнивание текста по центру (если нужно)-->
								<xsl:if test="$current_group/property_value[tag_name = 'bHeaderH1CenterAlign']/value = 1">
									<xsl:attribute name="class">avm-shop-group-description avm-text-align-center</xsl:attribute>
								</xsl:if>

								<xsl:value-of disable-output-escaping="yes" select=".//shop_group[@id=$group]/description"/>
							</div>
						</xsl:if>
					</xsl:if>
				</xsl:otherwise>
			</xsl:choose>
		</div>
		<!--ЗАГОЛОВОК H1 И ОПИСАНИЕ:: ОКОНЧАНИЕ-->
		
		<xsl:variable name="count">1</xsl:variable>


		<!--СПИСОК ГРУПП ТОВАРОВ XXX-->
		<!--Примечание: только если подгруппы есть и не идет фильтра по меткам -->
		<xsl:if test="count(tag) = 0 and count(shop_producer) = 0 and count(//shop_group[parent_id=$group]) &gt; 0 and not(sales/node()) and not(/shop/filter/node()) and page = 0">
			<ul class="product-catalog">
				<!--AVM:: Компактный вид на мобильных по 2 в ряд (если нужно)-->
				<xsl:if test="($group = 0 and bShowCompactSubgroupList = 1) or $current_group/property_value[tag_name = 'bShowCompactSubgroupList']/value = 1">
					<xsl:attribute name="class">product-catalog avm-compact-group</xsl:attribute>
				</xsl:if>

				<!--<xsl:apply-templates select=".//shop_group[parent_id = $group]"/>-->

				<!--DEV:: для группы "Скрытое"-->
				<xsl:apply-templates select=".//shop_group[parent_id = $group and @id != 67]"/>
			</ul>
		</xsl:if>


		<xsl:if test="count(shop_item) &gt; 0 or /shop/filter = 1">
			<!-- дополнение пути для action, если выбрана метка -->
		<xsl:variable name="form_tag_url"><xsl:if test="count(tag) = 1">tag/<xsl:value-of select="tag/urlencode"/>/</xsl:if></xsl:variable>
			<xsl:variable name="path"><xsl:choose>
					<xsl:when test="/shop//shop_group[@id=$group]/node()"><xsl:value-of select="/shop//shop_group[@id=$group]/url"/></xsl:when>
					<xsl:otherwise><xsl:value-of select="/shop/url"/></xsl:otherwise>
			</xsl:choose></xsl:variable>

			<div class="catalog_producers">
				<!-- Есть производители-->
				<xsl:if test="count(producers/shop_producer) > 0 and count(shop_item) &gt; 0">
					<span>
						<strong>Производители:</strong>
						
						<a href="{.//shop_group[@id=$group]/url}" class="producer_button">
							<xsl:if test="not(/shop/producer_id/node())">
								<xsl:attribute name="class">producer_button producer-active</xsl:attribute>
							</xsl:if>
							Все
						</a>

						<xsl:apply-templates select="producers/shop_producer"/>
					</span>
				</xsl:if>

				<!--Кнопка "Товары со скидками"-->
				<!--(!) ВРЕМЕННО ОТКЛЮЧЕНА, т.к. не настроен раздел скидок (вообще не работает)-->
				<!--<xsl:if test="$group != 0">
					<a href="{.//shop_group[@id=$group]/url}sales/" class="sales_button" title="Только товары со скидками">
						<xsl:if test="/shop/sales/node()">
							<xsl:attribute name="class">sales_button sales-active</xsl:attribute>
							<xsl:attribute name="href"><xsl:value-of select=".//shop_group[@id=$group]/url"/></xsl:attribute>
							<xsl:attribute name="title">Показать все товары</xsl:attribute>
						</xsl:if>
						Товары со скидками
					</a>
				</xsl:if>-->
			</div>
			
			<!--СПИСОК ТОВАРОВ-->
			<xsl:if test="shop_item">
				<ul class="product-catalog avm-compact avm-compact-catalog">
					<xsl:apply-templates select="shop_item"/>
				</ul>
			</xsl:if>
			
			
			<!--Ссылки пагинации-->
			<xsl:if test="total &gt; 0 and limit &gt; 0">
				<xsl:variable name="count_pages" select="ceiling(total div limit)"/>
				
				<xsl:variable name="visible_pages" select="5"/>
				
				<xsl:variable name="real_visible_pages"><xsl:choose>
						<xsl:when test="$count_pages &lt; $visible_pages"><xsl:value-of select="$count_pages"/></xsl:when>
						<xsl:otherwise><xsl:value-of select="$visible_pages"/></xsl:otherwise>
				</xsl:choose></xsl:variable>
				
				<!-- Считаем количество выводимых ссылок перед текущим элементом -->
				<xsl:variable name="pre_count_page"><xsl:choose>
						<xsl:when test="page - (floor($real_visible_pages div 2)) &lt; 0">
							<xsl:value-of select="page"/>
						</xsl:when>
						<xsl:when test="($count_pages - page - 1) &lt; floor($real_visible_pages div 2)">
							<xsl:value-of select="$real_visible_pages - ($count_pages - page - 1) - 1"/>
						</xsl:when>
						<xsl:otherwise>
							<xsl:choose>
								<xsl:when test="round($real_visible_pages div 2) = $real_visible_pages div 2">
									<xsl:value-of select="floor($real_visible_pages div 2) - 1"/>
								</xsl:when>
								<xsl:otherwise>
									<xsl:value-of select="floor($real_visible_pages div 2)"/>
								</xsl:otherwise>
							</xsl:choose>
						</xsl:otherwise>
				</xsl:choose></xsl:variable>
				
				<!-- Считаем количество выводимых ссылок после текущего элемента -->
				<xsl:variable name="post_count_page"><xsl:choose>
						<xsl:when test="0 &gt; page - (floor($real_visible_pages div 2) - 1)">
							<xsl:value-of select="$real_visible_pages - page - 1"/>
						</xsl:when>
						<xsl:when test="($count_pages - page - 1) &lt; floor($real_visible_pages div 2)">
							<xsl:value-of select="$real_visible_pages - $pre_count_page - 1"/>
						</xsl:when>
						<xsl:otherwise>
							<xsl:value-of select="$real_visible_pages - $pre_count_page - 1"/>
						</xsl:otherwise>
				</xsl:choose></xsl:variable>
				
				<xsl:variable name="i"><xsl:choose>
						<xsl:when test="page + 1 = $count_pages"><xsl:value-of select="page - $real_visible_pages + 1"/></xsl:when>
						<xsl:when test="page - $pre_count_page &gt; 0"><xsl:value-of select="page - $pre_count_page"/></xsl:when>
						<xsl:otherwise>0</xsl:otherwise>
				</xsl:choose></xsl:variable>
				
				<div class="pagination">
					<xsl:call-template name="for">
						<xsl:with-param name="limit" select="limit"/>
						<xsl:with-param name="page" select="page"/>
						<xsl:with-param name="items_count" select="total"/>
						<xsl:with-param name="i" select="$i"/>
						<xsl:with-param name="post_count_page" select="$post_count_page"/>
						<xsl:with-param name="pre_count_page" select="$pre_count_page"/>
						<xsl:with-param name="visible_pages" select="$real_visible_pages"/>
					</xsl:call-template>
				</div>
			</xsl:if>
		</xsl:if>


		<!--Сообщение о том что товары не найдены-->
		<!--Примечание: не показывать, если на странице товара есть и группы-->
		<xsl:if test="$group &gt; 0 and count(.//shop_group[parent_id=$group]) = 0 and count(shop_item) = 0">
			<p>В данной категории по заданным параметрам товары не найдены!</p><br/><br/>
		</xsl:if>


		<!--ОПИСАНИЕ:: НАЧАЛО-->
		<div class="catalog-info">
			<xsl:choose>
				<!--Страница SEO фильтра-->
				<xsl:when test="shop_filter_seo/node()">
					<xsl:if test="page = 0 and shop_filter_seo/text != ''">
						<xsl:value-of disable-output-escaping="yes" select="shop_filter_seo/text"/>
					</xsl:if>
				</xsl:when>
				<!--Страница производителя-->
				<xsl:when test="shop_producer/node()">
					<xsl:if test="page = 0 and shop_producer/description != ''">
						<xsl:value-of disable-output-escaping="yes" select="shop_producer/description"/>
					</xsl:if>
				</xsl:when>
				<!--Страница скидок-->
				<xsl:when test="sales/node() and $group = 0">

				</xsl:when>
				<!--Страница тега-->
				<xsl:when test="count(tag) &gt; 0">
					<xsl:if test="page = 0 and tag/description != ''">
						<xsl:value-of disable-output-escaping="yes" select="tag/description"/>
					</xsl:if>
				</xsl:when>
				<!--Корень каталога-->
				<xsl:when test="$group = 0">
					<xsl:if test="page = 0">
						<xsl:value-of disable-output-escaping="yes" select="description"/>
					</xsl:if>
				</xsl:when>
				<!--ПРОЧИЕ СЛУЧАИ-->
				<xsl:otherwise>
					<xsl:if test="$current_group/property_value[tag_name = 'bShowDescriptionOnTop']/value != 1">
						<!--Описание группы-->
						<xsl:if test="page = 0 and .//shop_group[@id = $group]/description != ''">
							<div class="avm-shop-group-description">
								<!--Выравнивание текста по центру (если нужно)-->
								<xsl:if test="$current_group/property_value[tag_name = 'bHeaderH1CenterAlign']/value = 1">
									<xsl:attribute name="class">avm-shop-group-description avm-text-align-center</xsl:attribute>
								</xsl:if>

								<xsl:value-of disable-output-escaping="yes" select=".//shop_group[@id=$group]/description"/>
							</div>
						</xsl:if>
					</xsl:if>
				</xsl:otherwise>
			</xsl:choose>
		</div>
		<!--ОПИСАНИЕ:: ОКОНЧАНИЕ-->


		<!-- Есть просмотренные товары -->
		<xsl:if test="viewed/shop_item">
			<div class="additional-goods additional-goods--watched">
				<div class="additional-goods__head head-section">
					<h2>Просмотренные товары</h2>
				</div>
				
				<ul class="product-catalog avm-compact avm-compact-catalog">
					<xsl:apply-templates select="viewed/shop_item[position() &lt; 4]"/>
				</ul>
			</div>
		</xsl:if>
	</xsl:template>


	<!--ШАБЛОН ТОВАРА (НОВЫЙ; В 2 РЯДА)-->
	<xsl:template match="shop_item">
		<xsl:variable name="shop_item_id" select="@id"/>


		<li class="product-catalog__item product-item avm-single-item">
			<div class="product-item__top">
				<!--<xsl:if test="property_value[tag_name='novinka']/value = 1">
					<p class="product-item__tag product-item__tag&#45;&#45;new">Новинка</p>
				</xsl:if>

				<xsl:if test="discount != 0">
					<p class="product-item__tag product-item__tag&#45;&#45;stock">Акция</p>
				</xsl:if>-->

				<p class="product-item__tag product-item__tag--article"><xsl:value-of select="marking"/></p>
			</div>

			<div class="product-item__body">
				<div class="product-item__img-box">
					<a href="{url}"><xsl:choose>
						<xsl:when test="image_small != ''">
							<img src="{dir}{image_small}?v=112" alt="{name}" title="{name}" class="product-item__img"/>
						</xsl:when>
						<xsl:otherwise>
							<img src="/images/t8903001/img/noimage.jpg" alt="{name}" title="{name}" class="product-item__img"/>
						</xsl:otherwise>
					</xsl:choose></a>
				</div>

				<div class="product-item__text">
					<a href="{url}"><xsl:value-of select="name"/></a>
					<xsl:value-of disable-output-escaping="yes" select="description" />
				</div>

				<!-- Проверяем что товар не является коллекцией -->
				<xsl:if test="property_value[tag_name='collection']/value != 1 or not(property_value[tag_name='collection']/node())">
					<p class="product-item__price">
						<!-- Меняем цену если у товара есть модификации: берем самую дешевую модификацию и ставим "От" -->
						<xsl:choose>
							<xsl:when test="count(modifications/shop_item[rest &gt; 0 and price &gt; 0]) &gt; 0">
								<xsl:for-each select="modifications/shop_item[rest &gt; 0 and price &gt; 0]">
									<xsl:sort select="price"  data-type="number"/>
									<xsl:if test="position() = 1">
										от <ins><strong><xsl:value-of select="format-number(price, '### ##0', 'my')"/></strong><xsl:text> </xsl:text><xsl:value-of select="currency" /></ins>
										<xsl:if test="discount != 0">
											<xsl:text> </xsl:text><del><strong><xsl:value-of select="format-number(price + discount, '### ##0', 'my')"/></strong><xsl:text> </xsl:text><xsl:value-of select="currency" /></del>
										</xsl:if>
									</xsl:if>
								</xsl:for-each>
							</xsl:when>
							<xsl:otherwise>
								<xsl:choose>
									<xsl:when test="price != 0">
										<ins><strong><xsl:value-of select="format-number(price, '### ##0', 'my')"/></strong><xsl:text> </xsl:text><xsl:value-of select="currency" /></ins>
									</xsl:when>
									<xsl:otherwise>
										<ins>Цену уточняйте</ins>
									</xsl:otherwise>
								</xsl:choose>
								<xsl:if test="discount != 0">
									<del><strong><xsl:value-of select="format-number(price + discount, '### ##0', 'my')"/></strong><xsl:text> </xsl:text><xsl:value-of select="currency" /></del>
								</xsl:if>
							</xsl:otherwise>
						</xsl:choose>
					</p>


					<div class="product-item__add-to-cart">
						<div class="avm-favorite-btn--container avm-shop-items-list">
							<div class="avm-wrapper">
								<xsl:if test="/shop/favorite/shop_item[@id = $shop_item_id]/node()">
									<xsl:attribute name="class">avm-wrapper avm-is-favorite</xsl:attribute>
								</xsl:if>

								<img class="avm-image" src="/__site/royaldoors.shop/images/favorite_icon.png" alt="избранное"
								     onclick="return $.addFavorite('/shop/favorite/', {@id}, this)"/>
							</div>
						</div>

						<a class="product-item__button button" href="{url}">Подробнее</a>
					</div>
				</xsl:if>
			</div>
		</li>
	</xsl:template>
	
	
	<xsl:template match="set/shop_item" mode="catalog_complex_set">
		<input type="hidden" id="shop_item_id_{@id}" name="add[]" value="{@id}"/>
		<input type="number" min="1" id="count_{@id}" name="count[]" value="{count}" autocomplete="off"/>
	</xsl:template>


	<!--ШАБЛОН ГРУППЫ-->
	<!--Примечание: блоки как у товара-->
	<xsl:template match="shop_group">
		<li class="product-catalog__item product-item avm-single-item">
			<!--Не удалять пустой блок (отступ сверху)-->
			<div class="product-item__top">

			</div>

			<div class="product-item__body">
				<div class="product-item__img-box">
					<a href="{url}"><xsl:choose>
						<xsl:when test="image_small != ''">
							<img src="{dir}{image_small}" alt="{name}" title="{name}" class="product-item__img"/>
						</xsl:when>
						<xsl:otherwise>
							<img src="/images/t8903001/img/noimage.jpg" alt="{name}" title="{name}" class="product-item__img"/>
						</xsl:otherwise>
					</xsl:choose></a>
				</div>

				<div class="product-item__text">
					<a href="{url}"><xsl:value-of select="name"/></a>
				</div>
			</div>
		</li>
	</xsl:template>
	

	<!-- Шаблон для списка товаров для сравнения -->
	<xsl:template match="compare_items/compare_item">
		<xsl:variable name="var_compare_id" select="."/>
		<tr>
			<td>
				<input type="checkbox" name="del_compare_id_{compare_item_id}" id="id_del_compare_id_{compare_item_id}"/>
			</td>
			<td>
				<a href="{/shop/url}{compare_item_url}{compare_url}/">
					<xsl:value-of select="compare_name"/>
				</a>
			</td>
		</tr>
	</xsl:template>


	<!-- Шаблон для фильтра по дополнительным свойствам -->
	<xsl:template match="property" mode="propertyList">
		<xsl:variable name="nodename">property_<xsl:value-of select="@id"/></xsl:variable>
		<xsl:variable name="nodename_from">property_<xsl:value-of select="@id"/>_from</xsl:variable>
		<xsl:variable name="nodename_to">property_<xsl:value-of select="@id"/>_to</xsl:variable>
		
		<div class="filterField">
			
			<xsl:if test="filter != 5">
			<legend><xsl:value-of select="name"/><xsl:text> </xsl:text></legend>
			</xsl:if>
			
			<xsl:choose>
				<!-- Отображаем поле ввода -->
				<xsl:when test="filter = 1">
					<br/>
					<input type="text" name="property_{@id}">
						<xsl:if test="/shop/*[name()=$nodename] != ''">
							<xsl:attribute name="value"><xsl:value-of select="/shop/*[name()=$nodename]"/></xsl:attribute>
						</xsl:if>
					</input>
				</xsl:when>
				<!-- Отображаем список -->
				<xsl:when test="filter = 2">
					<br/>
					<select name="property_{@id}">
						<option value="0">...</option>
						<xsl:apply-templates select="list/list_item"/>
					</select>
				</xsl:when>
				<!-- Отображаем переключатели -->
				<xsl:when test="filter = 3">
					<br/>
					<div class="propertyInput">
						<input type="radio" name="property_{@id}" value="0" id="id_prop_radio_{@id}_0"></input>
						<label for="id_prop_radio_{@id}_0">Любой вариант</label>
						<xsl:apply-templates select="list/list_item"/>
					</div>
				</xsl:when>
				<!-- Отображаем флажки -->
				<xsl:when test="filter = 4">
					<div class="propertyInput">
						<xsl:apply-templates select="list/list_item"/>
					</div>
				</xsl:when>
				<!-- Отображаем флажок -->
				<xsl:when test="filter = 5">
					<input type="checkbox" name="property_{@id}" id="property_{@id}" style="padding-top:4px">
						<xsl:if test="/shop/*[name()=$nodename] != ''">
							<xsl:attribute name="checked"><xsl:value-of select="/shop/*[name()=$nodename]"/></xsl:attribute>
						</xsl:if>
					</input>
					<label for="property_{@id}">
						<xsl:value-of select="name"/><xsl:text> </xsl:text>
					</label>
				</xsl:when>
				<!-- Отображение полей "от и до" -->
				<xsl:when test="filter = 6">
					<br/>
					от: <input type="text" name="property_{@id}_from" size="2" value="{/shop/*[name()=$nodename_from]}"/> до: <input type="text" name="property_{@id}_to" size="2" value="{/shop/*[name()=$nodename_to]}"/>
				</xsl:when>
				<!-- Отображаем список с множественным выбором-->
				<xsl:when test="filter = 7">
					<br/>
					<select name="property_{@id}[]" multiple="multiple">
						<xsl:apply-templates select="list/list_item"/>
					</select>
				</xsl:when>
			</xsl:choose>
		</div>
	</xsl:template>


	<xsl:template match="list/list_item">
		<xsl:if test="../../filter = 2">
			<!-- Отображаем список -->
			<xsl:variable name="nodename">property_<xsl:value-of select="../../@id"/></xsl:variable>
			<option value="{@id}">
			<xsl:if test="/shop/*[name()=$nodename] = @id"><xsl:attribute name="selected">selected</xsl:attribute></xsl:if>
				<xsl:value-of disable-output-escaping="yes" select="value"/>
			</option>
		</xsl:if>
		<xsl:if test="../../filter = 3">
			<!-- Отображаем переключатели -->
			<xsl:variable name="nodename">property_<xsl:value-of select="../../@id"/></xsl:variable>
			<br/>
			<input type="radio" name="property_{../../@id}" value="{@id}" id="id_property_{../../@id}_{@id}">
				<xsl:if test="/shop/*[name()=$nodename] = @id">
					<xsl:attribute name="checked">checked</xsl:attribute>
				</xsl:if>
			</input>
			<label for="id_property_{../../@id}_{@id}">
				<xsl:value-of disable-output-escaping="yes" select="value"/>
			</label>
		</xsl:if>
		<xsl:if test="../../filter = 4">
			<!-- Отображаем флажки -->
			<xsl:variable name="nodename">property_<xsl:value-of select="../../@id"/></xsl:variable>
			<br/>
			<input type="checkbox" value="{@id}" name="property_{../../@id}[]" id="property_{../../@id}_{@id}">
				<xsl:if test="/shop/*[name()=$nodename] = @id">
					<xsl:attribute name="checked">checked</xsl:attribute>
				</xsl:if>
				<label for="property_{../../@id}_{@id}">
					<xsl:value-of disable-output-escaping="yes" select="value"/>
				</label>
			</input>
		</xsl:if>
		<xsl:if test="../../filter = 7">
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


	<!-- Метки для товаров -->
	<xsl:template match="tag">
		<a href="{/shop/url}tag/{urlencode}/" class="tag">
			<xsl:value-of select="tag_name"/>
		</a>
	<xsl:if test="position() != last()"><xsl:text>, </xsl:text></xsl:if>
	</xsl:template>


	<!-- Цикл для вывода строк ссылок -->
	<xsl:template name="for">
		<xsl:param name="limit"/>
		<xsl:param name="page"/>
		<xsl:param name="pre_count_page"/>
		<xsl:param name="post_count_page"/>
		<xsl:param name="i" select="0"/>
		<xsl:param name="items_count"/>
		<xsl:param name="visible_pages"/>
		
		<xsl:variable name="n" select="ceiling($items_count div $limit)"/>
		
		<xsl:variable name="start_page"><xsl:choose>
				<xsl:when test="$page + 1 = $n"><xsl:value-of select="$page - $visible_pages + 1"/></xsl:when>
				<xsl:when test="$page - $pre_count_page &gt; 0"><xsl:value-of select="$page - $pre_count_page"/></xsl:when>
				<xsl:otherwise>0</xsl:otherwise>
		</xsl:choose></xsl:variable>
		

		<!-- Передаем фильтр -->
		<!--<xsl:variable name="filter"><xsl:if test="/shop/filter/node()">?filter=1&amp;sorting=<xsl:value-of select="/shop/sorting"/>&amp;price_from=<xsl:value-of select="/shop/price_from"/>&amp;price_to=<xsl:value-of select="/shop/price_to"/><xsl:for-each select="/shop/*"><xsl:if test="starts-with(name(), 'property_')">&amp;<xsl:value-of select="name()"/>[]=<xsl:value-of select="."/></xsl:if></xsl:for-each></xsl:if></xsl:variable>-->

		<xsl:variable name="filter"><xsl:value-of select="/shop/filterGet"/></xsl:variable>
		
		<xsl:variable name="on_page"><xsl:if test="/shop/on_page/node() and /shop/on_page > 0"><xsl:choose><xsl:when test="/shop/filter/node()">&amp;</xsl:when><xsl:otherwise>?</xsl:otherwise></xsl:choose>on_page=<xsl:value-of select="/shop/on_page"/></xsl:if></xsl:variable>
		
		<xsl:variable name="sales">
			<xsl:choose>
				<xsl:when test="/shop/sales/node()">sales/</xsl:when>
				<xsl:otherwise></xsl:otherwise>
			</xsl:choose>
		</xsl:variable>
		
		<xsl:if test="$items_count &gt; $limit and ($page + $post_count_page + 1) &gt; $i">
			<!-- Заносим в переменную $group идентификатор текущей группы -->
			<xsl:variable name="group" select="/shop/group"/>
			
			<!-- Путь для тэга -->
			<xsl:variable name="tag_path"><xsl:if test="count(/shop/tag) != 0">tag/<xsl:value-of select="/shop/tag/urlencode"/>/</xsl:if></xsl:variable>
			
			<!-- Путь для сравнения товара -->
			<xsl:variable name="shop_producer_path"><xsl:if test="count(/shop/shop_producer)">producer-<xsl:value-of select="/shop/shop_producer/@id"/>/</xsl:if></xsl:variable>
			
			<!-- Определяем группу для формирования адреса ссылки -->
			<xsl:variable name="group_link"><xsl:choose><xsl:when test="$group != 0"><xsl:value-of select="/shop//shop_group[@id=$group]/url"/></xsl:when><xsl:otherwise><xsl:value-of select="/shop/url"/></xsl:otherwise></xsl:choose></xsl:variable>
			
			<!-- Определяем адрес ссылки -->
			<xsl:variable name="number_link"><xsl:if test="$i != 0">page-<xsl:value-of select="$i + 1"/>/</xsl:if></xsl:variable>
			
			<!-- Выводим ссылку на первую страницу -->
			<xsl:if test="$page - $pre_count_page &gt; 0 and $i = $start_page">
			<a href="{$group_link}{$sales}{$tag_path}{$shop_producer_path}{$filter}{$on_page}" class="pagination__link" style="text-decoration: none;"><span>←</span></a>
			</xsl:if>
			
			<!-- Ставим ссылку на страницу-->
			<xsl:if test="$i != $page">
				<xsl:if test="($page - $pre_count_page) &lt;= $i and $i &lt; $n">
					<!-- Выводим ссылки на видимые страницы -->
					<a href="{$group_link}{$sales}{$number_link}{$tag_path}{$shop_producer_path}{$filter}{$on_page}" class="pagination__link">
						<span><xsl:value-of select="$i + 1"/></span>
					</a>
				</xsl:if>
				
				<!-- Выводим ссылку на последнюю страницу -->
				<xsl:if test="$i+1 &gt;= ($page + $post_count_page + 1) and $n &gt; ($page + 1 + $post_count_page)">

				<!-- Выводим ссылку на последнюю страницу -->
				<a href="{$group_link}{$sales}page-{$n}/{$tag_path}{$shop_producer_path}{$filter}{$on_page}" class="pagination__link" style="text-decoration: none;"><span>→</span></a>
				</xsl:if>
			</xsl:if>
			

			<!-- Не ставим ссылку на страницу-->
			<xsl:if test="$i = $page">
				<span class="pagination__current">
					<xsl:value-of select="$i+1"/>
				</span>
			</xsl:if>
			
			<!-- Рекурсивный вызов шаблона. НЕОБХОДИМО ПЕРЕДАВАТЬ ВСЕ НЕОБХОДИМЫЕ ПАРАМЕТРЫ! -->
			<xsl:call-template name="for">
				<xsl:with-param name="i" select="$i + 1"/>
				<xsl:with-param name="limit" select="$limit"/>
				<xsl:with-param name="page" select="$page"/>
				<xsl:with-param name="items_count" select="$items_count"/>
				<xsl:with-param name="pre_count_page" select="$pre_count_page"/>
				<xsl:with-param name="post_count_page" select="$post_count_page"/>
				<xsl:with-param name="visible_pages" select="$visible_pages"/>
			</xsl:call-template>
		</xsl:if>
	</xsl:template>


	<!-- Шаблон для фильтра производителей -->
	<xsl:template match="producers/shop_producer">
		<!-- Заносим в переменную $group идентификатор текущей группы -->
		<xsl:variable name="group" select="/shop/group"/>
		
		<!-- Определяем группу для формирования адреса ссылки -->
		<xsl:variable name="group_link"><xsl:choose><xsl:when test="$group != 0"><xsl:value-of select="/shop//shop_group[@id=$group]/url"/></xsl:when><xsl:otherwise><xsl:value-of select="/shop/url"/></xsl:otherwise></xsl:choose></xsl:variable>
		
		<xsl:variable name="sales">
			<xsl:choose>
				<xsl:when test="/shop/sales/node()">sales/</xsl:when>
				<xsl:otherwise></xsl:otherwise>
			</xsl:choose>
		</xsl:variable>
		
		<a href="{$group_link}{$sales}?producer_id={@id}" class="producer_button">
			
			<xsl:if test="/shop/producer_id = @id">
				<xsl:attribute name="class">producer_button producer-active</xsl:attribute>
			</xsl:if>
			
			<xsl:value-of select="name"/></a>
	</xsl:template>
</xsl:stylesheet>