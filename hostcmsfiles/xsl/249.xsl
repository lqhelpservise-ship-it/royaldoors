<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>
	
	
	<xsl:decimal-format name="my" decimal-separator="," grouping-separator=" "/>
	
	<xsl:template match="/">
		<xsl:apply-templates select="/site"/>
	</xsl:template>
	
	<xsl:template match="/site">
		<h1>Поиск</h1>
		
		<!-- Форма поиска -->
		<form method="get" action="/search/" class="searchform">
			<input id="search" type="text"  name="text" value="{query}" maxlength="200" class="searchform_input"/><xsl:text> </xsl:text>
			<input type="submit" class="buttonmedium" value="Искать"/>
		</form>
		
		<xsl:if test="query!=''">
			<p>
				<strong>Найдено <xsl:value-of select="total"/><xsl:text> </xsl:text><xsl:call-template name="declension">
				<xsl:with-param name="number" select="total"/></xsl:call-template></strong></p><br/><br/>
			
			<xsl:if test="total!=0">
				<ul class="product-catalog avm-compact avm-compact-catalog">
					<xsl:apply-templates select="search_page"/>
				</ul>
				
				<!-- Строка ссылок на другие страницы результата поиска -->
				
				
				<xsl:variable name="count_pages" select="ceiling(total div limit)"/>
				
				<xsl:variable name="visible_pages" select="5"/>
				
				<xsl:variable name="real_visible_pages"><xsl:choose>
						<xsl:when test="$count_pages &lt; $visible_pages"><xsl:value-of select="$count_pages"/></xsl:when>
						<xsl:otherwise><xsl:value-of select="$visible_pages"/></xsl:otherwise>
				</xsl:choose></xsl:variable>
				
				<!-- Считаем количество выводимых ссылок перед текущим элементом -->
				<xsl:variable name="pre_count_page"><xsl:choose>
						<xsl:when test="(page) - (floor($real_visible_pages div 2)) &lt; 0">
							<xsl:value-of select="page"/>
						</xsl:when>
						<xsl:when test="($count_pages  - (page) - 1) &lt; floor($real_visible_pages div 2)">
							<xsl:value-of select="$real_visible_pages - ($count_pages  - (page) - 1) - 1"/>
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
						<xsl:when test="0 &gt; (page) - (floor($real_visible_pages div 2) - 1)">
							<xsl:value-of select="$real_visible_pages - (page) - 1"/>
						</xsl:when>
						<xsl:when test="($count_pages  - (page) - 1) &lt; floor($real_visible_pages div 2)">
							<xsl:value-of select="$real_visible_pages - $pre_count_page - 1"/>
						</xsl:when>
						<xsl:otherwise>
							<xsl:value-of select="$real_visible_pages - $pre_count_page - 1"/>
						</xsl:otherwise>
				</xsl:choose></xsl:variable>
				
				<xsl:variable name="i"><xsl:choose>
						<xsl:when test="(page) + 1 = $count_pages"><xsl:value-of select="(page) - $real_visible_pages + 1"/></xsl:when>
						<xsl:when test="(page) - $pre_count_page &gt; 0"><xsl:value-of select="(page) - $pre_count_page"/></xsl:when>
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
		
		<xsl:if test="query = ''">
			<p>Введите поисковой запрос.</p>
		</xsl:if>
	</xsl:template>


	<xsl:template match="search_page">
		<xsl:variable name="shop_item_id" select="shop_item/@id"/>


		<li class="product-catalog__item product-item avm-single-item">
			<div class="product-item__top">
				<!--<xsl:if test="shop_item/property_value[tag_name='novinka']/value = 1">
					<p class="product-item__tag product-item__tag&#45;&#45;new">Новинка</p>
				</xsl:if>
				
				<xsl:if test="shop_item/discount != 0">
					<p class="product-item__tag product-item__tag&#45;&#45;stock">Акция</p>
				</xsl:if>-->

				<p class="product-item__tag product-item__tag--article"><xsl:value-of select="shop_item/marking"/></p>
				
			</div>
			
			<div class="product-item__body">
				<div class="product-item__img-box">
					
					<a href="{shop_item/url}"><xsl:choose>
							<xsl:when test="shop_item/image_small != ''">
								<img src="{shop_item/dir}{shop_item/image_small}" alt="{shop_item/name}" title="{shop_item/name}" class="product-item__img"/>
							</xsl:when>
							<xsl:otherwise>
								<img src="/images/t8903001/img/noimage.jpg" alt="{name}" title="{shop_item/name}" class="product-item__img"/>
							</xsl:otherwise>
					</xsl:choose></a>
					
				</div>
				<div class="product-item__text">
					<a href="{shop_item/url}"><xsl:value-of select="shop_item/name"/></a>
					<xsl:value-of disable-output-escaping="yes" select="shop_item/description" />
				</div>
				<p class="product-item__price">
					
					
					<xsl:choose>
						<xsl:when test="shop_item/price != 0">
					<ins><strong><xsl:value-of select="format-number(shop_item/price, '### ##0', 'my')"/></strong><xsl:text> </xsl:text><xsl:value-of select="shop_item/currency" /></ins>
						</xsl:when>
						<xsl:otherwise>
							<ins>Цену уточняйте</ins>
						</xsl:otherwise>
					</xsl:choose>
					
					
					
					<xsl:if test="shop_item/discount != 0">
				<del><strong><xsl:value-of select="format-number(shop_item/price + shop_item/discount, '### ##0', 'my')"/></strong><xsl:text> </xsl:text><xsl:value-of select="shop_item/currency" /></del>
					</xsl:if>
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

					<a class="product-item__button button" href="{shop_item/url}">Подробнее</a>
				</div>
			</div>
			
			<xsl:if test="count(shop_item/set/shop_item) != 0 and shop_item/property_value[tag_name='complect_edit']/value = 1">
				<form id="complex_form{shop_item/@id}" style="display:none">
					<xsl:apply-templates select="shop_item/set/shop_item[rest &gt; 0]" mode="catalog_complex_set"/>
				</form>
			</xsl:if>
			
		</li>
	</xsl:template>


	<xsl:template match="set/shop_item" mode="catalog_complex_set">
		<input type="hidden" id="shop_item_id_{@id}" name="add[]" value="{@id}"/>
		<input type="number" min="1" id="count_{@id}" name="count[]" value="{count}" autocomplete="off"/>
	</xsl:template>
	
	
	<xsl:template name="url" match="text()">
		<xsl:param name="str" select="."/>
		
		<xsl:param name="max">50</xsl:param>
		<xsl:param name="hvost">10</xsl:param>
		
		<xsl:param name="begin">
			<xsl:choose>
				<xsl:when test="string-length($str) &gt; $max">
					<xsl:value-of select="substring($str, 1, $max - $hvost)"/>
				</xsl:when>
				
				<xsl:otherwise>
					<xsl:value-of select="substring($str, 1)"/>
				</xsl:otherwise>
			</xsl:choose>
		</xsl:param>
		
		<xsl:param name="end">
			<xsl:choose>
				<xsl:when test="string-length($str) &gt; $max">
					<xsl:value-of select="substring($str, string-length($str) - $hvost + 1, $hvost)"/>
				</xsl:when>
				
				<xsl:otherwise>
				</xsl:otherwise>
			</xsl:choose>
		</xsl:param>
		
		
		<xsl:param name="result">
			<xsl:choose>
				<xsl:when test="$end != ''">
					<xsl:value-of select="concat($begin, '…', $end)"/>
				</xsl:when>
				<xsl:otherwise>
					<xsl:value-of select="$begin"/>
				</xsl:otherwise>
			</xsl:choose>
		</xsl:param>
		
		<xsl:value-of disable-output-escaping="yes" select="$result"/>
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
		
		
		
		<xsl:if test="$items_count &gt; $limit and ($page + $post_count_page + 1) &gt; $i">
			
			<!-- Ссылка на текущий узел структуры -->
			<xsl:variable name="link" select="/site/url" />
			
			<!-- Текст поискового запроса -->
			<xsl:variable name="queryencode">?text=<xsl:value-of select="/site/queryencode"/></xsl:variable>
			
			<!-- Определяем адрес ссылки -->
			<xsl:variable name="number_link">
				<xsl:choose>
					<!-- Если не нулевой уровень -->
					<xsl:when test="$i != 0">page-<xsl:value-of select="$i + 1"/>/</xsl:when>
					<!-- Иначе если нулевой уровень - просто ссылка на страницу со списком элементов -->
					<xsl:otherwise></xsl:otherwise>
				</xsl:choose>
			</xsl:variable>
			
			<!-- Выводим ссылку на первую страницу -->
			<xsl:if test="$page - $pre_count_page &gt; 0 and $i = $start_page">
			<a href="{$link}{$queryencode}"  class="pagination__link" style="text-decoration: none;"><span>←</span></a>
			</xsl:if>
			
			<!-- Ставим ссылку на страницу-->
			<xsl:if test="$i != $page">
				<xsl:if test="($page - $pre_count_page) &lt;= $i and $i &lt; $n">
					<!-- Выводим ссылки на видимые страницы -->
					<a href="{$link}{$number_link}{$queryencode}" class="pagination__link">
						<span><xsl:value-of select="$i + 1"/></span>
					</a>
				</xsl:if>
				
				<!-- Выводим ссылку на последнюю страницу -->
				<xsl:if test="$i+1 &gt;= ($page + $post_count_page + 1) and $n &gt; ($page + 1 + $post_count_page)">
					<!-- Выводим ссылку на последнюю страницу -->
				<a href="{$link}page-{$n}/{$queryencode}" class="pagination__link" style="text-decoration: none;"><span>→</span></a>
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
	
	<!-- Склонение после числительных -->
	<xsl:template name="declension">
		
		<xsl:param name="number" select="number"/>
		
		<!-- Именительный падеж -->
		<xsl:variable name="nominative">
			<xsl:text>товар</xsl:text>
		</xsl:variable>
		
		<!-- Родительный падеж, единственное число -->
		<xsl:variable name="genitive_singular">
			<xsl:text>товара</xsl:text>
		</xsl:variable>
		
		<xsl:variable name="genitive_plural">
			<xsl:text>товаров</xsl:text>
		</xsl:variable>
		
		<xsl:variable name="last_digit">
			<xsl:value-of select="$number mod 10"/>
		</xsl:variable>
		
		<xsl:variable name="last_two_digits">
			<xsl:value-of select="$number mod 100"/>
		</xsl:variable>
		
		<xsl:choose>
			<xsl:when test="$last_digit = 1 and $last_two_digits != 11">
				<xsl:value-of select="$nominative"/>
			</xsl:when>
			<xsl:when test="$last_digit = 2 and $last_two_digits != 12     or     $last_digit = 3 and $last_two_digits != 13     or     $last_digit = 4 and $last_two_digits != 14">
				<xsl:value-of select="$genitive_singular"/>
			</xsl:when>
			<xsl:otherwise>
				<xsl:value-of select="$genitive_plural"/>
			</xsl:otherwise>
		</xsl:choose>
	</xsl:template>
</xsl:stylesheet>