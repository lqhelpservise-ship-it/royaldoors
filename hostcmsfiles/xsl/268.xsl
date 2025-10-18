<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>
	
	<!-- МагазинКорзинаКраткая -->
	
	<xsl:decimal-format name="my" decimal-separator="," grouping-separator=" "/>
	
	<xsl:template match="/shop">
		
		
		
		<a class="header-actions__link" href="{/shop/url}cart/">
			<p class="header-actions__icon-box">
				
				
				<svg class="header-actions__icon"  aria-hidden="true"  width="32px" height="30px" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 446.9 420.6" fill="#010101"><path d="M444.3 80.2c-2.6-3.7-6.7-5.9-11.1-6.1l-277.3-12c-8-.3-14.6 5.8-14.9 13.7-.3 7.9 5.8 14.6 13.7 14.9l258.4 11.1-50.8 158.5H136.2L95.4 38c-.9-4.9-4.2-8.9-8.9-10.8L19.6 1C12.2-1.9 3.9 1.7 1 9.1c-2.9 7.4.7 15.7 8.1 18.6l59.5 23.4 41.6 226.3c1.3 6.8 7.2 11.7 14.1 11.7h6.9l-15.7 43.7c-1.3 3.7-.8 7.7 1.5 10.9 2.2 3.2 5.9 5.1 9.8 5.1h11c-6.8 7.6-11 17.6-11 28.7 0 23.7 19.3 43 43 43s43-19.3 43-43c0-11-4.2-21.1-11-28.7h93.8c-6.8 7.6-11 17.6-11 28.7 0 23.7 19.3 43 43 43s43-19.3 43-43c0-11-4.2-21.1-11-28.7H373c6.6 0 11.9-5.3 11.9-11.9 0-6.6-5.3-11.9-11.9-11.9H143.7l12.9-35.8h216.2c6.2 0 11.8-4 13.7-10l59.7-186.4c1.3-4.3.6-8.9-1.9-12.6zM169.7 396.7c-10.5 0-19.1-8.6-19.1-19.1s8.6-19.1 19.1-19.1 19.1 8.6 19.1 19.1-8.6 19.1-19.1 19.1zm157.7 0c-10.5 0-19.1-8.6-19.1-19.1s8.6-19.1 19.1-19.1 19.1 8.6 19.1 19.1-8.6 19.1-19.1 19.1z"/></svg>
				
				
				<span class="header-actions__counter"><xsl:value-of select="sum(shop_cart[postpone = 0]/quantity)"/></span>
			</p>
			<p class="header-actions__text">Корзина</p>
		</a>
		
		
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