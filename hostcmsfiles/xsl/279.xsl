<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>
	
	
	
	<xsl:template match="/">
		<xsl:apply-templates select="/shop"/>
	</xsl:template>
	
	
	<xsl:template match="/shop">
		
		<ul class="catalog__list">
			<xsl:apply-templates select="shop_group"/>
		</ul>
		
	</xsl:template>
	
	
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
</xsl:stylesheet>