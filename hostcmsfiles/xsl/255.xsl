<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform" xmlns:exsl="http://exslt.org/common" extension-element-prefixes="exsl">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>
	
	<xsl:decimal-format name="my" decimal-separator="," grouping-separator=" "/>
	
	<!-- Шаблон для корзины -->
	<xsl:template match="/shop">
		<xsl:choose>
			<xsl:when test="count(shop_cart) = 0">
				<h1>В корзине нет ни одного товара.</h1>
				<p><xsl:choose>
						<!-- Пользователь авторизован или модуль пользователей сайта отсутствует -->
						<xsl:when test="siteuser_id > 0 or siteuser_id = 0">Для оформления заказа добавьте товар в корзину.</xsl:when>
						<xsl:otherwise>Вы не авторизированы. Если Вы зарегистрированный пользователь, данные Вашей корзины станут видны после авторизации.</xsl:otherwise>
				</xsl:choose></p>
			</xsl:when>
			<xsl:otherwise>
				<h1>Моя корзина</h1>
				
				<div class="cart_delete_all"><a href="/shop/cart/?delete_all=1">Очистить корзину</a></div>
				
				<!-- Если есть товары -->
				<xsl:if test="count(shop_cart[postpone = 0]) &gt; 0">
					<!--События Метрики-->
					<!--Примечание: только если есть товары в корзине-->
					<script>
						if(typeof(ym) != undefined){ym(89606932,'reachGoal','ORDER_VIEW_CART'); console.log('ORDER_VIEW_CART');}
					</script>

					<!--Таблица с товарами-->
					<table class="shop_cart">
						<xsl:call-template name="tableHeader"/>
						<xsl:apply-templates select="shop_cart[postpone = 0]"/>
						<xsl:call-template name="tableFooter">
							<xsl:with-param name="nodes" select="shop_cart[postpone = 0]"/>
						</xsl:call-template>
						
						<!-- Скидки -->
						<xsl:if test="count(shop_purchase_discount)">
							<xsl:apply-templates select="shop_purchase_discount"/>
							<tr class="total">
								<td></td>
								<td>Всего:</td>
								<td></td>
								<td></td>
								<td>
									<xsl:value-of select="format-number(total_amount, '### ##0', 'my')"/><xsl:text> </xsl:text><xsl:value-of disable-output-escaping="yes" select="/shop/shop_currency/sign"/>
								</td>
								<td></td>
							</tr>
						</xsl:if>
					</table>
				</xsl:if>
				
				<!-- Купон -->
				<div class="shop_coupon">
					Купон: <input name="coupon_text" type="text" value="{coupon_text}" class="checkout__field"/>
				</div>

				<xsl:choose>
					<xsl:when test="total_amount &gt;= minAllPrice ">
						<input name="step" value="1" type="hidden" />
						<button value="Оформить заказ" type="submit"  class="checkout__button button"
						onclick="ym(89606932,'reachGoal','ORDER_PROCESS_BEGIN'); console.log('ORDER_PROCESS_BEGIN');">
							Оформить заказ
						</button>
						
				<!-- Кнопка кредита/рассрочки Т-Банк -->
				<xsl:if test="total_amount &gt; 3000">
					<div style="margin-bottom: 12px;">
						<tinkoff-create-button
							size="M"
							subtext="от {format-number(ceiling(total_amount div 12), '### ##0', 'my')} ₽ в месяц"
							shopId="c7f677cb-e14d-4e04-ac56-9fe4972b81c4"
							showcaseId="48c0c4bd-dac7-452c-b2b9-3c9ea7f40ec2"
							ui-data="productType=installment&amp;useReturnLinks=true&amp;view=newTab&amp;backgroundColor=#FFFFFF&amp;borderColor=#333333"
							payment-data="items.0.name=Корзина&amp;items.0.price={total_amount * 100}&amp;items.0.quantity=1&amp;sum={total_amount * 100}"
							id="tbank-cart-button"
						>
							Оформить рассрочку
						</tinkoff-create-button>
					</div>
				</xsl:if>
				
			<!-- Кнопка рассрочки Dolyami -->
			<xsl:if test="total_amount &gt; 3000">
				<div style="margin-top: 12px; margin-bottom: 12px;">
					<div data-dolyame-pay-button="{total_amount}"></div>
					</div>
				</xsl:if>
					</xsl:when>
					<xsl:otherwise>
					<div id="error">Минимальная сумма заказа <xsl:value-of select="format-number(minAllPrice , '### ##0', 'my')"/><xsl:text> </xsl:text><xsl:value-of disable-output-escaping="yes" select="/shop/shop_currency/sign"/> Оформление заказа не возможно!</div>
					</xsl:otherwise>
				</xsl:choose>

				<br/><br/>

				<xsl:if test="count(/shop//shop_item/associated/shop_item[not(.=preceding::*)]) &gt; 0">
					<br/><br/>
					<div class="additional-goods additional-goods--watched">
						<div class="additional-goods__head head-section">
							<h2>Полезные товары к вашему выбору</h2>
						</div>
						
						<ul class="product-catalog avm-compact avm-compact-catalog">
							<xsl:for-each select="/shop//shop_item/associated/shop_item[not(.=preceding::*)]">
								<li class="product-catalog__item product-item avm-single-item">
									<div class="product-item__top">
										<!--<xsl:if test="property_value[tag_name='novinka']/value = 1">
											<p class="product-item__tag product-item__tag&#45;&#45;new">Новинка</p>
										</xsl:if>
										
										<xsl:if test="discount != 0">
											<p class="product-item__tag product-item__tag&#45;&#45;stock">Акция</p>
										</xsl:if>-->

										<p class="product-item__tag product-item__tag--article"><xsl:value-of select="marking"/></p>
										
									</div>
									
									<div class="product-item__body">
										<div class="product-item__img-box">
											
											<a href="{url}"><xsl:choose>
													<xsl:when test="image_small != ''">
														<img src="{dir}{image_small}" alt="{name}" title="{name}" class="product-item__img"/>
													</xsl:when>
													<xsl:otherwise>
														<img src="/images/t8903001/img/noimage.jpg" alt="{name}" title="{name}" class="product-item__img"/>
													</xsl:otherwise>
											</xsl:choose></a>
										</div>

										<div class="product-item__text">
											<a href="{url}"><xsl:value-of select="name"/></a>
											<xsl:value-of disable-output-escaping="yes" select="description" />
										</div>
									</div>
								</li>
							</xsl:for-each>
						</ul>
					</div>
				</xsl:if>
			</xsl:otherwise>
		</xsl:choose>
	</xsl:template>


	<!-- Заголовок таблицы -->
	<xsl:template name="tableHeader">
		<tr>
			<th class="cart_img_td"></th>
			<th>Товар</th>
			<th>Кол-во</th>
			<th>Цена</th>
			<th>Сумма</th>
			<th></th>
		</tr>
	</xsl:template>
	
	<!-- Итоговая строка таблицы -->
	<xsl:template name="tableFooter">
		<xsl:param name="nodes"/>
		
		<tr class="total">
			<td class="cart_img_td"></td>
			<td>Итого:</td>
		<td align="center"><strong><xsl:value-of select="sum($nodes/quantity)"/></strong></td>
		<td><xsl:text> </xsl:text></td>
			<td style="white-space: nowrap;">
				<xsl:variable name="subTotals">
					<xsl:for-each select="$nodes">
						<sum><xsl:value-of select="shop_item/price * quantity"/></sum>
					</xsl:for-each>
				</xsl:variable>
				
			<strong><xsl:value-of select="format-number(sum(exsl:node-set($subTotals)/sum), '### ##0', 'my')"/><xsl:text> </xsl:text><xsl:value-of disable-output-escaping="yes" select="/shop/shop_currency/sign"/></strong>
			</td>
			
		<td><xsl:text> </xsl:text></td>
			
		</tr>
	</xsl:template>
	
	<!-- Шаблон для товара в корзине -->
	<xsl:template match="shop_cart">
		<tr>
			<td class="cart_img cart_img_td">
				<xsl:if test="shop_item/image_small != ''">
					<img src="{shop_item/dir}{shop_item/image_small}"/>
				</xsl:if>
				
				<xsl:if test="shop_item/image_small = '' and shop_item/shop_item/image_small != ''">
					<img src="{shop_item/shop_item/dir}{shop_item/shop_item/image_small}"/>
				</xsl:if>
			</td>
			<td>
				
				
				<xsl:variable name="itemlink">
					<xsl:choose>
						<xsl:when test="shop_item/modification_id = 0">
							<xsl:value-of select="shop_item/url"/>
						</xsl:when>
						<xsl:otherwise>
							<xsl:value-of select="shop_item/shop_item/url"/>
						</xsl:otherwise>
					</xsl:choose>
				</xsl:variable>
				<a href="{$itemlink}">
					<xsl:value-of disable-output-escaping="yes" select="shop_item/name"/>
				</a>
			</td>
			<td class="quant_bar">
				
				<a href="#" class="decrease_quantity">-</a>
				
				<input type="text" size="3" name="quantity_{shop_item/@id}" id="quantity_{shop_item/@id}" value="{format-number(quantity, '#####0', 'my')}" class="quantity_input"/>
				
				<a href="#" class="increase_quantity">+</a>
				
			</td>
			<td  style="white-space: nowrap;">
				<!-- Цена -->
				<xsl:value-of select="format-number(shop_item/price, '### ##0', 'my')"/><xsl:text> </xsl:text><xsl:value-of select="shop_item/currency" disable-output-escaping="yes"/>
			</td>
			<td style="white-space: nowrap;">
				<!-- Сумма -->
				<xsl:value-of disable-output-escaping="yes" select="format-number(shop_item/price * quantity, '### ##0', 'my')"/><xsl:text> </xsl:text><xsl:value-of disable-output-escaping="yes" select="shop_item/currency"/>
			</td>
			
			
			
			<td align="center" style="min-width: 40px;" >
				
				<a href="#" title="Удалить товар из корзины" alt="Удалить товар из корзины" class="remove">
					<img src="/images/t8903001/img/cart_delete.png"/>
				</a>
				
			</td>
		</tr>
	</xsl:template>
	
	<!-- Шаблон для скидки от суммы заказа -->
	<xsl:template match="shop_purchase_discount">
		<tr><td></td>
			<td>
				<xsl:value-of select="name"/>
			</td>
			<td></td>
			<td></td>
			<td>
				<!-- Сумма -->
				<xsl:value-of select="format-number(discount_amount * -1, '### ##0', 'my')"/><xsl:text> </xsl:text><xsl:value-of select="/shop/shop_currency/sign" disable-output-escaping="yes"/>
			</td>
			
			<td></td>
			
		</tr>
	</xsl:template>
	
	<!-- option для склада -->
	<xsl:template match="shop_warehouse_item">
		<xsl:if test="count != 0">
			<xsl:variable name="shop_warehouse_id" select="shop_warehouse_id" />
			<option value="{$shop_warehouse_id}">
				<xsl:if test="../../shop_warehouse_id = $shop_warehouse_id">
					<xsl:attribute name="selected">selected</xsl:attribute>
				</xsl:if>
				<xsl:value-of select="/shop/shop_warehouse[@id=$shop_warehouse_id]/name"/> (<xsl:value-of select="count - reserved"/>)
			</option>
		</xsl:if>
	</xsl:template>
	
</xsl:stylesheet>