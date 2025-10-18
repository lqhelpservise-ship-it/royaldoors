<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">

	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict"
		doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN"
		encoding="utf-8"
		indent="yes"
		method="html"
		omit-xml-declaration="no"
		version="1.0"
	media-type="text/xml"/>

	<xsl:template match="/">
		<xsl:apply-templates select="/informationsystem"/>
	</xsl:template>

	<xsl:template match="/informationsystem">
		<!-- Контейнер баннера -->
		<div class="avm-slidebox--container">
			<div class="wrapper">
				<!-- Swiper контейнер -->
				<div class="swiper rd-cube-swiper">
					<div class="swiper-wrapper">
						<xsl:apply-templates select="informationsystem_item"/>
					</div>

					<!-- Навигация -->
					<div class="swiper-button-next"></div>
					<div class="swiper-button-prev"></div>

					<!-- Пагинация -->
					<div class="swiper-pagination"></div>
				</div>
			</div>
		</div>
	</xsl:template>

	<xsl:template match="informationsystem_item">
		<div class="swiper-slide">
			<xsl:choose>
				<!-- Если есть ссылка -->
				<xsl:when test="property_value[tag_name='linkbanner']/value != ''">
					<a href="{property_value[tag_name='linkbanner']/value}">
						<xsl:if test="property_value[tag_name='bTargetBlank']/value = 1">
							<xsl:attribute name="target">_blank</xsl:attribute>
							<xsl:attribute name="rel">noopener noreferrer</xsl:attribute>
						</xsl:if>

						<!-- ЧИСТОЕ изображение без inline стилей -->
						<img src="{dir}{image_large}"
						alt="{name}" />
					</a>
				</xsl:when>

				<!-- Если нет ссылки -->
				<xsl:otherwise>
					<!-- ЧИСТОЕ изображение без inline стилей -->
					<img src="{dir}{image_large}"
					alt="{name}" />
				</xsl:otherwise>
			</xsl:choose>
		</div>
	</xsl:template>

</xsl:stylesheet>