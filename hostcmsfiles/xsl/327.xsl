<?xml version="1.0" encoding="utf-8"?>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output method="html" encoding="utf-8" indent="yes"/>

	<!-- Безопасно: берём первый найденный элемент где угодно -->
	<xsl:template match="/">
		<xsl:choose>
			<xsl:when test="count(//informationsystem_item) &gt; 0">
				<xsl:apply-templates select="//informationsystem_item[1]"/>
			</xsl:when>
			<xsl:otherwise>
				<article class="helpful-article"><h1>Статья не найдена</h1></article>
			</xsl:otherwise>
		</xsl:choose>
	</xsl:template>

	<xsl:template match="informationsystem_item">
		<xsl:variable name="curId" select="@id"/>
		<xsl:variable name="heroSrc">
			<xsl:choose>
				<xsl:when test="normalize-space(image_large) != ''"><xsl:value-of select="concat(dir, image_large)"/></xsl:when>
				<xsl:when test="normalize-space(image_small) != ''"><xsl:value-of select="concat(dir, image_small)"/></xsl:when>
				<xsl:otherwise>/images/t8903001/img/noimage.jpg</xsl:otherwise>
			</xsl:choose>
		</xsl:variable>

		<article class="helpful-article">

			<header class="helpful-article__header">
				<h1 class="helpful-article__title" hostcms:id="{@id}" hostcms:field="name" hostcms:entity="informationsystem_item">
					<xsl:value-of select="name"/>
				</h1>
				<div class="helpful-article__meta">
					<time datetime="{date}"><xsl:value-of select="date"/></time>
				</div>
			</header>

			<xsl:if test="normalize-space($heroSrc) != ''">
				<figure class="helpful-article__hero">
					<img src="{$heroSrc}" alt="{name}" loading="lazy"/>
				</figure>
			</xsl:if>

			<!-- TL;DR (если есть описание) -->
			<xsl:if test="normalize-space(description) != ''">
				<section class="helpful-article__tldr">
					<h2>Коротко</h2>
					<div class="tldr" hostcms:id="{@id}" hostcms:field="description" hostcms:entity="informationsystem_item" hostcms:type="wysiwyg">
						<xsl:value-of select="description" disable-output-escaping="yes"/>
					</div>
				</section>
			</xsl:if>

			<!-- Контент: text или fallback на description -->
			<section class="helpful-article__content">
				<xsl:choose>
					<xsl:when test="normalize-space(text) != ''">
						<div hostcms:id="{@id}" hostcms:field="text" hostcms:entity="informationsystem_item" hostcms:type="wysiwyg">
							<xsl:value-of select="text" disable-output-escaping="yes"/>
						</div>
					</xsl:when>
					<xsl:when test="normalize-space(description) != ''">
						<div hostcms:id="{@id}" hostcms:field="description" hostcms:entity="informationsystem_item" hostcms:type="wysiwyg">
							<xsl:value-of select="description" disable-output-escaping="yes"/>
						</div>
					</xsl:when>
					<xsl:otherwise>
						<p>Контент скоро будет.</p>
					</xsl:otherwise>
				</xsl:choose>
			</section>

			<!-- Похожие материалы: показывать ТОЛЬКО если есть результаты по тегам -->
			<xsl:if test="count(/informationsystem/informationsystem_item[@id != $curId][tags/tag/@id = current()/tags/tag/@id]) &gt; 0">
				<section class="helpful-article__related">
					<h2>Похожие материалы</h2>
					<div class="helpful-related__grid">
						<xsl:apply-templates
							select="/informationsystem/informationsystem_item[@id != $curId][tags/tag/@id = current()/tags/tag/@id][position() &lt;= 4]"
						mode="related"/>
					</div>
				</section>
			</xsl:if>

		</article>
	</xsl:template>

	<!-- Карточки «Похожие материалы» -->
	<xsl:template match="informationsystem_item" mode="related">
		<article class="feature-card">
			<a class="feature-card__link" href="{url}" title="{name}">
				<xsl:choose>
					<xsl:when test="normalize-space(image_small) != ''">
						<img class="feature-card__image" src="{concat(dir, image_small)}" alt="{name}" loading="lazy"/>
					</xsl:when>
					<xsl:when test="normalize-space(image_large) != ''">
						<img class="feature-card__image" src="{concat(dir, image_large)}" alt="{name}" loading="lazy"/>
					</xsl:when>
					<xsl:otherwise>
						<img class="feature-card__image" src="/images/t8903001/img/noimage.jpg" alt="{name}" loading="lazy"/>
					</xsl:otherwise>
				</xsl:choose>

				<div class="feature-card__overlay">
					<div class="feature-card__overlay-inner">
						<h3 class="feature-card__title"><xsl:value-of select="name"/></h3>
						<span class="feature-card__btn">Читать полностью</span>
					</div>
				</div>
			</a>
		</article>
	</xsl:template>

</xsl:stylesheet>