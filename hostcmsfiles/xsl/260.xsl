<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>
	
	<!-- Шаблон для платежных систем -->


	<xsl:template match="/shop">
		<div class="checkout__options options-checkout">
			<script>
				$.loadingScreen('hide');
			</script>
			
			<br/><br/>
			<h2>Выбор способа оплаты</h2>

			<xsl:choose>
				<xsl:when test="count(shop_payment_system) = 0">
				<p><b>В данный момент нет доступных платежных систем!</b></p>
					<p>Оформление заказа невозможно, свяжитесь с администрацией Интернет-магазина.</p>
				</xsl:when>
				<xsl:otherwise>
					
					<ul class="options-checkout__list">
						<xsl:apply-templates select="shop_payment_system"/>
					</ul>
					
					<input name="step" value="4" type="hidden" />
					
				</xsl:otherwise>
			</xsl:choose>
		</div>

		<!--Google Recaptcha v2-->
		<div class="g-recaptcha" id="g-recaptcha--callback" data-sitekey="{/shop/site_key}" style="margin-bottom: 25px;"></div>

		<script>
			//Инициализация Recaptcha
			grecaptcha.render('g-recaptcha--callback', {'sitekey' : '<xsl:value-of select="/shop/site_key"/>'});
		</script>
		
		<button class="checkout__button button" type="submit"  value="Отправить заказ">Отправить заказ</button>
	</xsl:template>


	<!--ШАБЛОН ПЛАТЁЖНОЙ СИСТЕМЫ-->
	<xsl:template match="shop_payment_system">
		<li class="options-checkout__item">
			<input class="options-checkout__field visually-hidden" id="options-checkout-{@id}" type="radio" name="shop_payment_system_id" value="{@id}">
				<xsl:if test="position() = 1">
					<xsl:attribute name="checked">checked</xsl:attribute>
				</xsl:if>
			</input>

			<label class="options-checkout__label" for="options-checkout-{@id}">
				<span class="options-checkout__icon">
					<img src="{./dir}{./image}" alt=""/>
				</span>
				<span class="options-checkout__text">
					<xsl:value-of select="name"/>
				</span>
			</label>
		</li>
	</xsl:template>
</xsl:stylesheet>