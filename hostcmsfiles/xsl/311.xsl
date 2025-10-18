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

	<xsl:variable name="filter-path">
		<xsl:choose>
			<xsl:when test="/shop/seoPath"><xsl:value-of select="/shop/seoPath"/></xsl:when>
			<xsl:when test="/shop/filterPath"><xsl:value-of select="/shop/filterPath"/></xsl:when>
			<xsl:otherwise><xsl:value-of select="$path"/></xsl:otherwise>
		</xsl:choose>
	</xsl:variable>
	
	<xsl:variable name="filter-get">
		<xsl:value-of select="/shop/filterGet"/>
	</xsl:variable>
	
	<!-- дополнение пути для action, если выбрана метка -->
	<xsl:variable name="tag_path">
		<xsl:if test="/shop/tag">tag/<xsl:value-of select="/shop/tag[1]/urlencode"/>/</xsl:if>
	</xsl:variable>
	
	<xsl:template match="/">
		<xsl:apply-templates select="/shop"/>
	</xsl:template>
	
	<xsl:variable name="n" select="number(3)"/>
	
	<xsl:template match="/shop">
		
		<form method="get" action="{$path}{$tag_path}" data-asmpfilter="main">
			<xsl:if test="ajaxShopItem = 1">
				<xsl:attribute name="data-ajaxhtml">true</xsl:attribute>
			</xsl:if>

			<div data-freplace="after">
				<xsl:choose>
					<xsl:when test="shop_filter_seo/node()">
						<div class="shop-group-title">
							<h1>
								<xsl:choose>
									<xsl:when test="shop_filter_seo/h1 !=''">
										<xsl:value-of disable-output-escaping="yes" select="shop_filter_seo/h1"/>
									</xsl:when>
									<xsl:otherwise>
										<xsl:value-of disable-output-escaping="yes" select="shop_filter_seo/name"/>
									</xsl:otherwise>
								</xsl:choose>
								<xsl:text> </xsl:text>(<xsl:value-of select="total"/>)
							</h1>
						</div>
						<xsl:if test="count(tag) = 0 and page = 0 and shop_filter_seo/text != ''">
							<div><xsl:value-of disable-output-escaping="yes" select="shop_filter_seo/text"/></div>
						</xsl:if>
					</xsl:when>
					<xsl:when test="shop_producer/node()">
						<div class="shop-group-title">
							<h1>
								<xsl:if test="$group != 0">
									<xsl:value-of disable-output-escaping="yes" select="$current_group/name"/><xsl:text> </xsl:text>
								</xsl:if>
								<xsl:value-of disable-output-escaping="yes" select="shop_producer/name"/>
								<xsl:text> </xsl:text>(<xsl:value-of select="total"/>)
							</h1>
						</div>
						<xsl:if test="count(tag) = 0 and page = 0 and shop_producer/description != ''">
							<div><xsl:value-of disable-output-escaping="yes" select="shop_producer/description"/></div>
						</xsl:if>
					</xsl:when>
					<xsl:when test="$group = 0">
						<div class="shop-group-title">
							<h1><xsl:value-of disable-output-escaping="yes" select="name"/> (<xsl:value-of select="total"/>)</h1>
						</div>
						<xsl:if test="count(tag) = 0 and page = 0 and description != ''">
							<div><xsl:value-of disable-output-escaping="yes" select="description"/></div>
						</xsl:if>
					</xsl:when>
					<xsl:otherwise>
						<div class="shop-group-title">
							<h1>
								<xsl:value-of disable-output-escaping="yes" select="$current_group/name"/> (<xsl:value-of select="total"/>)
							</h1>
						</div>
						<xsl:if test="count(tag) = 0 and page = 0 and $current_group/description != ''">
							<xsl:value-of disable-output-escaping="yes" select="$current_group/description"/>
						</xsl:if>
					</xsl:otherwise>
				</xsl:choose>

				<!-- Processing of the selected tag -->
				<xsl:if test="count(tag)">
				<p class="h2">Метка — <strong><xsl:value-of select="tag/name"/></strong>.</p>
					<xsl:if test="tag/description != ''">
						<p><xsl:value-of select="tag/description" disable-output-escaping="yes" /></p>
					</xsl:if>
				</xsl:if>
				
				<!-- Show subgroups if there are subgroups and not processing of the selected tag -->
				<xsl:if test="count(tag) = 0 and count(shop_producer) = 0 and count(//shop_group[parent_id=$group]) &gt; 0">
					<div class="category-list">
						<xsl:apply-templates select=".//shop_group[parent_id=$group][position() mod $n = 1]"/>
					</div>
				</xsl:if>
			</div>
			
			<xsl:if test="count(shop_item) &gt; 0 or /shop/filter = 1">

				<div data-freplace="after" class="row form-group row_sorting">
					<div class="col-xs-3">
						<select name="sorting" class="form-control" data-filterchange="">
							<option value="0">Сортировать</option>
							<option value="1">
								<xsl:if test="sorting = 1">
									<xsl:attribute name="selected"></xsl:attribute>
								</xsl:if>
								По цене (сначала дешевые)
							</option>
							<option value="2">
								<xsl:if test="sorting = 2">
									<xsl:attribute name="selected"></xsl:attribute>
								</xsl:if>
								По цене (сначала дорогие)
							</option>
							<option value="3">
								<xsl:if test="sorting = 3">
									<xsl:attribute name="selected"></xsl:attribute>
								</xsl:if>
								По названию
							</option>
						</select>
					</div>
				</div>
				<!-- Таблица с элементами для сравнения -->
				<xsl:if test="count(/shop/compare_items/compare_item) &gt; 0">
					<table data-freplace="after" cellpadding="5px" cellspacing="0" border="0">
						<tr>
							<td>
								<input type="checkbox" onclick="SelectAllItemsByPrefix(this.checked, 'del_compare_id_')" />
							</td>
							<td>
								<b>Сравниваемые элементы</b>
							</td>
						</tr>
						<xsl:apply-templates select="compare_items/compare_item"/>
					</table>
				</xsl:if>
				
				<!-- Выводим товары магазина -->
				<div class="row products-grid">
					<xsl:apply-templates select="shop_item" />
				</div>
				
				<a data-freplace="pre" id="compareButton" class="btn btn-primary" href="{/shop/url}compare_items/">
					<xsl:if test="count(/shop/comparing/shop_item) = 0">
						<xsl:attribute name="style">display: none</xsl:attribute>
					</xsl:if>
					Сравнить товары
				</a>
				
				<xsl:if test="total &gt; 0 and limit &gt; 0 and ceiling(total div limit) &gt; 1">
					<xsl:variable name="count_pages" select="ceiling(total div limit)"/>
					
					<xsl:variable name="visible_pages" select="5"/>
					
					<xsl:variable name="real_visible_pages"><xsl:choose>
							<xsl:when test="$count_pages &lt; $visible_pages"><xsl:value-of select="$count_pages"/></xsl:when>
							<xsl:otherwise><xsl:value-of select="$visible_pages"/></xsl:otherwise>
					</xsl:choose></xsl:variable>
					
					<!-- Links before current -->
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
					
					<!-- Links after current -->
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
					
					<nav>
						<ul class="pagination">
							<xsl:call-template name="for">
								<xsl:with-param name="limit" select="limit"/>
								<xsl:with-param name="page" select="page"/>
								<xsl:with-param name="items_count" select="total"/>
								<xsl:with-param name="i" select="$i"/>
								<xsl:with-param name="post_count_page" select="$post_count_page"/>
								<xsl:with-param name="pre_count_page" select="$pre_count_page"/>
								<xsl:with-param name="visible_pages" select="$real_visible_pages"/>
							</xsl:call-template>
						</ul>
					</nav>
					<button data-freplace="pre" class="btn page-link_more">Показать еще</button>
				</xsl:if>
				
				<div style="clear: both"></div>
			</xsl:if>
		
			<!-- Есть избранные товары -->
			<xsl:if test="favorite/shop_item">
				<div data-freplace="pre">
					<h1>Избранные товары</h1>
					<!-- Выводим товары магазина -->
					<div class="row products-grid">
						<xsl:apply-templates select="favorite/shop_item" />
					</div>
				</div>
			</xsl:if>
			
			<!-- Есть просмотренные товары -->
			<xsl:if test="viewed/shop_item">
				<div data-freplace="pre">
					<h1>Просмотренные товары</h1>
					<!-- Выводим товары магазина -->
					<div class="row products-grid">
						<xsl:apply-templates select="viewed/shop_item[position() &lt; 4]" />
					</div>
				</div>
			</xsl:if>

		</form>
	</xsl:template>

	<xsl:key name="color" match="/shop/shop_item/modifications/shop_item/property_value[tag_name='color']" use="concat(../../../@id, value)" />
	<xsl:key name="size" match="/shop/shop_item/modifications/shop_item/property_value[tag_name='size']" use="concat(../../../@id, value)" />
	
	<!-- Шаблон для товара -->
	<xsl:template match="shop_item">

		<xsl:variable name="colorCheck" select="modifications/shop_item/property_value[tag_name='color'][value/node() and value !='']"/>
		<xsl:variable name="sizeCheck" select="modifications/shop_item/property_value[tag_name='size'][value/node() and value !='']"/>

		<div class="col-xs-12 col-sm-12 col-md-6 col-lg-3 item">
			<div class="grid_wrap">
				<div class="product-image">
					<a href="{url}" title="{name}">
						<xsl:choose>
							<xsl:when test="/shop/filterIsUsed = 1 and modifications/shop_item[property_value[tag_name='color']/node() and image_small != '']/node()">
								<img src="{modifications/shop_item[property_value[tag_name='color']/node() and image_small != '']/dir}{modifications/shop_item[property_value[tag_name='color']/node() and image_small != '']/image_small}" alt="{name}"/>
							</xsl:when>
							<xsl:when test="image_small != ''">
								<img src="{dir}{image_small}" alt="{name}"/>
							</xsl:when>
							<xsl:otherwise>
								<img src="/images/default-image.png"/>
							</xsl:otherwise>
						</xsl:choose>
					</a>
					
					<xsl:if test="discount != 0">
						<span class="product-label">
							<span class="label-sale">
								<span class="sale-text">-<xsl:value-of disable-output-escaping="yes" select="round(shop_discount/percent)"/>%</span>
							</span>
						</span>
					</xsl:if>
					
					<xsl:variable name="shop_item_id" select="@id" />
					<div class="product-buttons">
						<div class="product-wishlist">
							<span onclick="return $.addFavorite('{/shop/url}', {@id}, this)">
								<xsl:if test="/shop/favorite/shop_item[@id = $shop_item_id]/node()">
									<xsl:attribute name="class">favorite-current</xsl:attribute>
								</xsl:if>
								<i class="fa fa-heart-o"></i>
							</span>
						</div>
						<div class="product-compare">
							<span onclick="return $.addCompare('{/shop/url}', {@id}, this)">
								<xsl:if test="/shop/comparing/shop_item[@id = $shop_item_id]/node()">
									<xsl:attribute name="class">compare-current</xsl:attribute>
								</xsl:if>
								<i class="fa fa-bar-chart"></i>
							</span>
						</div>
					</div>
				</div>
				
				<div class="product-content">
					<div class="product-content-inner">
						<h5 class="product-name">
							<a href="{url}" title="{name}">
								<xsl:value-of select="name"/>
							</a>
						</h5>

						<xsl:if test="$colorCheck">
							<div style="font-size:10px;"><b>Цвет:</b><xsl:text> </xsl:text><xsl:apply-templates select="modifications/shop_item/property_value[tag_name='color' and generate-id(.)=generate-id(key('color', concat(../../../@id, value)))]" mode="paramList"/></div>
						</xsl:if>

						<xsl:if test="$sizeCheck">
							<div style="font-size:10px;"><b>Размер:</b><xsl:text> </xsl:text><xsl:apply-templates select="modifications/shop_item/property_value[tag_name='size' and generate-id(.)=generate-id(key('size', concat(../../../@id, value)))]" mode="paramList"/></div>
						</xsl:if>
						
						<div class="price-box">
							<span id="product-price-12-new" class="regular-price">
								<xsl:choose>
									<xsl:when test="modifications/shop_item/property_value[tag_name='size']/node()">
										<xsl:variable name="price">
											<xsl:apply-templates select="modifications/shop_item" mode="modPrice">
												<xsl:sort select="price" data-type="number" order="ascending"/>
											</xsl:apply-templates>
										</xsl:variable>
										<span class="price">
											<xsl:apply-templates select="/shop/shop_currency/code">
												<xsl:with-param name="value" select="$price" />
											</xsl:apply-templates>
										</span>
										<xsl:if test="modifications/shop_item[1]/discount != 0">
											<span class="old-price">
												<xsl:apply-templates select="/shop/shop_currency/code">
													<xsl:with-param name="value" select="modifications/shop_item[1]/price + modifications/shop_item[1]/discount" />
												</xsl:apply-templates>
											</span>
										</xsl:if>
									</xsl:when>
									<xsl:otherwise>
										<span class="price">
											<xsl:apply-templates select="/shop/shop_currency/code">
												<xsl:with-param name="value" select="price" />
											</xsl:apply-templates>
										</span>
										<xsl:if test="discount != 0">
											<span class="old-price">
												<xsl:apply-templates select="/shop/shop_currency/code">
													<xsl:with-param name="value" select="price + discount" />
												</xsl:apply-templates>
											</span>
										</xsl:if>
									</xsl:otherwise>
								</xsl:choose>
								
								
							</span>
							
							<!-- <xsl:if test="count(shop_bonuses/shop_bonus)">
								<div class="product-bonuses">
									+<xsl:value-of select="shop_bonuses/total" /> бонусов
								</div>
							</xsl:if>-->
							
							<div class="product-action-buttons">
								<div class="shop-item-add-to-cart">
								<a class="shop-item-add-to-cart-link" href="#" onclick="return $.bootstrapAddIntoCart('{/shop/url}cart/', {@id}, 1)" title="Add to Cart"><i class="fa fa-shopping-basket "></i></a>
								</div>
								<div class="shop-item-fast-order">
								<a class="shop-item-fast-order-link" href="#" onclick="return $.oneStepCheckout('{/shop/url}cart/', {@id}, 1)" title="Быстрый заказ" data-toggle="modal" data-target="#oneStepCheckout{@id}"><i class="fa fa-shopping-cart"></i></a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</xsl:template>

	<xsl:template match="*" mode="modPrice">
		<xsl:if test="position() = 1"><xsl:value-of select="price"/></xsl:if>
	</xsl:template>

	<xsl:template match="modifications/shop_item/property_value" mode="paramList">
		<xsl:value-of disable-output-escaping="yes" select="value"/>
		<xsl:if test="position() != last()"><xsl:text>, </xsl:text></xsl:if>
	</xsl:template>
	
	<!-- Шаблон для групп товара -->
	<xsl:template match="shop_group">
		<div class="row">
			<xsl:for-each select=". | following-sibling::shop_group[position() &lt; $n]">
				<div class="col-xs-12 col-md-4 text-align-center">
					<div class="category">
						<div class="category-image">
							<a href="{url}">
								<xsl:choose>
									<xsl:when test="image_small != ''">
										<img src="{dir}{image_small}"/>
									</xsl:when>
									<xsl:otherwise>
										<img src="/images/default-image.png"/>
									</xsl:otherwise>
								</xsl:choose>
							</a>
						</div>
						<a class="category-name" href="{url}" hostcms:id="{@id}" hostcms:field="name" hostcms:entity="shop_group"><xsl:value-of select="name"/></a>
					</div>
				</div>
			</xsl:for-each>
		</div>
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
	
	<!-- Метки для товаров -->
	<xsl:template match="tag">
		<a href="{/shop/url}tag/{urlencode}/" class="tag">
			<xsl:value-of select="tag_name"/>
		</a>
	<xsl:if test="position() != last()"><xsl:text>, </xsl:text></xsl:if>
	</xsl:template>
	
	<!-- Pagination -->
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
		
		<xsl:if test="$i = $start_page and $page != 0">
			<li>
			<span aria-hidden="true"><i class="fa fa-angle-double-left"></i></span>
			</li>
		</xsl:if>
		
		<xsl:if test="$i = ($page + $post_count_page + 1) and $n != ($page+1)">
			<li>
			<span aria-hidden="true"><i class="fa fa-angle-double-right"></i></span>
			</li>
		</xsl:if>
		
		<xsl:if test="$items_count &gt; $limit and ($page + $post_count_page + 1) &gt; $i">
			
			<!-- Set $link variable -->
		<xsl:variable name="number_link"><xsl:if test="$i != 0">page-<xsl:value-of select="$i + 1"/>/</xsl:if></xsl:variable>
			
			<!-- First pagination item -->
			<xsl:if test="$page - $pre_count_page &gt; 0 and $i = $start_page">
				<li>
					<a href="{$filter-path}{$tag_path}{$filter-get}" class="page_link" style="text-decoration: none;">←</a>
				</li>
			</xsl:if>
			
			<!-- Pagination item -->
			<xsl:if test="$i != $page">
				<xsl:if test="($page - $pre_count_page) &lt;= $i and $i &lt; $n">
					<!-- Pagination item -->
					<li>
						<a href="{$filter-path}{$number_link}{$tag_path}{$filter-get}" class="page_link">
							<xsl:value-of select="$i + 1"/>
						</a>
					</li>
				</xsl:if>
				
				<!-- Last pagination item -->
				<xsl:if test="$i+1 &gt;= ($page + $post_count_page + 1) and $n &gt; ($page + 1 + $post_count_page)">
					<!-- Last pagination item -->
					<li>
						<a href="{$filter-path}page-{$n}/{$tag_path}{$filter-get}" class="page_link" style="text-decoration: none;">→</a>
					</li>
				</xsl:if>
			</xsl:if>
			
			<!-- Ctrl+left link -->
			<xsl:if test="$page != 0 and $i = $page">
				<xsl:variable name="prev_number_link">
					<xsl:if test="$page &gt; 1">page-<xsl:value-of select="$i"/>/</xsl:if>
				</xsl:variable>
				
				<a href="{$filter-path}{$prev_number_link}{$tag_path}{$filter-get}" id="id_prev"></a>
			</xsl:if>
			
			<!-- Ctrl+right link -->
			<xsl:if test="($n - 1) > $page and $i = $page">
				<a href="{$filter-path}page-{$page+2}/{$tag_path}{$filter-get}" id="id_next"></a>
			</xsl:if>
			
			<!-- Current pagination item -->
			<xsl:if test="$i = $page">
				<span class="current">
					<xsl:value-of select="$i+1"/>
				</span>
			</xsl:if>
			
			<!-- Recursive Template -->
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
	
	<xsl:template match="shop_currency/code">
		<xsl:param name="value" />
		
		<xsl:variable name="spaced" select="format-number($value, '# ###', 'my')" />
		
		<xsl:choose>
			<xsl:when test=". = 'USD'">$<xsl:value-of select="$spaced"/></xsl:when>
			<xsl:when test=". = 'EUR'">€<xsl:value-of select="$spaced"/></xsl:when>
			<xsl:when test=". = 'GBP'">£<xsl:value-of select="$spaced"/></xsl:when>
		<xsl:when test=". = 'RUB'"><xsl:value-of select="$spaced"/><i class="fa fa-ruble"></i></xsl:when>
			<xsl:when test=". = 'AUD'">AU$<xsl:value-of select="$spaced"/></xsl:when>
			<xsl:when test=". = 'CNY'"><xsl:value-of select="$spaced"/>元</xsl:when>
			<xsl:when test=". = 'JPY'"><xsl:value-of select="$spaced"/>¥</xsl:when>
			<xsl:when test=". = 'KRW'"><xsl:value-of select="$spaced"/>₩</xsl:when>
			<xsl:when test=". = 'PHP'"><xsl:value-of select="$spaced"/>₱</xsl:when>
			<xsl:when test=". = 'THB'"><xsl:value-of select="$spaced"/>฿</xsl:when>
			<xsl:when test=". = 'BRL'">R$<xsl:value-of select="$spaced"/></xsl:when>
		<xsl:when test=". = 'INR'"><xsl:value-of select="$spaced"/><i class="fa fa-inr"></i></xsl:when>
		<xsl:when test=". = 'TRY'"><xsl:value-of select="$spaced"/><i class="fa fa-try"></i></xsl:when>
		<xsl:when test=". = 'ILS'"><xsl:value-of select="$spaced"/><i class="fa fa-ils"></i></xsl:when>
			<xsl:otherwise><xsl:value-of select="$spaced"/> <xsl:value-of select="." /></xsl:otherwise>
		</xsl:choose>
	</xsl:template>
</xsl:stylesheet>