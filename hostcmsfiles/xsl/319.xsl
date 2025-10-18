<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>
	
	
	
	<xsl:decimal-format name="my" decimal-separator="," grouping-separator=" "/>
	
	<xsl:template match="/shop">
		
		<xsl:apply-templates select="shop_item"/>
		
	</xsl:template>
	
	
	
	<xsl:template match="shop_item">
		
		<div class="formblock">
			<h1>Быстрый заказ</h1>
			
		<p><strong><xsl:value-of select="name"/></strong></p>
			
			<p class="fastorder_form_result"></p>
			<form name="fastorder_form" id="fastorder_form" action="#" method="post" enctype="multipart/form-data" onsubmit="return false;">
				<input type="hidden" id="fo_item" name="fo_item" value="{@id}"/>
				<input type="hidden" id="fo_count" name="fo_count" value="{/shop/fo_count}"/>
				
				<table class="form_table">
					<tbody>
						<tr>
							<td>
								<div class="form_label">
									<label>Ваше имя</label>
								</div>
								<input type="text" id="fo_name" name="fo_name"/>
							</td>
						</tr>
						<tr>
							<td>
								<div class="form_label">
									<label>Телефон</label>
								</div>
								<input type="text" id="fo_phone" name="fo_phone"/>
							</td>
						</tr>
						
						<tr>
							<td class="personaltext">Нажимая кнопку "Отправить", я даю свое <a href="/personal/" target="_blank">согласие на обработку персональных данных</a>.
							</td>
						</tr>
						
						<tr>
							<td>
								<br/>
								<button type="submit" class="buttonmedium" id="fastorder_form_button">Отправить</button>
							</td>
						</tr>
					</tbody>
				</table>
				
			</form>
			
		</div>
		
	</xsl:template>
	
	
</xsl:stylesheet>