<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet SYSTEM "lang://1334">
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>

	<!-- avmМагазинИзбранноеКраткое -->


	<xsl:template match="/shop">
		<xsl:variable name="totalQuantity" select="count(//shop_favorite)" />

		<li class="header-actions__item header-actions__item--favorites avm-little-favorite" id="little-favorite">
			<a class="header-actions__link" href="{/shop/url}favorite/">
				<div class="header-actions__icon-box">
					<div class="avm-favorite-btn--container avm-favorite-header">
						<div class="avm-wrapper">
							<img class="avm-image avm-image-default" src="/__site/royaldoors.shop/images/favorite_icon_header_default.png" alt="избранное"/>
							<img class="avm-image avm-image-hover" src="/__site/royaldoors.shop/images/favorite_icon_header_hover.png" alt="избранное"/>
						</div>
					</div>

					<span class="header-actions__counter"><xsl:value-of select="$totalQuantity"/></span>
				</div>

				<p class="visually-hidden">Избранное</p>
			</a>
		</li>
	</xsl:template>
</xsl:stylesheet>