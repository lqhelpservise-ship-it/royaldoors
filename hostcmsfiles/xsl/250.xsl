<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet SYSTEM "lang://250">
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>
	
	<xsl:template match="/siteuser">
		
		<xsl:choose>
			<xsl:when test="not(AjaxАuthorization/node()) and @id > 0">
				<h1>Личный кабинет <xsl:value-of select="login" /></h1>
				<ul class="users">
					<xsl:apply-templates select="item"/>
				</ul>
			</xsl:when>
			<xsl:when test="AjaxАuthorization/node() and @id > 0">
				
				<!-- Если пользователь только авторизовался, то делаем редирект -->
				
				<script>
					setTimeout(function(){ location = '/users/' }, 0);
				</script>
				
			</xsl:when>
			
			<xsl:when test="not(AjaxАuthorization/node()) and @id = ''">
				
				<!-- Если пользователь не авторизован делаем редирект на главную -->
				<h1>Личный кабинет</h1>
				<p>Вы успешно вышли из личного кабинета. Через несколько секунд вы будете переадресованы на главную страницу.</p>
				<script>
					setTimeout(function(){ location = '/' }, 3000);
				</script>
				
			</xsl:when>
			
			<xsl:otherwise>
				
				
				<xsl:if test="error/node()">
					<div id="error">
						<xsl:value-of select="error"/>
					</div>
					<script>
						$.loadingScreen('hide');
					</script>
				</xsl:if>
				
				<xsl:if test="not(error/node())">
					<div class="formblock">
						
						<h1>Личный кабинет</h1>
						
						<p class="userautform_result"></p>
						
						<form name="userautform" id="userautform" action="#" method="post" enctype="multipart/form-data" onsubmit="return false;">
							
							<table class="form_table">
								<tr>
									<td>
									<div class="form_label"><label>Логин</label></div>
										<input name="login" id="login" type="text" size="30"/>
									</td>
								</tr>
								<tr>
									<td>
									<div class="form_label"><label>Пароль</label></div>
										<input name="password" id="password" type="password" size="30" />
									</td>
								</tr>
								<tr>
									<td class="form_remember">
										<input name="remember" id="remember" type="checkbox" /> <label for="remember">Запомнить меня на сайте</label>
									</td>
								</tr>
								<tr>
									<td>
										<input type="hidden" name="apply" value="Войти" id="userautform_button_value" />
										<a href="javascript: void(0);" class="buttonmedium" id="userautform_button">Войти</a>
									</td>
								</tr>
							</table>
							
						</form>
						
				<p><a href="/users/registration/">Регистрация</a> / <a href="/users/restore_password/">Забыли пароль?</a></p>
					</div>
					
				</xsl:if>
				
				
			</xsl:otherwise>
		</xsl:choose>
	</xsl:template>
	
	<xsl:template match="item">
		<li style="background: url('{image}') no-repeat left top">
			<a href="{path}">
				<xsl:value-of select="name"/>
			</a>
		</li>
	</xsl:template>
</xsl:stylesheet>