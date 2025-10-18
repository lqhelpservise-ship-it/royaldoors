<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>
	
	<xsl:decimal-format name="my" decimal-separator="," grouping-separator=" "/>
	
	<!-- Шаблон для типов доставки -->
	<xsl:template match="/shop">
		
		<div class="checkout__options options-checkout">
			
			<br/>
			<h2>Способ доставки</h2>
			
			
			<!-- Проверяем количество способов доставки -->
			<xsl:choose>
				<xsl:when test="count(shop_delivery) = 0">
					<p>По выбранным Вами условиям доставка не возможна, заказ будет оформлен без доставки.</p>
					<p>Уточнить данные о доставке Вы можете, связавшись с представителем нашей компании.</p>
					<input type="hidden" name="shop_delivery_condition_id" value="0"/>
				</xsl:when>
				<xsl:otherwise>
					
					<ul class="options-checkout__list">
						<xsl:apply-templates select="shop_delivery"/>
					</ul>
					
					<div class="formpayment"></div>
					
				</xsl:otherwise>
			</xsl:choose>
			
		</div>
		
		
	</xsl:template>
	
	<xsl:template match="shop_delivery">
		
		
		<li class="options-checkout__item">
			<input class="options-checkout__field visually-hidden shop_delivery" id="options-checkout-{@id}" type="radio" value="{shop_delivery_condition/@id}" name="shop_delivery_condition_id">
				<xsl:if test="position() = 1">
					<xsl:attribute name="checked">checked</xsl:attribute>
				</xsl:if>
			</input>
			<label class="options-checkout__label" for="options-checkout-{@id}">
				<span class="options-checkout__icon">
					<img src="{./dir}{./image}" alt=""/>
				</span>
				<span class="options-checkout__text">
					<xsl:value-of select="name"/>
				</span>
				<br/>
				<span  class="options-checkout__price">
					
					<xsl:choose>
						<xsl:when test="shop_delivery_condition/price &gt; 0">
							<xsl:value-of select="format-number(shop_delivery_condition/price, '### ##0', 'my')"/><xsl:text> </xsl:text><xsl:value-of select="/shop/shop_currency/sign"/>
						</xsl:when>
						<xsl:otherwise>
							Бесплатно
						</xsl:otherwise>
					</xsl:choose>
				</span>
			</label>
			
			<xsl:if test="position() = 1">
				<script>
					$(document).ready(function() {
					$.loadingScreen('show');
					$('.formpayment').load('/shop/cart/', { shop_delivery_condition_id: '<xsl:value-of select="shop_delivery_condition/@id"/>', step: '3' });
					});
				</script>
			</xsl:if>
			
		</li>
		
		
		
	</xsl:template>
</xsl:stylesheet>