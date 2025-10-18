<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>
	
	
	
	<xsl:template match="/">
		<xsl:apply-templates select="/informationsystem"/>
	</xsl:template>
	
	<xsl:variable name="n" select="number(3)"/>
	
	<xsl:template match="/informationsystem">
		
		
		<xsl:variable name="group" select="group"/>
		
		<xsl:if test="informationsystem_item">
			
			<div class="stock__head head-section">
				<h2><xsl:value-of select="name"/></h2>
				<a href="{url}">все акции</a>
			</div>
			
			<ul class="stock__banners banners-stock"><xsl:apply-templates select="informationsystem_item"/></ul>
			
		</xsl:if>
		
	</xsl:template>
	
	
	
	<xsl:template match="informationsystem_item">
		
		
		<li class="banners-stock__item">
			<a class="banners-stock__link" href="{url}">
				<xsl:if test="image_small!=''">
					<img class="banners-stock__img" src="{dir}{image_small}" width="379" height="198" alt="{name}"/>
				</xsl:if>
			<p class="banners-stock__button button"><span>Подробнее</span></p>
			</a>
		</li>
		
	</xsl:template>
	
</xsl:stylesheet>