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
	
	
	
	<xsl:template match="/informationsystem">
		
		
		<xsl:variable name="group" select="group"/>
		
		
		<xsl:apply-templates select="informationsystem_item"/>
		
		
	</xsl:template>
	
	
	<xsl:template match="informationsystem_item">
		
		
		
		
		
		<xsl:choose>
			<xsl:when test="property_value[tag_name='linkbanner']/value != ''">
				<a  class="sidebar__banner" href="{property_value[tag_name='linkbanner']/value}">
					<img src="{dir}{image_large}" alt="{name}"/>
				</a>
			</xsl:when>
			<xsl:otherwise>
				<img src="{dir}{image_large}" alt="{name}"/>
			</xsl:otherwise>
		</xsl:choose>
		
		
		
		
		
		
		
		
	</xsl:template>
	
</xsl:stylesheet>