<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>
	
	<!--МагазинМенюСлеваСайт2-->

	<xsl:variable name="current_group_id" select="/shop/current_group_id"/>
	
	<xsl:template match="/">
		<xsl:apply-templates select="/shop"/>
	</xsl:template>
	
	<!-- Шаблон для магазина -->
	<xsl:template match="/shop">
		<ul class="sidebar__shop-menu shop-menu shop-menu--accordion">

			<!--<li class="shop-menu__item"><p class="shop-menu__link-box"><a href="{url}sales/" class="shop-menu__link sale-menu"><span class="shop-menu__icon"><img src="/images/t8903001/img/sale-icon-menu.png" alt="{name}"/></span>Распродажа</a></p></li>-->

			<xsl:apply-templates select="shop_group"/>
		</ul>
	</xsl:template>


	<!--ШАБЛОН КОРНЕВОЙ ГРУППЫ-->
	<xsl:template match="shop_group">
		<li class="shop-menu__item">
			<xsl:if test="@id = $current_group_id or count(.//shop_group[@id=$current_group_id]) = 1">
				<xsl:attribute name="class">shop-menu__item shop-menu__item--current</xsl:attribute>
			</xsl:if>
			
			<p class="shop-menu__link-box">
				<a href="{url}" class="shop-menu__link">
					<span class="shop-menu__icon">
						<xsl:choose>
							<xsl:when test="property_value[tag_name='iconmenu']/file != ''">
								<img src="{dir}{property_value[tag_name='iconmenu']/file}" alt="{name}"/>
							</xsl:when>
							<xsl:otherwise>
							</xsl:otherwise>
						</xsl:choose>
					</span>

					<xsl:value-of select="name"/>
				</a>
				
				<xsl:if test="shop_group">
					<span class="shop-menu__caret">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 149 256.1" width="7px" height="12px" fill="#808080"><path d="M145.4 136.5l-117.8 116c-4.7 4.7-12.3 4.7-17 0l-7.1-7.1c-4.7-4.7-4.7-12.3 0-17L105.8 128 3.6 27.6c-4.7-4.7-4.7-12.3 0-17l7.1-7.1c4.7-4.7 12.3-4.7 17 0l117.8 116c4.6 4.7 4.6 12.3-.1 17z"></path></svg>
					</span>
				</xsl:if>
			</p>

			<xsl:if test="shop_group">
				<ul class="shop-menu__level-2">
					<xsl:apply-templates select="shop_group" mode="submenu"/>
				</ul>
			</xsl:if>
		</li>
	</xsl:template>
	
	
	<!--ШАБЛОН ПОДГРУППЫ-->
	<xsl:template match="shop_group" mode="submenu">
		<li>
			<xsl:if test="@id = $current_group_id or count(.//shop_group[@id=$current_group_id]) = 1">
				<xsl:attribute name="class">sub_shop-menu__item--current</xsl:attribute>
			</xsl:if>
			
			<a href="{url}">
				<xsl:value-of select="name"/>
			</a>

			<xsl:if test="(@id = $current_group_id or count(.//shop_group[@id=$current_group_id]) = 1) and shop_group">
				<ul class="shop-menu__level-3">
					<xsl:apply-templates select="shop_group" mode="submenu"/>
				</ul>
			</xsl:if>
		</li>
	</xsl:template>
</xsl:stylesheet>