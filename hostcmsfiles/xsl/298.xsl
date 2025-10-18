<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet SYSTEM "lang://1333">
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>
	
	<xsl:decimal-format name="my" decimal-separator="," grouping-separator=" "/>
	
	<xsl:template match="/shop">
		<xsl:choose>
			<xsl:when test="count(shop_favorite) &gt; 0">
				
				<h1>Избранные товары</h1>
				<ul class="product-catalog avm-compact avm-compact-catalog">
					<xsl:apply-templates select="shop_favorite/shop_item" />
				</ul>
				
			</xsl:when>
			<xsl:otherwise>
				<h1>Избранные товары</h1>
				
				<p>Вы не добавили ни одного товара в избранные!</p>

				<p><a href="{/shop/url}">Вернуться в интернет-магазин</a></p>
			</xsl:otherwise>
		</xsl:choose>
	</xsl:template>



	<xsl:template match="shop_item">
		<xsl:variable name="shop_item_id" select="@id"/>


		<li class="product-catalog__item product-item avm-single-item avm-single-item-favorite--container">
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
					<div class="avm-favorite-btn--container avm-shop-items-list">
						<div class="avm-wrapper">
							<!--AVM:: Товар всегда в избранном, т.к. это раздел Избранное-->
							<xsl:if test="/shop/favorite/shop_item[@id = $shop_item_id]/node() or 1=1">
								<xsl:attribute name="class">avm-wrapper avm-is-favorite</xsl:attribute>
							</xsl:if>

							<img class="avm-image" src="/__site/royaldoors.shop/images/favorite_icon.png" alt="избранное"
							onclick="return $.addFavorite('/shop/favorite/', {@id}, this)"/>
						</div>
					</div>

					<a class="product-item__button button" href="{url}">Подробнее</a>
				</div>
				
				
			</div>
			
			<xsl:if test="count(set/shop_item) != 0 and property_value[tag_name='complect_edit']/value = 1">
				<form id="complex_form{@id}" style="display:none">
					<xsl:apply-templates select="set/shop_item[rest &gt; 0]" mode="catalog_complex_set"/>
				</form>
			</xsl:if>
		</li>
	</xsl:template>
	
	
	<xsl:template match="set/shop_item" mode="catalog_complex_set">
		<input type="hidden" id="shop_item_id_{@id}" name="add[]" value="{@id}"/>
		<input type="number" min="1" id="count_{@id}" name="count[]" value="{count}" autocomplete="off"/>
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