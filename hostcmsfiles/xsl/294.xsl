<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">

	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>

	<!--БаннерыНаГлавнойСайт2 - ЗАМЕНА НА SWIPER CUBE-->

	<xsl:template match="/">
		<xsl:apply-templates select="/informationsystem"/>
	</xsl:template>

	<xsl:template match="/informationsystem">
		<!-- Swiper внутри существующих контейнеров .offer-slider-box и .offer-slider -->
		<div class="swiper rd-cube-swiper">
			<div class="swiper-wrapper">
				<xsl:apply-templates select="informationsystem_item"/>
			</div>

			<!-- Навигация Swiper -->
			<div class="swiper-pagination rd-cube-pagination"></div>
			<div class="swiper-button-prev rd-cube-button-prev"></div>
			<div class="swiper-button-next rd-cube-button-next"></div>
		</div>
	</xsl:template>

	<xsl:template match="informationsystem_item">
		<!-- Каждый слайд с сохранением структуры offer-slider__item -->
		<div class="swiper-slide">
			<div class="offer-slider__item">
				<xsl:choose>
					<xsl:when test="property_value[tag_name='linkbanner']/value != ''">
						<a class="offer-slider__link" href="{property_value[tag_name='linkbanner']/value}">
							<xsl:if test="property_value[tag_name = 'bTargetBlank']/value = 1">
								<xsl:attribute name="target">_blank</xsl:attribute>
							</xsl:if>
							<img class="offer-slider__img" src="{dir}{image_large}?v=100" alt="{name}"/>
							<p class="offer-slider__button"><span>Подробнее</span></p>
						</a>
					</xsl:when>
					<xsl:otherwise>
						<img class="offer-slider__img" src="{dir}{image_large}?v=100" alt="{name}"/>
					</xsl:otherwise>
				</xsl:choose>
			</div>
		</div>
	</xsl:template>

</xsl:stylesheet>