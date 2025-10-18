<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>
	
	<!--ПреимуществаНаГлавнойСайт2-->

	<xsl:variable name="n" select="number(3)"/>


	<xsl:template match="/">
		<xsl:apply-templates select="/informationsystem"/>
	</xsl:template>
	

	<xsl:template match="/informationsystem">
		<xsl:variable name="group" select="group"/>

		<div class="advantages">
			<ul class="avm-company-advantages">
				<xsl:apply-templates select="informationsystem_item"/>
			</ul>
		</div>
	</xsl:template>
	

	<!--ШАБЛОН ЭЛЕМЕНТА-->
	<xsl:template match="informationsystem_item">
		<li class="avm-single-item avm-single-item--{@id}">
			<span>
				<xsl:choose>
					<xsl:when test="image_small != ''">
						<img src="{dir}{image_small}"  width="40" alt="{name}"/>
					</xsl:when>
					<xsl:when test="property_value[tag_name='svgcode']/value != ''">
						<xsl:value-of disable-output-escaping="yes" select="property_value[tag_name='svgcode']/value"/>
					</xsl:when>
					<xsl:otherwise>
					</xsl:otherwise>
				</xsl:choose>
			</span>

			<strong><xsl:value-of select="name"/></strong>
			<xsl:value-of disable-output-escaping="yes" select="description"/>
		</li>
	</xsl:template>
</xsl:stylesheet>