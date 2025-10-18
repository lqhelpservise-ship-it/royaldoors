<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet SYSTEM "lang://1334">
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>
	
	<!-- МагазинИзбранноеКраткое -->
	
	<xsl:decimal-format name="my" decimal-separator="," grouping-separator=" "/>
	
	<xsl:template match="/shop">
		
		<xsl:variable name="totalQuantity" select="count(//shop_favorite)" />
		
		
		<li class="header-actions__item header-actions__item--favorites" id="little-favorite">
			<a class="header-actions__link" href="{/shop/url}favorite/">
				<p class="header-actions__icon-box">
					
					<svg class="header-actions__icon"  xmlns="http://www.w3.org/2000/svg"  width="30px" height="30px" viewBox="0 0 471.7 414.7" fill="#fff"><path d="M433.6 38.5C408.9 13.8 376.2.3 341.3.3s-67.7 13.6-92.4 38.3L236 51.5l-13.1-13.1C198.2 13.7 165.3 0 130.4 0 95.6 0 62.8 13.6 38.2 38.2 13.5 62.9-.1 95.7 0 130.6c0 34.9 13.7 67.6 38.4 92.3l187.8 187.8c2.6 2.6 6.1 4 9.5 4s6.9-1.3 9.5-3.9l188.2-187.5c24.7-24.7 38.3-57.5 38.3-92.4.1-34.9-13.4-67.7-38.1-92.4zm-19.2 165.7l-178.7 178L57.4 203.9C37.8 184.3 27 158.3 27 130.6s10.7-53.7 30.3-73.2c19.5-19.5 45.5-30.3 73.1-30.3 27.7 0 53.8 10.8 73.4 30.4l22.6 22.6c5.3 5.3 13.8 5.3 19.1 0l22.4-22.4c19.6-19.6 45.7-30.4 73.3-30.4 27.6 0 53.6 10.8 73.2 30.3 19.6 19.6 30.3 45.6 30.3 73.3.1 27.7-10.7 53.7-30.3 73.3z"/></svg>
					
					<span class="header-actions__counter"><xsl:value-of select="$totalQuantity"/></span>
				</p>
				<p class="visually-hidden">Избранное</p>
			</a>
		</li>
		
		
		
		
		
	</xsl:template>
</xsl:stylesheet>