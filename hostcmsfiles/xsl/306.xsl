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
			
			<div class="shop-group-title">
				<xsl:choose>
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
					<xsl:when test="shop_producer/node()">
						<h1>
							<xsl:if test="$group != 0">
								<xsl:value-of disable-output-escaping="yes" select="$current_group/name"/><xsl:text> </xsl:text>
							</xsl:if>
							<xsl:value-of disable-output-escaping="yes" select="shop_producer/name"/>
						</h1>
					</xsl:when>
					<xsl:when test="$group = 0">
						<h1><xsl:value-of disable-output-escaping="yes" select="name"/></h1>
					</xsl:when>
					<xsl:otherwise>
						<h1>
							<xsl:value-of disable-output-escaping="yes" select="$current_group/name"/>
						</h1>
					</xsl:otherwise>
				</xsl:choose>
				
			</div>
			
			
			<!-- Processing of the selected tag -->
			<xsl:if test="count(tag)">
			<p class="h2">Метка — <strong><xsl:value-of select="tag/name"/></strong>.</p>
				<xsl:if test="tag/description != ''">
					<p><xsl:value-of select="tag/description" disable-output-escaping="yes" /></p>
				</xsl:if>
			</xsl:if>
			
			<!-- Show subgroups if there are subgroups and not processing of the selected tag -->
			<xsl:if test="count(tag) = 0 and count(shop_producer) = 0 and count(//shop_group[parent_id=$group]) &gt; 0 and filterIsUsed = 0">
				<ul class="catalog__list catalog-inner">
					<xsl:apply-templates select=".//shop_group[parent_id=$group]"/>
				</ul>
			</xsl:if>
			
			<xsl:if test="count(shop_item) &gt; 0 or /shop/filter = 1">
				
				
				
				<!-- Выводим товары магазина -->
				<ul class="product-catalog">
					<xsl:apply-templates select="shop_item" />
				</ul>
				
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
				
				<div style="clear: both"></div>
				
			</xsl:if>
			
			
			
			
			<xsl:choose>
				<xsl:when test="shop_filter_seo/node()">
					<xsl:if test="count(tag) = 0 and page = 0 and shop_filter_seo/text != ''">
						<div class="catalog-info"><xsl:value-of disable-output-escaping="yes" select="shop_filter_seo/text"/></div>
					</xsl:if>
				</xsl:when>
				<xsl:when test="shop_producer/node()">
					<xsl:if test="count(tag) = 0 and page = 0 and shop_producer/description != ''">
						<div class="catalog-info"><xsl:value-of disable-output-escaping="yes" select="shop_producer/description"/></div>
					</xsl:if>
				</xsl:when>
				<xsl:when test="$group = 0">
					<xsl:if test="count(tag) = 0 and page = 0 and description != ''">
						<div class="catalog-info"><xsl:value-of disable-output-escaping="yes" select="description"/></div>
					</xsl:if>
				</xsl:when>
				<xsl:otherwise>
					<xsl:if test="count(tag) = 0 and page = 0 and $current_group/description != ''">
						<div class="catalog-info"><xsl:value-of disable-output-escaping="yes" select="$current_group/description"/></div>
					</xsl:if>
				</xsl:otherwise>
			</xsl:choose>
			
			
			<!-- Есть просмотренные товары -->
			<xsl:if test="viewed/shop_item">
				<div class="additional-goods additional-goods--watched">
					<div class="additional-goods__head head-section">
						<h2>Просмотренные товары</h2>
					</div>
					
					<ul class="product-catalog">
						<xsl:apply-templates select="viewed/shop_item[position() &lt; 4]" />
					</ul>
				</div>
			</xsl:if>
		</form>
	</xsl:template>
	
	<!-- Шаблон для товара -->
	<xsl:template match="shop_item">
		<li class="product-catalog__item product-item">
			<div class="product-item__top">
				
				<xsl:if test="property_value[tag_name='novinka']/value = 1">
					<p class="product-item__tag product-item__tag--new">Новинка</p>
				</xsl:if>
				
				<xsl:if test="discount != 0">
					<p class="product-item__tag product-item__tag--stock">Акция</p>
				</xsl:if>

				<p class="product-item__tag product-item__tag--article"><xsl:value-of select="marking"/></p>
				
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
					
					
					<!-- Меняем кнопку если у товара есть модификации (нечего класть в корзину) на ссылку на страницу товара -->
					
					<div class="product-item__add-to-cart">
						<xsl:choose>
							<xsl:when test="count(modifications/shop_item) &gt; 0">
								<a class="product-item__button button" href="{url}">Перейти к выбору</a>
							</xsl:when>
							<xsl:otherwise>
								
								<input class="product-item__quantity quantity" type="number" id="item-quantity{@id}" value="1" min="1"/>
								<a class="product-item__button button" href="{/shop/url}cart/?add={@id}" onclick="return $.addIntoCart('{/shop/url}cart/', {@id}, $('#item-quantity{@id}').val())">
									
									<xsl:if test="count(set/shop_item) != 0 and property_value[tag_name='complect_edit']/value = 1">
										<xsl:attribute name="onclick">return $.addIntoCartComplex('<xsl:value-of select="/shop/url"/>cart/', $('#complex_form<xsl:value-of select="@id"/>'))</xsl:attribute>
									</xsl:if>
									
								В корзину</a>
								
								<xsl:if test="count(set/shop_item) != 0 and property_value[tag_name='complect_edit']/value = 1">
									<div id="complex_form{@id}" style="display:none" class="formdiv">
										<xsl:apply-templates select="set/shop_item[rest &gt; 0]" mode="catalog_complex_set"/>
									</div>
								</xsl:if>
								
							</xsl:otherwise>
						</xsl:choose>
					</div>
				</xsl:if>
				
				
			</div>
		</li>
	</xsl:template>
	
	<xsl:template match="set/shop_item" mode="catalog_complex_set">
		<input type="hidden" id="shop_item_id_{@id}" name="add[]" value="{@id}"/>
		<input type="number" min="1" id="count_{@id}" name="count[]" value="{count}" autocomplete="off"/>
	</xsl:template>
	
	<!-- Шаблон для групп товара -->
	<xsl:template match="shop_group">
		<li class="catalog__item">
			<a class="catalog__link" href="{url}">
				<p class="catalog__img">
					
					<xsl:choose>
						<xsl:when test="image_small != ''">
							<img src="{dir}{image_small}" alt="{name}" title="{name}"/>
						</xsl:when>
						<xsl:otherwise>
							<img src="/images/t8903001/img/noimage.jpg" alt="{name}" title="{name}"/>
						</xsl:otherwise>
					</xsl:choose>
					
				</p>
				<p class="catalog__name"><xsl:value-of select="name"/></p>
			</a>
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
					<xsl:value-of disable-output-escaping="yes" select="compare_name"/>
				</a>
			</td>
		</tr>
	</xsl:template>
	
	<!-- Метки для товаров -->
	<xsl:template match="tag">
		<a href="{/shop/url}tag/{urlencode}/" class="tag">
			<xsl:value-of select="tag_name"/>
		</a>
		<xsl:if test="position() != last()">
			<xsl:text>, </xsl:text>
		</xsl:if>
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
		
		
		
		
		
		<xsl:if test="$items_count &gt; $limit and ($page + $post_count_page + 1) &gt; $i">
			
			<!-- Set $link variable -->
		<xsl:variable name="number_link"><xsl:if test="$i != 0">page-<xsl:value-of select="$i + 1"/>/</xsl:if></xsl:variable>
			
			<!-- First pagination item -->
			<xsl:if test="$page - $pre_count_page &gt; 0 and $i = $start_page">
				<li>
				<a href="{$filter-path}{$tag_path}{$filter-get}" class="page_link pagination__link" style="text-decoration: none;"><span>&#8592;</span></a>
				</li>
			</xsl:if>
			
			<!-- Pagination item -->
			<xsl:if test="$i != $page">
				<xsl:if test="($page - $pre_count_page) &lt;= $i and $i &lt; $n">
					<!-- Pagination item -->
					<a href="{$filter-path}{$number_link}{$tag_path}{$filter-get}" class="page_link pagination__link">
						<xsl:value-of select="$i + 1"/>
					</a>
				</xsl:if>
				
				<!-- Last pagination item -->
				<xsl:if test="$i+1 &gt;= ($page + $post_count_page + 1) and $n &gt; ($page + 1 + $post_count_page)">
					<!-- Last pagination item -->
					<a href="{$filter-path}page-{$n}/{$tag_path}{$filter-get}" class="page_link pagination__link" style="text-decoration: none;">
						<span>&#x2192;</span>
					</a>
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
				<span class="current pagination__current">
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
	
	<!-- Вывод рейтинга -->
	<xsl:template name="show_average_grade">
		<xsl:param name="grade" select="0"/>
		<xsl:param name="const_grade" select="0"/>
		
		<!-- Чтобы избежать зацикливания -->
		<xsl:variable name="current_grade" select="$grade * 1"/>
		
		<xsl:choose>
			<!-- Если число целое -->
			<xsl:when test="floor($current_grade) = $current_grade and not($const_grade &gt; ceiling($current_grade))">
				
				<xsl:if test="$current_grade - 1 &gt; 0">
					<xsl:call-template name="show_average_grade">
						<xsl:with-param name="grade" select="$current_grade - 1"/>
						<xsl:with-param name="const_grade" select="$const_grade - 1"/>
					</xsl:call-template>
				</xsl:if>
				
				<xsl:if test="$current_grade != 0">
					<img src="/images/star-full.png"/>
				</xsl:if>
			</xsl:when>
			<xsl:when test="$current_grade != 0 and not($const_grade &gt; ceiling($current_grade))">
				
				<xsl:if test="$current_grade - 0.5 &gt; 0">
					<xsl:call-template name="show_average_grade">
						
						<xsl:with-param name="grade" select="$current_grade - 0.5"/>
						<xsl:with-param name="const_grade" select="$const_grade - 1"/>
					</xsl:call-template>
				</xsl:if>
				
				<img src="/images/star-half.png"/>
			</xsl:when>
			
			<!-- Выводим серые звездочки, пока текущая позиция не дойдет то значения, увеличенного до целого -->
			<xsl:otherwise>
				<xsl:call-template name="show_average_grade">
					<xsl:with-param name="grade" select="$current_grade"/>
					<xsl:with-param name="const_grade" select="$const_grade - 1"/>
				</xsl:call-template>
				<img src="/images/star-empty.png"/>
			</xsl:otherwise>
		</xsl:choose>
	</xsl:template>
	
</xsl:stylesheet>