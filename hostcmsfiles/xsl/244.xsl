<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet SYSTEM "lang://232">
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>

	<!--ВерхнееМенюСайт2-->

	<!-- Запишем в константу ID структуры, данные для которой будут выводиться пользователю -->
	<xsl:variable name="current_structure_id" select="/site/current_structure_id"/>


	<xsl:template match="/site">
		<ul class="main-nav">
			<xsl:apply-templates select="structure[show=1]" />
		</ul>
	</xsl:template>


	<!--ШАБЛОН ЭЛЕМЕНТА СТРУКТУРЫ (КОРНЕВОЙ)-->
	<xsl:template match="structure">
		<li class="main-nav__item">
			<xsl:if test="$current_structure_id = @id or count(.//structure[@id=$current_structure_id]) = 1">
				<xsl:attribute name="class">main-nav__item main-nav__item--current</xsl:attribute>
			</xsl:if>

			<xsl:if test="structure[show=1] and ($current_structure_id = @id or count(.//structure[@id=$current_structure_id]) = 1)">
				<xsl:attribute name="class">main-nav__item main-nav__item--current</xsl:attribute>
			</xsl:if>

			<!-- Set $link variable -->
			<xsl:variable name="link">
				<xsl:choose>
					<!-- External link -->
					<xsl:when test="type = 3 and url != ''">
						<xsl:value-of disable-output-escaping="yes" select="url"/>
					</xsl:when>
					<!-- Internal link -->
					<xsl:otherwise>
						<xsl:value-of disable-output-escaping="yes" select="link"/>
					</xsl:otherwise>
				</xsl:choose>
			</xsl:variable>

			<p class="main-nav__link-box">
				<a href="{$link}"  class="main-nav__link" >

					<xsl:if test="structure[show=1]  or count(shop_group) &gt; 0">
						<xsl:attribute name="class">main-nav__link main-nav__link--has-dropdown</xsl:attribute>
					</xsl:if>

				<xsl:value-of select="name"/></a>
				<xsl:if test="structure[show=1] or count(shop_group) &gt; 0"><span class="main-nav__caret"></span></xsl:if>
			</p>


			<xsl:if test="structure[show=1] or count(shop_group) &gt; 0">
				<ul class="main-nav__dropdown">
					<xsl:if test="structure[show=1]">
						<xsl:apply-templates select="structure[show=1]" mode="submenu" />

						<xsl:if test="shop_group">
							<li class="main-nav__item-level-2 line"><span></span></li>
						</xsl:if>
					</xsl:if>

					<!--Корневые группы магазина-->
					<xsl:if test="shop_group">
						<xsl:apply-templates select="shop_group" mode="submenushop">
							<xsl:sort select="sorting" order="ascending" data-type="number"/>
						</xsl:apply-templates>
					</xsl:if>
				</ul>
			</xsl:if>
		</li>
	</xsl:template>


	<!--ШАБЛОН ЭЛЕМЕНТА СТРУКТУРЫ (ВЫПАДАЮЩИЙ)-->
	<xsl:template match="structure"  mode="submenu" >
		<li class="main-nav__item-level-2">
			<p class="main-nav__link-box-level-2">
				<a href="{link}" class="main-nav__link-level-2">
					<xsl:value-of select="name"/>
				</a>
			</p>
		</li>
	</xsl:template>


	<!--ШАБЛОН ГРУППЫ (КОРНЕВОЙ)-->
	<xsl:template match="shop_group"  mode="submenushop" >
		<li class="main-nav__item-level-2" data-sorting="{sorting}">
			<p class="main-nav__link-box-level-2">
				<a href="{link}" class="main-nav__link-level-2">
					<xsl:if test="shop_group">
						<xsl:attribute name="class">main-nav__link-level-2 main-nav__link-level-2--has-dropdown</xsl:attribute>
					</xsl:if>

					<xsl:value-of select="name"/>
				</a>

				<!--<xsl:if test="shop_group">
					<span class="main-nav__caret-level-2"></span>
				</xsl:if>-->
			</p>

			<!--<xsl:if test="shop_group">
				<ul class="main-nav__dropdown-level-3">
					<xsl:apply-templates select="shop_group" mode="submenushop2" />
				</ul>
			</xsl:if>-->
		</li>
	</xsl:template>


	<!--ШАБЛОН ГРУППЫ (ВЫПАДАЮЩИЙ)-->
	<xsl:template match="shop_group"  mode="submenushop2" >
		<li>
			<a href="{link}">
				<xsl:value-of select="name"/>
			</a>
		</li>
	</xsl:template>
</xsl:stylesheet>