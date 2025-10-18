<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">

	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>

	<!--ДИАГНОСТИКА XSL 328-->

	<xsl:template match="/">
		<!-- Яркий маркер что XSL 328 работает -->
		<div style="background: red; color: white; padding: 20px; font-size: 24px; text-align: center; border: 5px solid yellow; margin: 10px 0;">
			🔥 XSL 328 РАБОТАЕТ! Количество элементов: <xsl:value-of select="count(//informationsystem_item)"/>
		</div>

		<xsl:apply-templates select="/informationsystem"/>
	</xsl:template>

	<xsl:template match="/informationsystem">
		<div style="border: 3px solid blue; padding: 10px; margin: 10px;">
			<h3 style="color: blue;">ДИАГНОСТИКА ИНФОРМАЦИОННОЙ СИСТЕМЫ</h3>
			<p>ID системы: <xsl:value-of select="@id"/></p>
			<p>Количество элементов: <xsl:value-of select="count(informationsystem_item)"/></p>

			<!-- Структура для Swiper -->
			<div class="offer-slider-box" style="border: 2px solid green; padding: 10px;">
				<h4 style="color: green;">КОНТЕЙНЕР SWIPER</h4>
				<div class="offer-slider swiper rd-cube-swiper" style="border: 2px solid purple; min-height: 200px;">
					<h5 style="color: purple;">ОСНОВНОЙ SWIPER</h5>
					<div class="swiper-wrapper" style="border: 2px solid orange;">
						<h6 style="color: orange;">WRAPPER - Элементы:</h6>
						<xsl:apply-templates select="informationsystem_item"/>
					</div>

					<!-- Навигация -->
					<div class="swiper-pagination rd-cube-pagination" style="background: cyan; height: 20px; margin: 10px 0;"></div>
					<div class="swiper-button-prev rd-cube-button-prev" style="background: lime; width: 40px; height: 40px; position: relative; display: inline-block; margin: 5px;">PREV</div>
					<div class="swiper-button-next rd-cube-button-next" style="background: pink; width: 40px; height: 40px; position: relative; display: inline-block; margin: 5px;">NEXT</div>
				</div>
			</div>
		</div>
	</xsl:template>

	<xsl:template match="informationsystem_item">
		<div class="swiper-slide" style="border: 1px solid red; margin: 5px; padding: 5px; display: inline-block; width: 200px;">
			<h6 style="color: red;">СЛАЙД #<xsl:value-of select="position()"/></h6>
			<div class="offer-slider__item">
				<p><strong>Название:</strong> <xsl:value-of select="name"/></p>
				<p><strong>Изображение:</strong> <xsl:value-of select="dir"/><xsl:value-of select="image_large"/></p>
				<p><strong>Ссылка:</strong> <xsl:value-of select="property_value[tag_name='linkbanner']/value"/></p>

				<xsl:choose>
					<xsl:when test="property_value[tag_name='linkbanner']/value != ''">
						<a class="offer-slider__link" href="{property_value[tag_name='linkbanner']/value}" style="display: block; border: 1px solid blue;">
							<img class="offer-slider__img" src="{dir}{image_large}?v=100" alt="{name}" style="width: 100%; max-width: 180px; height: auto;"/>
							<p class="offer-slider__button" style="background: yellow; color: black; padding: 5px;"><span>Подробнее</span></p>
						</a>
					</xsl:when>
					<xsl:otherwise>
						<img class="offer-slider__img" src="{dir}{image_large}?v=100" alt="{name}" style="width: 100%; max-width: 180px; height: auto;"/>
					</xsl:otherwise>
				</xsl:choose>
			</div>
		</div>
	</xsl:template>

</xsl:stylesheet>