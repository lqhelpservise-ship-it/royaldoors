<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml" />
	
	<!-- ОтобразитьФормуОбратныйЗвонокСайт2 -->
	
	<xsl:template match="/">
		<xsl:apply-templates select="/form" />
	</xsl:template>


	<xsl:template match="/form">
		<xsl:choose>
			<xsl:when test="success/node() and success = 1">
				<div id="message" class="avm-form-send-ok--token">Спасибо! Ваш запрос успешно отправлен.</div>
				
				<script>
					$.loadingScreen('hide');
				</script>
			</xsl:when>
			<xsl:otherwise>
				<xsl:choose>
					<!-- Выводим ошибку (error), если она была передана через внешний параметр -->
					<xsl:when test="error != ''">
						<div id="error">
							<xsl:value-of disable-output-escaping="yes" select="error" />
						</div>
						<script>
							$.loadingScreen('hide');
						</script>
					</xsl:when>
					<xsl:when test="errorId/node()">
						<div id="error">
							<xsl:choose>
								<xsl:when test="errorId = 0">
									<i class="fa fa-exclamation-circle"></i> Пожалуйста подтвердите что Вы не робот!
								</xsl:when>
								<xsl:when test="errorId = 1">
									<i class="fa fa-exclamation-circle"></i> Заполните все обязательные поля!
								</xsl:when>
								<xsl:when test="errorId = 2">
									<i class="fa fa-exclamation-circle"></i> Прошло слишком мало времени<br/>с момента последней отправки Вами формы!
								</xsl:when>
							</xsl:choose>
						</div>
						<script>
							$.loadingScreen('hide');
						</script>
					</xsl:when>
					<xsl:otherwise>
						
					</xsl:otherwise>
				</xsl:choose>
				
				
				<xsl:if test="not(/form/errorId/node()) and not(success/node())">
					<div class="formblock avm-form-wrapper">
						<h1><xsl:value-of select="name" /></h1>

						<p class="callbackform_result"></p>
						
						<form name="callbackform" id="callbackform" action="#" method="post" enctype="multipart/form-data" onsubmit="return false;">
							<!--Действие при отправке формы-->
							<input type="hidden" name="action" value="send"/>

							<!--Скрытое поле-ловушка для спам-ботов-->
							<input type="text" name="scode" value="" class="avm-hidden"/>

							<table class="form_table">
								<tbody>
									<xsl:apply-templates select="form_field_dir" />

									<xsl:apply-templates select="form_field" />

									<tr>
										<td class="personaltext">Нажимая кнопку "Отправить", я даю свое <a href="/personal/" target="_blank">согласие на обработку персональных данных</a>.
										</td>
									</tr>

									<tr>
										<td>
											<!--Google Recaptcha v2-->
											<div class="g-recaptcha" id="g-recaptcha--callback" data-sitekey="{/form/site_key}"></div>

											<script>
												//Инициализация Recaptcha
												grecaptcha.render('g-recaptcha--callback', {'sitekey' : '<xsl:value-of
													select="/form/site_key"/>'});
											</script>
										</td>
									</tr>
									
									<tr>
										<td>
											<br/>
											<input type="hidden" name="Submit" value="{button_value}"  id="callbackform_button_value"/>
											
											<a href="javascript: void(0);" class="buttonmedium" id="callbackform_button">Отправить</a>
										</td>
									</tr>
								</tbody>
							</table>
						</form>
					</div>
				</xsl:if>
			</xsl:otherwise>
		</xsl:choose>
	</xsl:template>
	

	<!--ШАБЛОН ПОЛЯ ФОРМЫ-->
	<xsl:template match="form_field">
		<xsl:if test="type != 7 and type != 8">
			<tr>
				<td>
					<div class="form_label">
						<label><xsl:value-of select="caption" />
							
							<xsl:if test="obligatory = 1">
								<span id="star">*</span>
							</xsl:if>
							
						</label>
					</div>

					<xsl:if test="(type = 0 or type = 1 or type = 2) and caption != 'E-mail'">
						<input type="text" id="{name}" name="{name}" value="{value}" class="form-control" >
							<xsl:choose>
								<!-- Поле для ввода пароля -->
								<xsl:when test="type = 1">
									<xsl:attribute name="type">password</xsl:attribute>
								</xsl:when>
								<!-- Поле загрузки файла -->
								<xsl:when test="type = 2">
									<xsl:attribute name="type">file</xsl:attribute>
								</xsl:when>
								<!-- Текстовое поле -->
								<xsl:otherwise>
									<xsl:attribute name="type">text</xsl:attribute>
								</xsl:otherwise>
							</xsl:choose>
							<xsl:if test="obligatory = 1">
								<xsl:attribute name="class">required</xsl:attribute>
								<xsl:attribute name="minlength">1</xsl:attribute>
								<xsl:attribute name="title">Заполните поле <xsl:value-of select="caption" /></xsl:attribute>
							</xsl:if>
						</input>
					</xsl:if>
					
					<xsl:if test="(type = 0 or type = 1 or type = 2) and caption = 'E-mail'">
						<input type="text" id="{name}" name="{name}" value="{value}" size="{size}" class="form-control" onblur="var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{{2,4}})+$/;if(regex.test(this.value)) {{ try {{rrApi.setEmail(this.value);}}catch(e){{}}}}">
							<xsl:choose>
								<!-- Поле для ввода пароля -->
								<xsl:when test="type = 1">
									<xsl:attribute name="type">password</xsl:attribute>
								</xsl:when>
								<!-- Поле загрузки файла -->
								<xsl:when test="type = 2">
									<xsl:attribute name="type">file</xsl:attribute>
								</xsl:when>
								<!-- Текстовое поле -->
								<xsl:otherwise>
									<xsl:attribute name="type">text</xsl:attribute>
								</xsl:otherwise>
							</xsl:choose>
							<xsl:if test="obligatory = 1">
								<xsl:attribute name="class">required</xsl:attribute>
								<xsl:attribute name="minlength">1</xsl:attribute>
								<xsl:attribute name="title">Заполните поле <xsl:value-of select="caption" /></xsl:attribute>
							</xsl:if>
						</input>
					</xsl:if>
				</td>
			</tr>
		</xsl:if>
		
		<!-- скрытое поле -->
		<xsl:if test="type = 7">
			<input type="hidden" name="{name}" value="{value}" id="{name}" />
		</xsl:if>
		
		<!-- Надпись -->
		<xsl:if test="type = 8">
			<div class="row">
				<div class="caption"></div>
				<div class="field">
					<strong><xsl:value-of select="caption" /></strong>
				</div>
			</div>
		</xsl:if>
	</xsl:template>


	<!-- Формируем радиогруппу или выпадающий список -->
	<xsl:template match="list/list_item">
		<xsl:choose>
			<xsl:when test="../../type = 3">
				<input id="{../../name}_{@id}" type="radio" name="{../../name}" value="{value}">
					<xsl:if test="value = ../../value">
						<xsl:attribute name="checked">checked</xsl:attribute>
					</xsl:if>
					<xsl:if test="../../obligatory = 1">
						<xsl:attribute name="class">required</xsl:attribute>
						<xsl:attribute name="minlength">1</xsl:attribute>
						<xsl:attribute name="title">Заполните поле <xsl:value-of select="caption" /></xsl:attribute>
					</xsl:if>
			</input><xsl:text> </xsl:text>
				<label for="{../../name}_{@id}"><xsl:value-of disable-output-escaping="yes" select="value" /></label>
				<br/>
			</xsl:when>
			<xsl:when test="../../type = 6">
				<option value="{value}">
					<xsl:if test="value = ../../value">
						<xsl:attribute name="selected">selected</xsl:attribute>
					</xsl:if>
					<xsl:value-of disable-output-escaping="yes" select="value" />
				</option>
			</xsl:when>
			<xsl:when test="../../type = 9">
				<xsl:variable name="currentValue" select="@id" />
				<input id="{../../name}_{@id}" type="checkbox" name="{../../name}_{@id}" value="{value}">
					<xsl:if test="../../values[value=$currentValue]/node()">
						<xsl:attribute name="checked">checked</xsl:attribute>
					</xsl:if>
					<xsl:if test="../../obligatory = 1">
						<xsl:attribute name="class">required</xsl:attribute>
						<xsl:attribute name="minlength">1</xsl:attribute>
						<xsl:attribute name="title">Заполните поле <xsl:value-of select="caption" /></xsl:attribute>
					</xsl:if>
			</input><xsl:text> </xsl:text>
				<label for="{../../name}_{@id}"><xsl:value-of disable-output-escaping="yes" select="value" /></label>
				<br/>
			</xsl:when>
		</xsl:choose>
	</xsl:template>
</xsl:stylesheet>