<?xml version="1.0" encoding="utf-8"?>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	xmlns:php="http://php.net/xsl"
	exclude-result-prefixes="hostcms php">
	<xsl:output method="html" encoding="utf-8" indent="yes"/>

	<!-- Обрезатель строки до N символов -->
	<xsl:template name="excerpt">
		<xsl:param name="src"/>
		<xsl:param name="len" select="180"/>
		<xsl:variable name="s" select="normalize-space($src)"/>
		<xsl:choose>
			<xsl:when test="string-length($s) &gt; $len">
				<xsl:value-of select="substring($s, 1, $len)"/><xsl:text>…</xsl:text>
			</xsl:when>
			<xsl:otherwise><xsl:value-of select="$s"/></xsl:otherwise>
		</xsl:choose>
	</xsl:template>

	<xsl:template match="/">
		<xsl:apply-templates select="/informationsystem"/>
	</xsl:template>

	<xsl:template match="/informationsystem">
		<xsl:variable name="group" select="group"/>
		<div class="helpful">
			<h1>
				<xsl:choose>
					<xsl:when test="$group = 0">
						<span hostcms:id="{@id}" hostcms:field="name" hostcms:entity="informationsystem">
							<xsl:value-of select="name"/>
						</span>
					</xsl:when>
					<xsl:otherwise>
						<span hostcms:id="{$group}" hostcms:field="name" hostcms:entity="informationsystem_group">
							<xsl:value-of select=".//informationsystem_group[@id=$group]/name"/>
						</span>
					</xsl:otherwise>
				</xsl:choose>
			</h1>

			<div class="helpful-grid">
				<xsl:apply-templates select="informationsystem_item"/>
			</div>

			<xsl:call-template name="pager"/>
		</div>
	</xsl:template>

	<!-- Карточка -->
	<xsl:template match="informationsystem_item">
		<!-- Данные для анонса -->
		<xsl:variable name="descRaw" select="normalize-space(description)"/>
		<xsl:variable name="textRaw" select="text"/> <!-- берём как есть -->
		<xsl:variable name="hasDesc" select="string-length(normalize-space($descRaw)) &gt; 0"/>
		<xsl:variable name="hasText" select="string-length(normalize-space($textRaw)) &gt; 0"/>

		<article class="feature-card">
			<a class="feature-card__link" href="{url}" title="{name}">
				<xsl:choose>
					<xsl:when test="image_large != ''">
						<img class="feature-card__image" src="{dir}{image_large}" alt="{name}"/>
					</xsl:when>
					<xsl:when test="image_small != ''">
						<img class="feature-card__image" src="{dir}{image_small}" alt="{name}"/>
					</xsl:when>
					<xsl:otherwise>
						<img class="feature-card__image" src="/images/t8903001/img/noimage.jpg" alt="{name}"/>
					</xsl:otherwise>
				</xsl:choose>

				<div class="feature-card__overlay">
					<div class="feature-card__overlay-inner">
						<h3 class="feature-card__title" hostcms:id="{@id}" hostcms:field="name" hostcms:entity="informationsystem_item">
							<xsl:value-of select="name"/>
						</h3>

						<!-- Анонс: сначала Описание, иначе начало Текста БЕЗ тегов -->
						<xsl:choose>
							<xsl:when test="$hasDesc">
								<p class="feature-card__desc">
									<xsl:value-of select="$descRaw"/>
								</p>
							</xsl:when>
							<xsl:when test="$hasText">
								<!-- strip_tags через PHP -->
								<xsl:variable name="textPlain" select="php:functionString('strip_tags', $textRaw)"/>
								<p class="feature-card__desc">
									<xsl:call-template name="excerpt">
										<xsl:with-param name="src" select="$textPlain"/>
										<xsl:with-param name="len" select="180"/>
									</xsl:call-template>
								</p>
							</xsl:when>
							<xsl:otherwise/>
						</xsl:choose>

						<span class="feature-card__btn">Читать полностью</span>
					</div>
				</div>
			</a>
		</article>
	</xsl:template>

	<!-- Пагинация (как было) -->
	<xsl:template name="pager">
		<xsl:if test="ОтображатьСсылкиНаСледующиеСтраницы=1 and total &gt; 0 and limit &gt; 0">
			<xsl:variable name="count_pages" select="ceiling(total div limit)"/>
			<xsl:variable name="group" select="/informationsystem/group"/>
			<xsl:variable name="group_link">
				<xsl:choose>
					<xsl:when test="$group != 0">
						<xsl:value-of select="/informationsystem//informationsystem_group[@id=$group]/url"/>
					</xsl:when>
					<xsl:otherwise><xsl:value-of select="/informationsystem/url"/></xsl:otherwise>
				</xsl:choose>
			</xsl:variable>

			<ul class="helpful-pager">
				<xsl:if test="page &gt; 0"><li><a href="{$group_link}{concat('page-', page, '/')}">←</a></li></xsl:if>

				<xsl:variable name="first">
					<xsl:choose>
						<xsl:when test="page - 2 &gt;= 0"><xsl:value-of select="page - 2"/></xsl:when>
						<xsl:otherwise>0</xsl:otherwise>
					</xsl:choose>
				</xsl:variable>
				<xsl:variable name="last">
					<xsl:choose>
						<xsl:when test="page + 2 &lt; ($count_pages - 1)"><xsl:value-of select="page + 2"/></xsl:when>
						<xsl:otherwise><xsl:value-of select="$count_pages - 1"/></xsl:otherwise>
					</xsl:choose>
				</xsl:variable>

				<xsl:call-template name="pagerRange">
					<xsl:with-param name="i" select="number($first)"/>
					<xsl:with-param name="last" select="number($last)"/>
					<xsl:with-param name="group_link" select="$group_link"/>
				</xsl:call-template>

				<xsl:if test="page + 1 &lt; $count_pages">
					<li><a href="{$group_link}{concat('page-', page + 2, '/')}">→</a></li>
				</xsl:if>
			</ul>
		</xsl:if>
	</xsl:template>

	<xsl:template name="pagerRange">
		<xsl:param name="i"/>
		<xsl:param name="last"/>
		<xsl:param name="group_link"/>

		<xsl:if test="$i &lt;= $last">
			<li>
				<xsl:choose>
					<xsl:when test="$i = 0 and page = 0"><span class="is-active">1</span></xsl:when>
					<xsl:when test="$i = page"><span class="is-active"><xsl:value-of select="$i + 1"/></span></xsl:when>
					<xsl:otherwise>
						<xsl:variable name="numLink">
							<xsl:choose>
								<xsl:when test="$i = 0"></xsl:when>
								<xsl:otherwise>page-<xsl:value-of select="$i + 1"/>/</xsl:otherwise>
							</xsl:choose>
						</xsl:variable>
						<a href="{$group_link}{$numLink}"><xsl:value-of select="$i + 1"/></a>
					</xsl:otherwise>
				</xsl:choose>
			</li>

			<xsl:call-template name="pagerRange">
				<xsl:with-param name="i" select="$i + 1"/>
				<xsl:with-param name="last" select="$last"/>
				<xsl:with-param name="group_link" select="$group_link"/>
			</xsl:call-template>
		</xsl:if>
	</xsl:template>

</xsl:stylesheet>