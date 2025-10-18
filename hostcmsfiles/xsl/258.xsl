<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml" />
	
	<!--МагазинАдресДоставкиСайт2-->
	
	<xsl:template match="/shop">
		<h1>Оформление заказа</h1>

		<!--События Метрики-->
		<script>
			//if(typeof(ym) != undefined){ym(89606932,'reachGoal','ORDER_PROCESS_BEGIN'); console.log('ORDER_PROCESS_BEGIN');}
		</script>

		<!--Скрытое поле-ловушка для спам-ботов-->
		<input type="text" name="scode" value="" class="avm-hidden"/>

		<ul class="checkout__fields-list">
			<li class="checkout__fields-item">
				<label class="visually-hidden" for="checkout-name">Ваше имя</label>
				<input class="checkout__field" id="checkout-name" type="text"  name="name" value="{/shop/siteuser/name}"  required="" placeholder="Ваше имя"/>
			</li>

			<li class="checkout__fields-item">
				<label class="visually-hidden" for="checkout-tel">Телефон</label>
				<input class="checkout__field" id="checkout-tel" type="tel" name="phone" value="{/shop/siteuser/phone}" required="" placeholder="Телефон"/>
			</li>

			<li class="checkout__fields-item">
				<label class="visually-hidden" for="checkout-address">Электронная почта</label>
				<input class="checkout__field" id="checkout-address" type="text" name="email" value="{/shop/siteuser/email}"  required="" placeholder="Электронная почта"/>
			</li>
			
			<li class="checkout__fields-item">
				<label class="visually-hidden" for="checkout-address">Комментарий</label>
				<input class="checkout__field" id="checkout-address" type="text" name="description" placeholder="Комментарий"/>
			</li>

			<li class="checkout__fields-item">
				<label class="visually-hidden" for="checkout-address">Адрес доставки</label>
				<input class="checkout__field" id="checkout-address" type="text" name="address" value="{/shop/siteuser/address}" placeholder="Адрес доставки"/>
			</li>
			
			<!-- Дополнительные свойства заказа -->
			<xsl:if test="count(shop_order_properties//property[display != 0 and (type != 2 )])">
				<xsl:apply-templates select="shop_order_properties//property[display != 0 and (type != 2 )]" mode="propertyList"/>
			</xsl:if>
		</ul>

		<input name="step" value="4" type="hidden" />
	</xsl:template>


	<!-- Шаблон для фильтра дополнительных свойств заказа -->
	<xsl:template match="property" mode="propertyList">
		<xsl:variable name="nodename">property_<xsl:value-of select="@id"/></xsl:variable>

		<li class="checkout__fields-item">
			<label class="visually-hidden" for="checkout-address"><xsl:value-of select="name"/></label>
			
			<xsl:choose>
				<!-- Отображаем поле ввода -->
				<xsl:when test="display = 1">
					<input type="text" size="30" name="property_{@id}" class="checkout__field" placeholder="{name}">
						<xsl:choose>
							<xsl:when test="/shop/*[name()=$nodename] != ''">
								<xsl:attribute name="value"><xsl:value-of select="/shop/*[name()=$nodename]"/></xsl:attribute>
							</xsl:when>
						<xsl:otherwise><xsl:attribute name="value"><xsl:value-of select="default_value"/></xsl:attribute></xsl:otherwise>
						</xsl:choose>
					</input>
				</xsl:when>
				<!-- Отображаем список -->
				<xsl:when test="display = 2">
					<select name="property_{@id}">
						<option value="0">...</option>
						<xsl:apply-templates select="list/list_item"/>
					</select>
				</xsl:when>
				<!-- Отображаем переключатели -->
				<xsl:when test="display = 3">
					<div class="propertyInput">
						<input type="radio" name="property_{@id}" value="0" id="id_prop_radio_{@id}_0"></input>
						<label for="id_prop_radio_{@id}_0">Любой вариант</label>
						<xsl:apply-templates select="list/list_item"/>
					</div>
				</xsl:when>
				<!-- Отображаем флажки -->
				<xsl:when test="display = 4">
					<div class="propertyInput">
						<xsl:apply-templates select="list/list_item"/>
					</div>
				</xsl:when>
				<!-- Отображаем флажок -->
				<xsl:when test="display = 5">
					<input type="checkbox" name="property_{@id}" id="property_{@id}" style="padding-top:4px">
						<xsl:if test="/shop/*[name()=$nodename] != ''">
							<xsl:attribute name="checked"><xsl:value-of select="/shop/*[name()=$nodename]"/></xsl:attribute>
						</xsl:if>
					</input>
					<label for="property_{@id}">
						<xsl:value-of select="name"/><xsl:text> </xsl:text>
					</label>
				</xsl:when>
				<!-- Отображаем список с множественным выбором-->
				<xsl:when test="display = 7">
					<select name="property_{@id}[]" multiple="multiple">
						<xsl:apply-templates select="list/list_item"/>
					</select>
				</xsl:when>
				<!-- Отображаем большое текстовое поле -->
				<xsl:when test="display = 8">
					<textarea type="text" size="30" rows="5" name="property_{@id}" class="checkout__field">
						<xsl:choose>
							<xsl:when test="/shop/*[name()=$nodename] != ''">
								<xsl:value-of select="/shop/*[name()=$nodename]"/>
							</xsl:when>
							<xsl:otherwise><xsl:value-of select="default_value"/></xsl:otherwise>
						</xsl:choose>
					</textarea>
				</xsl:when>
			</xsl:choose>
			
			
		</li>
		
		
		
	</xsl:template>


	<xsl:template match="list/list_item">
		<xsl:if test="../../display = 2">
			<!-- Отображаем список -->
			<xsl:variable name="nodename">property_<xsl:value-of select="../../@id"/></xsl:variable>
			<option value="{@id}">
			<xsl:if test="/shop/*[name()=$nodename] = @id"><xsl:attribute name="selected">selected</xsl:attribute></xsl:if>
				<xsl:value-of disable-output-escaping="yes" select="value"/>
			</option>
		</xsl:if>
		<xsl:if test="../../display = 3">
			<!-- Отображаем переключатели -->
			<xsl:variable name="nodename">property_<xsl:value-of select="../../@id"/></xsl:variable>
			<br/>
			<input type="radio" name="property_{../../@id}" value="{@id}" id="id_property_{../../@id}_{@id}">
				<xsl:if test="/shop/*[name()=$nodename] = @id">
					<xsl:attribute name="checked">checked</xsl:attribute>
				</xsl:if>
				<label for="id_property_{../../@id}_{@id}">
					<xsl:value-of disable-output-escaping="yes" select="value"/>
				</label>
			</input>
		</xsl:if>
		<xsl:if test="../../display = 4">
			<!-- Отображаем флажки -->
			<xsl:variable name="nodename">property_<xsl:value-of select="../../@id"/></xsl:variable>
			<br/>
			<input type="checkbox" value="{@id}" name="property_{../../@id}[]" id="property_{../../@id}_{@id}">
				<xsl:if test="/shop/*[name()=$nodename] = @id">
					<xsl:attribute name="checked">checked</xsl:attribute>
				</xsl:if>
				<label for="property_{../../@id}_{@id}">
					<xsl:value-of disable-output-escaping="yes" select="value"/>
				</label>
			</input>
		</xsl:if>
		<xsl:if test="../../display = 7">
			<!-- Отображаем список -->
			<xsl:variable name="nodename">property_<xsl:value-of select="../../@id"/></xsl:variable>
			<option value="{@id}">
				<xsl:if test="/shop/*[name()=$nodename] = @id">
					<xsl:attribute name="selected">
					</xsl:attribute>
				</xsl:if>
				<xsl:value-of disable-output-escaping="yes" select="value"/>
			</option>
		</xsl:if>
	</xsl:template>


	<xsl:template match="shop_country">
		<option value="{@id}">
			<xsl:if test="/shop/current_shop_country_id = @id or not(/shop/current_shop_country_id/node()) and /shop/shop_country_id = @id">
				<xsl:attribute name="selected">selected</xsl:attribute>
			</xsl:if>
			<xsl:value-of select="name" />
		</option>
	</xsl:template>


	<xsl:template match="shop_country_location">
		<option value="{@id}">
			<xsl:if test="/shop/current_shop_country_location_id = @id">
				<xsl:attribute name="selected">selected</xsl:attribute>
			</xsl:if>
			<xsl:value-of select="name" />
		</option>
	</xsl:template>


	<xsl:template match="shop_country_location_city">
		<option value="{@id}">
			<xsl:if test="/shop/current_shop_country_location_city_id = @id">
				<xsl:attribute name="selected">selected</xsl:attribute>
			</xsl:if>
			<xsl:value-of select="name" />
		</option>
	</xsl:template>
</xsl:stylesheet>