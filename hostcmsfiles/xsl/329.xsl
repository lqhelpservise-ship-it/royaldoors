<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE xsl:stylesheet>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:hostcms="http://www.hostcms.ru/"
	exclude-result-prefixes="hostcms">
	<xsl:output xmlns="http://www.w3.org/TR/xhtml1/strict" doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN" encoding="utf-8" indent="yes" method="html" omit-xml-declaration="no" version="1.0" media-type="text/xml"/>

	<!-- XSL-шаблон страницы рассрочки для HostCMS -->
	<!-- Вставьте этот код в: Сайт → XSL-шаблоны → Добавить -->

	<xsl:template match="/">
		<xsl:comment>Страница рассрочки Долями</xsl:comment>

		<!-- Font Awesome -->
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>

		<!-- Встроенные стили страницы рассрочки -->
		<style>
			/* Header */
			.header {
			background: linear-gradient(135deg, #2c3e50, #3498db);
			color: white;
			padding: 60px 0;
			text-align: center;
			position: relative;
			overflow: hidden;
			}

			.header::before {
			content: '';
			position: absolute;
			top: 0;
			left: 0;
			right: 0;
			bottom: 0;
			background: url('data:image/svg+xml,&lt;svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"&gt;&lt;defs&gt;&lt;pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"&gt;&lt;circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/&gt;&lt;circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/&gt;&lt;circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/&gt;&lt;circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/&gt;&lt;circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/&gt;&lt;/pattern&gt;&lt;/defs&gt;&lt;rect width="100" height="100" fill="url(%23grain)"/&gt;&lt;/svg&gt;');
			opacity: 0.3;
			}

			.header h1 {
			font-size: 3rem;
			margin-bottom: 20px;
			font-weight: 700;
			position: relative;
			z-index: 1;
			}

			.header p {
			font-size: 1.2rem;
			opacity: 0.9;
			max-width: 600px;
			margin: 0 auto;
			position: relative;
			z-index: 1;
			}

			/* Main content */
			.main-content {
			padding: 60px 0;
			}

			.section {
			background: white;
			margin-bottom: 40px;
			padding: 40px;
			border-radius: 12px;
			box-shadow: 0 4px 20px rgba(0,0,0,0.1);
			position: relative;
			overflow: hidden;
			}

			.section::before {
			content: '';
			position: absolute;
			top: 0;
			left: 0;
			right: 0;
			height: 4px;
			background: linear-gradient(90deg, #3498db, #2ecc71);
			}

			.section h2 {
			color: #2c3e50;
			font-size: 2.2rem;
			margin-bottom: 30px;
			text-align: center;
			position: relative;
			}

			.section h2::after {
			content: '';
			display: block;
			width: 60px;
			height: 4px;
			background: linear-gradient(90deg, #3498db, #2ecc71);
			margin: 15px auto;
			border-radius: 2px;
			}

			/* Benefits section */
			.benefits-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
			gap: 30px;
			margin-top: 40px;
			}

			.benefit-card {
			background: linear-gradient(135deg, #f8f9fa, #e9ecef);
			padding: 30px;
			border-radius: 12px;
			text-align: center;
			border: 2px solid transparent;
			transition: all 0.3s ease;
			position: relative;
			overflow: hidden;
			}

			.benefit-card::before {
			content: '';
			position: absolute;
			top: 0;
			left: -100%;
			width: 100%;
			height: 100%;
			background: linear-gradient(90deg, transparent, rgba(52, 152, 219, 0.1), transparent);
			transition: left 0.5s ease;
			}

			.benefit-card:hover::before {
			left: 100%;
			}

			.benefit-card:hover {
			border-color: #3498db;
			transform: translateY(-5px);
			box-shadow: 0 8px 25px rgba(52, 152, 219, 0.2);
			}

			.benefit-icon {
			font-size: 3rem;
			color: #3498db;
			margin-bottom: 20px;
			transition: transform 0.3s ease;
			}

			.benefit-card:hover .benefit-icon {
			transform: scale(1.1);
			}

			.benefit-card h3 {
			color: #2c3e50;
			font-size: 1.4rem;
			margin-bottom: 15px;
			}

			.benefit-card p {
			color: #666;
			line-height: 1.6;
			}

			/* Steps section */
			.steps-container {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
			gap: 30px;
			margin-top: 40px;
			}

			.step-card {
			background: white;
			padding: 30px;
			border-radius: 12px;
			text-align: center;
			border-left: 5px solid #3498db;
			box-shadow: 0 4px 15px rgba(0,0,0,0.1);
			position: relative;
			transition: all 0.3s ease;
			}

			.step-card:hover {
			transform: translateY(-3px);
			box-shadow: 0 6px 20px rgba(0,0,0,0.15);
			}

			.step-number {
			position: absolute;
			top: -15px;
			left: 30px;
			background: #3498db;
			color: white;
			width: 40px;
			height: 40px;
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
			font-weight: bold;
			font-size: 1.2rem;
			box-shadow: 0 2px 10px rgba(52, 152, 219, 0.3);
			}

			.step-card h3 {
			color: #2c3e50;
			margin-bottom: 15px;
			margin-top: 10px;
			}

			.step-card p {
			color: #666;
			line-height: 1.6;
			}

			/* CTA section */
			.cta-section {
			background: linear-gradient(135deg, #2c3e50, #3498db);
			color: white;
			text-align: center;
			padding: 60px 40px;
			border-radius: 12px;
			position: relative;
			overflow: hidden;
			}

			.cta-section::before {
			content: '';
			position: absolute;
			top: -50%;
			left: -50%;
			width: 200%;
			height: 200%;
			background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
			animation: pulse 4s ease-in-out infinite;
			}

			@keyframes pulse {
			0%, 100% { transform: scale(1); opacity: 0.5; }
			50% { transform: scale(1.1); opacity: 0.8; }
			}

			.cta-section h2 {
			color: white;
			margin-bottom: 20px;
			position: relative;
			z-index: 1;
			}

			.cta-section h2::after {
			background: white;
			}

			.cta-section p {
			position: relative;
			z-index: 1;
			}

			.cta-button {
			display: inline-block;
			background: white;
			color: #2c3e50;
			padding: 15px 40px;
			border-radius: 50px;
			text-decoration: none;
			font-weight: bold;
			font-size: 1.1rem;
			margin-top: 30px;
			transition: all 0.3s ease;
			box-shadow: 0 4px 15px rgba(0,0,0,0.2);
			position: relative;
			z-index: 1;
			}

			.cta-button:hover {
			transform: translateY(-3px);
			box-shadow: 0 6px 20px rgba(0,0,0,0.3);
			color: #3498db;
			background: #f8f9fa;
			}

			/* FAQ section */
			.faq-item {
			background: #f8f9fa;
			margin-bottom: 20px;
			border-radius: 8px;
			overflow: hidden;
			transition: all 0.3s ease;
			}

			.faq-item:hover {
			box-shadow: 0 2px 10px rgba(0,0,0,0.1);
			}

			.faq-question {
			background: #e9ecef;
			padding: 20px;
			cursor: pointer;
			font-weight: bold;
			color: #2c3e50;
			transition: background 0.3s ease;
			position: relative;
			}

			.faq-question::after {
			content: '+';
			position: absolute;
			right: 20px;
			top: 50%;
			transform: translateY(-50%);
			font-size: 1.5rem;
			color: #3498db;
			transition: transform 0.3s ease;
			}

			.faq-question.active::after {
			transform: translateY(-50%) rotate(45deg);
			}

			.faq-question:hover {
			background: #dee2e6;
			}

			.faq-answer {
			padding: 20px;
			color: #666;
			line-height: 1.6;
			display: none;
			animation: slideDown 0.3s ease;
			}

			.faq-answer.active {
			display: block;
			}

			@keyframes slideDown {
			from {
			opacity: 0;
			max-height: 0;
			}
			to {
			opacity: 1;
			max-height: 200px;
			}
			}

			/* Responsive */
			@media (max-width: 768px) {
			.header h1 {
			font-size: 2rem;
			}

			.section {
			padding: 30px 20px;
			}

			.benefits-grid,
			.steps-container {
			grid-template-columns: 1fr;
			}

			.cta-section {
			padding: 40px 20px;
			}
			}

			/* Animation */
			@keyframes fadeInUp {
			from {
			opacity: 0;
			transform: translateY(30px);
			}
			to {
			opacity: 1;
			transform: translateY(0);
			}
			}

			.section {
			animation: fadeInUp 0.6s ease-out;
			}
		</style>

		<!-- HTML контент страницы -->
		<div class="page-rassrochka">
			<!-- Header -->
			<header class="header">
				<div class="container">
					<h1><i class="fas fa-credit-card"></i> Рассрочка и оплата долями</h1>
					<p>Мы подключили сервис оплаты «Долями»! Теперь сумму покупок в нашем магазине можно разделить на четыре части без кредитного договора.</p>
				</div>
			</header>

			<!-- Main Content -->
			<main class="main-content">
				<div class="container">
					<!-- Benefits Section -->
					<section class="section">
						<h2>Преимущества оплаты Долями</h2>
						<div class="benefits-grid">
							<div class="benefit-card">
								<div class="benefit-icon">
									<i class="fas fa-calendar-alt"></i>
								</div>
								<h3>4 части платежа</h3>
								<p>Стоимость покупки делится на четыре равные части. Первую долю вы платите сразу, остальные три будут списываться раз в две недели.</p>
							</div>

							<div class="benefit-card">
								<div class="benefit-icon">
									<i class="fas fa-shield-alt"></i>
								</div>
								<h3>Без кредитного договора</h3>
								<p>Долями работает без оформления кредитного договора. Никаких скрытых комиссий и сложных процедур.</p>
							</div>

							<div class="benefit-card">
								<div class="benefit-icon">
									<i class="fas fa-shipping-fast"></i>
								</div>
								<h3>Товар сразу</h3>
								<p>Вы получите товар сразу, как при обычной покупке картой. Никаких ожиданий и отсрочек.</p>
							</div>

							<div class="benefit-card">
								<div class="benefit-icon">
									<i class="fas fa-mobile-alt"></i>
								</div>
								<h3>Удобное управление</h3>
								<p>Следить за списаниями можно в личном кабинете сервиса «Долями» от Т-Банка. Полный контроль над вашими платежами.</p>
							</div>
						</div>
					</section>

					<!-- How it works Section -->
					<section class="section">
						<h2>Как работает оплата Долями</h2>
						<div class="steps-container">
							<div class="step-card">
								<div class="step-number">1</div>
								<h3>Соберите корзину</h3>
								<p>Соберите корзину покупок и при оформлении заказа выберите способ оплаты «Долями»</p>
							</div>

							<div class="step-card">
								<div class="step-number">2</div>
								<h3>Укажите данные</h3>
								<p>Укажите номер телефона и данные карты для оплаты первой части покупки</p>
							</div>

							<div class="step-card">
								<div class="step-number">3</div>
								<h3>Оплатите часть</h3>
								<p>Оплатите часть стоимости покупки картой любого банка</p>
							</div>

							<div class="step-card">
								<div class="step-number">4</div>
								<h3>Автоматические списания</h3>
								<p>Оставшиеся три части спишутся автоматически с шагом в две недели. Уведомления приходят на email и SMS</p>
							</div>
						</div>
					</section>

					<!-- FAQ Section -->
					<section class="section">
						<h2>Часто задаваемые вопросы</h2>
						<div class="faq-item">
							<div class="faq-question" onclick="toggleFAQ(this)">
								<i class="fas fa-question-circle"></i> Какие карты принимаются для оплаты?
							</div>
							<div class="faq-answer">
								Для оплаты принимаются карты любых банков России: Visa, MasterCard, МИР. Главное условие — карта должна быть привязана к российскому банку.
							</div>
						</div>

						<div class="faq-item">
							<div class="faq-question" onclick="toggleFAQ(this)">
								<i class="fas fa-question-circle"></i> Есть ли комиссия за использование рассрочки?
							</div>
							<div class="faq-answer">
								Нет, комиссия за использование сервиса «Долями» не взимается. Вы платите только стоимость товара, разделенную на 4 части.
							</div>
						</div>

						<div class="faq-item">
							<div class="faq-question" onclick="toggleFAQ(this)">
								<i class="fas fa-question-circle"></i> Что делать, если на карте недостаточно средств?
							</div>
							<div class="faq-answer">
								Если на карте недостаточно средств для списания очередной части, сервис «Долями» от Т-Банка уведомит вас об этом по email и SMS. Вы сможете пополнить карту или связаться с поддержкой Т-Банка по телефону для уточнения деталей.
							</div>
						</div>

						<div class="faq-item">
							<div class="faq-question" onclick="toggleFAQ(this)">
								<i class="fas fa-question-circle"></i> Можно ли досрочно погасить всю сумму?
							</div>
							<div class="faq-answer">
								Да, вы можете досрочно погасить всю оставшуюся сумму. Для уточнения деталей рекомендуем связаться с поддержкой Т-Банка по телефону. Это поможет вам завершить рассрочку раньше срока.
							</div>
						</div>

						<div class="faq-item">
							<div class="faq-question" onclick="toggleFAQ(this)">
								<i class="fas fa-question-circle"></i> Кто предоставляет сервис рассрочки?
							</div>
							<div class="faq-answer">
								Сервис «Долями» предоставляется Т-Банком. Это надежный банк с лицензией Центрального банка РФ. При возникновении вопросов по рассрочке рекомендуем обращаться в поддержку Т-Банка по телефону.
							</div>
						</div>

						<div class="faq-item">
							<div class="faq-question" onclick="toggleFAQ(this)">
								<i class="fas fa-question-circle"></i> Как отслеживать статус платежей?
							</div>
							<div class="faq-answer">
								Все платежи можно отслеживать в личном кабинете сервиса «Долями» от Т-Банка или через уведомления по email и SMS. Там вы увидите историю платежей, даты следующих списаний и сможете управлять рассрочкой. При необходимости обращайтесь в поддержку Т-Банка.
							</div>
						</div>
					</section>

					<!-- T-Bank Installment Section -->
					<section class="section">
						<h2><i class="fas fa-university"></i> Рассрочка от Т-Банка</h2>
						<div class="benefits-grid">
							<div class="benefit-card">
								<div class="benefit-icon">
									<i class="fas fa-clock"></i>
								</div>
								<h3>За 2 минуты</h3>
								<p>Быстрое оформление рассрочки прямо в магазине. Минимум документов и времени.</p>
							</div>

							<div class="benefit-card">
								<div class="benefit-icon">
									<i class="fas fa-calendar-check"></i>
								</div>
								<h3>От 3 до 36 месяцев</h3>
								<p>Гибкие сроки рассрочки. Выберите удобный для вас период погашения.</p>
							</div>

							<div class="benefit-card">
								<div class="benefit-icon">
									<i class="fas fa-ruble-sign"></i>
								</div>
								<h3>От 3 000 до 200 000 руб</h3>
								<p>Широкий диапазон сумм для рассрочки. От небольших покупок до крупных приобретений.</p>
							</div>

							<div class="benefit-card">
								<div class="benefit-icon">
									<i class="fas fa-id-card"></i>
								</div>
								<h3>Только паспорт</h3>
								<p>Достаточно предъявить только паспорт. Никаких дополнительных справок и документов.</p>
							</div>
						</div>
					</section>

					<!-- How T-Bank Installment Works -->
					<section class="section">
						<h2>Как работает рассрочка от Т-Банка</h2>
						<div class="steps-container">
							<div class="step-card">
								<div class="step-number">1</div>
								<h3>Добавьте товар в корзину</h3>
								<p>Выберите понравившиеся двери и добавьте их в корзину покупок</p>
							</div>

							<div class="step-card">
								<div class="step-number">2</div>
								<h3>Выберите рассрочку</h3>
								<p>При оформлении заказа выберите способ оплаты "Рассрочка от Т-Банка"</p>
							</div>

							<div class="step-card">
								<div class="step-number">3</div>
								<h3>Заполните заявку</h3>
								<p>Заполните короткую онлайн-заявку на рассрочку прямо в магазине</p>
							</div>

							<div class="step-card">
								<div class="step-number">4</div>
								<h3>Получите одобрение</h3>
								<p>Дождитесь одобрения от Т-Банка и подпишите документы</p>
							</div>
						</div>
					</section>

					<!-- T-Bank FAQ Section -->
					<section class="section">
						<h2>Частые вопросы о рассрочке от Т-Банка</h2>
						<div class="faq-item">
							<div class="faq-question" onclick="toggleFAQ(this)">
								<i class="fas fa-question-circle"></i> Что такое рассрочка от Т-Банка?
							</div>
							<div class="faq-answer">
								Рассрочка от Т-Банка — это возможность купить товары в нашем магазине и оплачивать их частями в течение выбранного срока (от 3 до 36 месяцев) без переплат.
							</div>
						</div>

						<div class="faq-item">
							<div class="faq-question" onclick="toggleFAQ(this)">
								<i class="fas fa-question-circle"></i> Какие условия рассрочки?
							</div>
							<div class="faq-answer">
								Сумма покупки от 3 000 до 200 000 рублей, срок от 3 до 36 месяцев. Достаточно только паспорта. Подписание документов происходит с помощью SMS.
							</div>
						</div>

						<div class="faq-item">
							<div class="faq-question" onclick="toggleFAQ(this)">
								<i class="fas fa-question-circle"></i> Чем рассрочка отличается от кредита?
							</div>
							<div class="faq-answer">
								При рассрочке вы не платите проценты банку — только стоимость товара, разделенная на части. При кредите банк предоставляет вам деньги под процент.
							</div>
						</div>

						<div class="faq-item">
							<div class="faq-question" onclick="toggleFAQ(this)">
								<i class="fas fa-question-circle"></i> Когда можно повторно подать заявку?
							</div>
							<div class="faq-answer">
								Сразу, если вы сами отказались от заявки, или через 7 дней после отказа банка по предыдущей заявке. При необходимости можно исправить данные и подать заявку повторно.
							</div>
						</div>
					</section>

					<!-- CTA Section -->
					<section class="cta-section">
						<h2>Выберите удобный способ оплаты!</h2>
						<p>Попробуйте новые способы оплаты уже сегодня. Выберите товар и оформите заказ с оплатой «Долями» или рассрочкой от Т-Банка.</p>
						<a href="/" class="cta-button">
							<i class="fas fa-shopping-cart"></i> Перейти в магазин
						</a>
					</section>
				</div>
			</main>
		</div>

		<!-- JavaScript -->
		<script>
			function toggleFAQ(element) {
			const answer = element.nextElementSibling;
			const isActive = answer.classList.contains('active');

			// Закрываем все открытые FAQ
			document.querySelectorAll('.faq-answer').forEach(item => {
			item.classList.remove('active');
			});

			// Убираем активный класс с вопросов
			document.querySelectorAll('.faq-question').forEach(item => {
			item.classList.remove('active');
			});

			// Открываем текущий FAQ, если он был закрыт
			if (!isActive) {
			answer.classList.add('active');
			element.classList.add('active');
			}
			}

			// Плавная прокрутка для якорных ссылок
			document.querySelectorAll('a[href^="#"]').forEach(anchor => {
			anchor.addEventListener('click', function (e) {
			e.preventDefault();
			const target = document.querySelector(this.getAttribute('href'));
			if (target) {
			target.scrollIntoView({
			behavior: 'smooth',
			block: 'start'
			});
			}
			});
			});

			// Анимация появления элементов при прокрутке
			const observerOptions = {
			threshold: 0.1,
			rootMargin: '0px 0px -50px 0px'
			};

			const observer = new IntersectionObserver((entries) => {
			entries.forEach(entry => {
			if (entry.isIntersecting) {
			entry.target.style.opacity = '1';
			entry.target.style.transform = 'translateY(0)';
			}
			});
			}, observerOptions);

			// Наблюдаем за всеми секциями
			document.querySelectorAll('.section').forEach(section => {
			section.style.opacity = '0';
			section.style.transform = 'translateY(30px)';
			section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
			observer.observe(section);
			});

			// Добавляем эффект печатания для заголовка
			function typeWriter(element, text, speed) {
			let i = 0;
			element.innerHTML = '';

			function type() {
			if (i < text.length) {
				element.innerHTML += text.charAt(i);
				i++;
				setTimeout(type, speed);
				}
				}

				type();
				}

				// Запускаем эффект печатания для заголовка при загрузке
				document.addEventListener('DOMContentLoaded', function() {
				const title = document.querySelector('.header h1');
				if (title) {
				const originalText = title.textContent;
				typeWriter(title, originalText, 50);
				}
				});
			</script>
		</xsl:template>
	</xsl:stylesheet>