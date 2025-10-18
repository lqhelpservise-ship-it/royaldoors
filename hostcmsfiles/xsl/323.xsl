<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">

	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>

	<!--avmПреимуществаНаГлавнойСлайдер-->

	<xsl:template match="/">
		<xsl:apply-templates select="/informationsystem"/>
	</xsl:template>


	<xsl:template match="/informationsystem">
		<xsl:variable name="group" select="group"/>

		<div class="advantages avm-company-advantages--wrapper">
			<ul class="avm-company-advantages avm-company-advantages--slider">
				<xsl:apply-templates select="informationsystem_item"/>
			</ul>
		</div>
	</xsl:template>


	<!--ШАБЛОН ЭЛЕМЕНТА-->
	<xsl:template match="informationsystem_item">
		<li class="avm-single-item">
			<xsl:if test="position() = last()">
				<xsl:attribute name="class">avm-single-item avm-last-item</xsl:attribute>
			</xsl:if>

			<div class="avm-single-item-wrapper">
				<span class="avm-image-wrapper avm-left-column">
					<xsl:choose>
						<xsl:when test="image_small != ''">
							<img class="avm-image" src="{dir}{image_small}"  width="40" alt="{name}"/>
						</xsl:when>
						<xsl:when test="property_value[tag_name='svgcode']/value != ''">
							<xsl:value-of disable-output-escaping="yes" select="property_value[tag_name='svgcode']/value"/>
						</xsl:when>
						<xsl:otherwise>
						</xsl:otherwise>
					</xsl:choose>
				</span>

				<div class="avm-right-column">
					<div class="avm-header">
						<xsl:value-of select="name"/>
					</div>

					<div class="avm-text">
						<xsl:value-of disable-output-escaping="yes" select="description"/>
					</div>
				</div>
			</div>
		</li>
	</xsl:template>
</xsl:stylesheet>