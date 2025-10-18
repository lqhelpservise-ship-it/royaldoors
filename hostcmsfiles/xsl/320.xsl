<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>

	<!--avmМагазинГруппыТоваровНаГлавной-->

	<xsl:template match="/">
		<xsl:apply-templates select="/shop"/>
	</xsl:template>


	<xsl:template match="/shop">
		<ul class="new__list avm-index-page-group">
			<xsl:apply-templates select="shop_group"/>
		</ul>
	</xsl:template>


	<!--ШАБЛОН ГРУППЫ-->
	<xsl:template match="shop_group">
		<li class="new__list__item product-item">
			<!--Не удалять пустой блок (отступ сверху)-->
			<div class="product-item__top">

			</div>

			<div class="product-item__body">
				<!--Картинка группы-->
				<div class="product-item__img-box">
					<a href="{url}">
						<xsl:choose>
							<xsl:when test="image_small != ''">
								<img src="{dir}{image_small}" alt="{name}" title="{name}" class="product-item__img"/>
							</xsl:when>
							<xsl:otherwise>
								<img src="/images/t8903001/img/noimage.jpg" alt="{name}" title="{name}" class="product-item__img"/>
							</xsl:otherwise>
						</xsl:choose>
					</a>
				</div>

				<!--Название группы-->
				<div class="product-item__text">
					<a href="{url}"><xsl:value-of select="name"/></a>
				</div>
			</div>
		</li>
	</xsl:template>
</xsl:stylesheet>