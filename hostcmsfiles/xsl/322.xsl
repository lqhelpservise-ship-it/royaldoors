<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet SYSTEM "lang://1333">
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>

	<!--avmПопулярныеГруппыИТоварыНаГлавной-->

	<xsl:decimal-format name="my" decimal-separator="," grouping-separator=" "/>


	<xsl:template match="/shop">
		<xsl:if test="count(shop_item) &gt; 0">
			<div class="new avm-popular-slider--container">
				<xsl:if test="sHeader != ''">
					<div class="new__head head-section head-section--accent">
						<h2>
							<xsl:value-of select="sHeader"/>
						</h2>
					</div>
				</xsl:if>

				<ul class="product-catalog avm-compact avm-index-page avm-slider avm-index-page-popular-slider owl-dot-style">
					<xsl:if test="count(shop_group) &gt; 0">
						<xsl:apply-templates select="shop_group" />
					</xsl:if>

					<xsl:if test="count(shop_item) &gt; 0">
						<xsl:apply-templates select="shop_item" />
					</xsl:if>
				</ul>
			</div>
		</xsl:if>
	</xsl:template>


	<!--ШАБЛОН ГРУППЫ-->
	<xsl:template match="shop_group">
		<li class="new__list__item product-item avm-single-item avm-shop-group">
			<div class="product-item__top">
				<p class="product-item__tag product-item__tag--article">

				</p>
			</div>

			<div class="product-item__body">
				<div class="product-item__img-box">
					<a href="{url}">
						<xsl:choose>
							<xsl:when test="image_small != ''">
								<img src="{dir}{image_small}" alt="{name}" title="{name}" class="product-item__img"/>
							</xsl:when>
							<xsl:otherwise>
								<img src="/images/t8903001/img/noimage.jpg" alt="{name}" title="{name}" class="product-item__img"/>
							</xsl:otherwise>
						</xsl:choose>
					</a>
				</div>

				<div class="product-item__text">
					<a href="{url}">
						<xsl:value-of select="name"/>
					</a>
				</div>

				<p class="product-item__price">

				</p>

				<div class="product-item__add-to-cart">
					<a class="product-item__button button" href="{url}">Подробнее</a>
				</div>
			</div>
		</li>
	</xsl:template>


	<!--ШАБЛОН ТОВАРА-->
	<xsl:template match="shop_item">
		<xsl:variable name="shop_item_id" select="@id"/>


		<li class="new__list__item product-item avm-single-item avm-shop-item">
			<div class="product-item__top">
				<p class="product-item__tag product-item__tag--article">
					<xsl:value-of select="marking"/>
				</p>
			</div>

			<div class="product-item__body">
				<div class="product-item__img-box">
					<a href="{url}">
						<xsl:choose>
							<xsl:when test="image_small != ''">
								<img src="{dir}{image_small}" alt="{name}" title="{name}" class="product-item__img"/>
							</xsl:when>
							<xsl:otherwise>
								<img src="/images/t8903001/img/noimage.jpg" alt="{name}" title="{name}" class="product-item__img"/>
							</xsl:otherwise>
						</xsl:choose>
					</a>
				</div>

				<div class="product-item__text">
					<a href="{url}">
						<xsl:value-of select="name"/>
					</a>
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
			</div>
		</li>
	</xsl:template>
</xsl:stylesheet>