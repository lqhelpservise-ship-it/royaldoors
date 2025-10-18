<?php
/**
 * Страница "Бесплатный замер"
 */

// Устанавливаем мета-теги
Core_Page::instance()
    ->title('Бесплатный замер дверей | Royal Doors')
    ->description('Бесплатный профессиональный замер дверных проемов от Royal Doors. Опытные специалисты, точные измерения, выезд в удобное время.')
    ->keywords('бесплатный замер, замер дверей, выезд замерщика, Royal Doors');

// Подключаем Font Awesome
Core_Page::instance()->css('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Arial', sans-serif;
    line-height: 1.6;
    color: #333;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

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
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" d="M0,192L48,197.3C96,203,192,213,288,192C384,171,480,117,576,112C672,107,768,149,864,165.3C960,181,1056,171,1152,149.3C1248,128,1344,96,1392,80L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
    opacity: 0.3;
    animation: waveMove 10s ease-in-out infinite;
}

@keyframes waveMove {
    0%, 100% { transform: translateX(0); }
    50% { transform: translateX(-50px); }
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
    max-width: 800px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
    line-height: 1.8;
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
    animation: slideRight 1s ease-out;
}

@keyframes slideRight {
    from { width: 0; }
    to { width: 100%; }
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

/* Intro box */
.intro-box {
    background: linear-gradient(135deg, #e8f4f8, #d4ebf7);
    padding: 40px;
    border-radius: 12px;
    margin-bottom: 40px;
    border-left: 5px solid #3498db;
    animation: fadeInUp 0.8s ease-out;
}

.intro-box p {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #2c3e50;
    margin-bottom: 15px;
}

.intro-box p:last-child {
    margin-bottom: 0;
}

/* Benefits grid */
.benefits-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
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
    animation: fadeInUp 0.6s ease-out;
}

.benefit-card:nth-child(1) { animation-delay: 0.1s; }
.benefit-card:nth-child(2) { animation-delay: 0.2s; }
.benefit-card:nth-child(3) { animation-delay: 0.3s; }
.benefit-card:nth-child(4) { animation-delay: 0.4s; }
.benefit-card:nth-child(5) { animation-delay: 0.5s; }
.benefit-card:nth-child(6) { animation-delay: 0.6s; }

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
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
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

.benefit-card:hover .benefit-icon {
    transform: scale(1.2) rotate(5deg);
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

/* Steps container */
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
    animation: fadeInUp 0.6s ease-out;
}

.step-card:nth-child(1) { animation-delay: 0.1s; }
.step-card:nth-child(2) { animation-delay: 0.2s; }
.step-card:nth-child(3) { animation-delay: 0.3s; }
.step-card:nth-child(4) { animation-delay: 0.4s; }

.step-card:hover {
    transform: translateX(10px);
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
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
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

/* Image section */
.image-hero {
    margin: 40px 0;
}

.image-container {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    transition: all 0.5s ease;
    cursor: pointer;
    animation: floatShadow 6s ease-in-out infinite;
}

@keyframes floatShadow {
    0%, 100% {
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }
    50% {
        box-shadow: 0 30px 80px rgba(52, 152, 219, 0.5);
    }
}

.image-container:hover {
    transform: scale(1.02);
    box-shadow: 0 25px 80px rgba(52, 152, 219, 0.4);
}

.hero-image {
    width: 100%;
    height: 500px;
    display: block;
    transition: transform 0.8s ease;
}

.image-container:hover .hero-image {
    transform: scale(1.1);
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(44, 62, 80, 0.9), rgba(52, 152, 219, 0.8));
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.5s ease;
}

.image-container:hover .image-overlay {
    opacity: 1;
}

.overlay-content {
    text-align: center;
    color: white;
    transform: translateY(20px);
    transition: transform 0.5s ease;
    padding: 20px;
}

.image-container:hover .overlay-content {
    transform: translateY(0);
}

.overlay-content i {
    font-size: 4rem;
    margin-bottom: 20px;
    animation: rotateIcon 2s ease-in-out infinite;
}

@keyframes rotateIcon {
    0%, 100% { transform: rotate(0deg) scale(1); }
    50% { transform: rotate(10deg) scale(1.2); }
}

.overlay-content h3 {
    font-size: 2rem;
    margin-bottom: 10px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.overlay-content p {
    font-size: 1.2rem;
    opacity: 0.95;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
}

/* Decorative corners */
.image-container::before,
.image-container::after {
    content: '';
    position: absolute;
    width: 100px;
    height: 100px;
    border: 3px solid #3498db;
    transition: all 0.5s ease;
    z-index: 1;
}

.image-container::before {
    top: 20px;
    left: 20px;
    border-right: none;
    border-bottom: none;
}

.image-container::after {
    bottom: 20px;
    right: 20px;
    border-left: none;
    border-top: none;
}

.image-container:hover::before {
    top: 10px;
    left: 10px;
}

.image-container:hover::after {
    bottom: 10px;
    right: 10px;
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
    animation: rotate 20s linear infinite;
}

@keyframes rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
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
    font-size: 1.1rem;
    margin-bottom: 10px;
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
    margin-top: 20px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    position: relative;
    z-index: 1;
    overflow: hidden;
}

.cta-button::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(52, 152, 219, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.cta-button:hover::before {
    width: 300px;
    height: 300px;
}

.cta-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    color: #3498db;
    background: #f8f9fa;
    text-decoration: none;
}

.contact-info {
    background: #f8f9fa;
    padding: 30px;
    border-radius: 12px;
    margin: 30px 0;
}

.contact-info h3 {
    color: #3498db;
    margin-bottom: 20px;
    font-size: 1.5rem;
}

.contact-info p {
    font-size: 1.2rem;
    color: #2c3e50;
    margin-bottom: 10px;
}

.contact-info a {
    color: #3498db;
    text-decoration: none;
    font-weight: bold;
    transition: color 0.3s ease;
    display: inline-block;
}

.contact-info a[href^="tel"]:hover {
    animation: shake 0.5s;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
    20%, 40%, 60%, 80% { transform: translateX(5px); }
}

/* Responsive */
@keyframes media (max-width: 768px) {
    .header h1 {
        font-size: 2rem;
    }
    
    .header p {
        font-size: 1.1rem;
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
    
    .hero-image {
        height: 300px;
    }
    
    .overlay-content i {
        font-size: 2.5rem;
    }
    
    .overlay-content h3 {
        font-size: 1.5rem;
    }
    
    .image-container::before,
    .image-container::after {
        width: 50px;
        height: 50px;
    }
}
</style>

<!-- Header -->
<header class="header">
    <div class="container">
        <h1><i class="fas fa-ruler-combined"></i> Бесплатный замер</h1>
        <p>В нашем интернет-магазине есть услуга БЕСПЛАТНОГО замера. Если у Вас есть сложности с определением размера дверного блока, к Вам приедет наш специалист с образцами.</p>
    </div>
</header>

<!-- Main Content -->
<main class="main-content">
    <div class="container">
        <!-- Intro Section -->
        <div class="intro-box">
            <p><strong>На адресе мастер даст рекомендации по подготовке проема, посчитает стоимость работ, покажет варианты цветов и текстур.</strong></p>
            <p>Образцы покрытий можно сразу приложить к стенам и точно подобрать самый подходящий вариант, который будет беспроигрышно сочетаться со стенами и полами.</p>
            <p>Все это поможет Вам <strong>сэкономить время, нервы</strong>, а также выбрать идеальный вариант для Вашего дома.</p>
        </div>

        <!-- Benefits Section -->
        <section class="section">
            <h2>Преимущества бесплатного замера</h2>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-gift"></i>
                    </div>
                    <h3>Абсолютно бесплатно</h3>
                    <p>Выезд мастера и профессиональный замер — совершенно бесплатно для вас.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-tape"></i>
                    </div>
                    <h3>Точные размеры</h3>
                    <p>Профессиональный замер гарантирует точность и правильную установку двери.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h3>Образцы на месте</h3>
                    <p>Мастер привезет образцы покрытий и поможет подобрать идеальный вариант.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <h3>Расчет стоимости</h3>
                    <p>Сразу узнаете точную стоимость двери и работ по установке.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Рекомендации по проему</h3>
                    <p>Мастер даст советы по подготовке проема и необходимым работам.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Экономия времени</h3>
                    <p>Не нужно самостоятельно разбираться в размерах и характеристиках.</p>
                </div>
            </div>
        </section>

        <!-- How it works Section -->
        <section class="section">
            <h2>Как происходит замер?</h2>
            <div class="steps-container">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h3>Заявка</h3>
                    <p>Вы оставляете заявку на бесплатный замер по телефону или через форму на сайте</p>
                </div>
                
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h3>Согласование времени</h3>
                    <p>Наш менеджер свяжется с вами и согласует удобное время визита мастера</p>
                </div>
                
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h3>Выезд специалиста</h3>
                    <p>Мастер приедет к вам с образцами дверей и необходимыми инструментами</p>
                </div>
                
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h3>Замер и консультация</h3>
                    <p>Специалист произведет точный замер, покажет образцы и рассчитает стоимость</p>
                </div>
            </div>
        </section>

        <!-- Image Hero Section -->
        <section class="section">
            <div class="image-hero">
                <div class="image-container">
                    <svg class="hero-image" viewBox="0 0 1200 500" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="bgGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#e8f4f8;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#d4ebf7;stop-opacity:1" />
                            </linearGradient>
                            <linearGradient id="doorGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" style="stop-color:#8B4513;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#654321;stop-opacity:1" />
                            </linearGradient>
                            <filter id="shad">
                                <feDropShadow dx="0" dy="4" stdDeviation="6" flood-opacity="0.3"/>
                            </filter>
                        </defs>
                        
                        <rect width="1200" height="500" fill="url(#bgGrad)"/>
                        <rect x="450" y="80" width="300" height="380" fill="#2c3e50" rx="5"/>
                        <rect x="460" y="90" width="280" height="360" fill="url(#doorGrad)" rx="3" filter="url(#shad)"/>
                        <rect x="480" y="110" width="240" height="150" fill="#654321" rx="2" opacity="0.3"/>
                        <rect x="480" y="280" width="240" height="150" fill="#654321" rx="2" opacity="0.3"/>
                        <circle cx="680" cy="280" r="8" fill="#FFD700"/>
                        <rect x="670" y="275" width="30" height="10" fill="#FFD700" rx="2"/>
                        
                        <line x1="440" y1="90" x2="440" y2="450" stroke="#3498db" stroke-width="3" stroke-dasharray="5,5">
                            <animate attributeName="stroke-dashoffset" from="0" to="10" dur="1s" repeatCount="indefinite"/>
                        </line>
                        <line x1="430" y1="90" x2="450" y2="90" stroke="#3498db" stroke-width="3"/>
                        <line x1="430" y1="450" x2="450" y2="450" stroke="#3498db" stroke-width="3"/>
                        <line x1="460" y1="60" x2="740" y2="60" stroke="#3498db" stroke-width="3" stroke-dasharray="5,5">
                            <animate attributeName="stroke-dashoffset" from="0" to="10" dur="1s" repeatCount="indefinite"/>
                        </line>
                        <line x1="460" y1="50" x2="460" y2="70" stroke="#3498db" stroke-width="3"/>
                        <line x1="740" y1="50" x2="740" y2="70" stroke="#3498db" stroke-width="3"/>
                        
                        <text x="410" y="270" font-family="Arial" font-size="20" font-weight="bold" fill="#3498db">2000 мм</text>
                        <text x="560" y="45" font-family="Arial" font-size="20" font-weight="bold" fill="#3498db">900 мм</text>
                        
                        <g id="worker" transform="translate(850, 200)">
                            <circle cx="0" cy="0" r="30" fill="#ffdbac"/>
                            <path d="M -30,-5 Q -30,-35 0,-40 Q 30,-35 30,-5 Z" fill="#FF6B35"/>
                            <rect x="-35" y="-8" width="70" height="5" fill="#FF6B35"/>
                            <rect x="-25" y="30" width="50" height="80" fill="#3498db" rx="5"/>
                            <rect x="-55" y="40" width="30" height="15" fill="#3498db" rx="5" transform="rotate(-20 -40 47)"/>
                            <rect x="25" y="40" width="30" height="15" fill="#3498db" rx="5"/>
                            <rect x="-20" y="110" width="15" height="60" fill="#2c3e50" rx="3"/>
                            <rect x="5" y="110" width="15" height="60" fill="#2c3e50" rx="3"/>
                            <rect x="-60" y="35" width="20" height="25" fill="#FFD700" rx="3" filter="url(#shad)"/>
                            <line x1="-50" y1="60" x2="-150" y2="100" stroke="#FFD700" stroke-width="3"/>
                            <rect x="30" y="50" width="30" height="40" fill="#ecf0f1" rx="2" filter="url(#shad)"/>
                            <line x1="35" y1="60" x2="55" y2="60" stroke="#3498db" stroke-width="2"/>
                            <line x1="35" y1="70" x2="55" y2="70" stroke="#3498db" stroke-width="2"/>
                            <line x1="35" y1="80" x2="55" y2="80" stroke="#3498db" stroke-width="2"/>
                        </g>
                        
                        <g opacity="0.6">
                            <circle cx="200" cy="150" r="3" fill="#3498db">
                                <animate attributeName="cy" values="150;130;150" dur="3s" repeatCount="indefinite"/>
                            </circle>
                            <circle cx="250" cy="200" r="4" fill="#3498db">
                                <animate attributeName="cy" values="200;180;200" dur="2.5s" repeatCount="indefinite"/>
                            </circle>
                        </g>
                        
                        <text x="600" y="490" font-family="Arial" font-size="24" font-weight="bold" fill="#2c3e50" text-anchor="middle">
                            Профессиональный замер дверей
                        </text>
                        
                        <g transform="translate(100, 100)">
                            <circle cx="0" cy="0" r="15" fill="#2ecc71" opacity="0.9"/>
                            <path d="M -6,0 L -2,5 L 6,-5" stroke="white" stroke-width="3" fill="none" stroke-linecap="round"/>
                        </g>
                    </svg>
                    <div class="image-overlay">
                        <div class="overlay-content">
                            <i class="fas fa-ruler-combined"></i>
                            <h3>Профессиональный подход</h3>
                            <p>Точные замеры — основа качественной установки</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- What master will do Section -->
        <section class="section">
            <h2>Что сделает мастер на месте?</h2>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-ruler"></i>
                    </div>
                    <h3>Замерит проем</h3>
                    <p>Профессионально измерит дверной проем с учетом всех особенностей</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>Оценит состояние</h3>
                    <p>Проверит состояние проема и определит необходимые дополнительные работы</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-swatchbook"></i>
                    </div>
                    <h3>Покажет образцы</h3>
                    <p>Продемонстрирует различные варианты цветов, текстур и фурнитуры</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3>Даст рекомендации</h3>
                    <p>Посоветует оптимальный вариант двери для вашего интерьера</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <h3>Составит смету</h3>
                    <p>Рассчитает точную стоимость двери, доставки и установки</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <h3>Ответит на вопросы</h3>
                    <p>Подробно расскажет о характеристиках и преимуществах каждой модели</p>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section">
            <h2>Закажите бесплатный замер прямо сейчас!</h2>
            <p>Не откладывайте на потом — наш специалист поможет вам сделать правильный выбор</p>
            <p>Выезд мастера совершенно бесплатный и ни к чему вас не обязывает</p>
            
            <div class="contact-info">
                <h3><i class="fas fa-phone-alt"></i> Позвоните нам</h3>
                <p><a href="tel:84951907045">8 (495) 190-70-45</a></p>
                <p style="font-size: 1rem; color: #666; margin-top: 15px;">Или оставьте заявку через форму обратной связи</p>
            </div>
            
            <a href="/contacts/feedback/" class="cta-button">
                <i class="fas fa-envelope"></i> Оставить заявку
            </a>
        </section>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const title = document.querySelector('.header h1');
    if (title) {
        const text = 'Бесплатный замер';
        const icon = '<i class="fas fa-ruler-combined"></i> ';
        let i = 0;
        title.innerHTML = icon;
        function type() {
            if (i < text.length) {
                title.innerHTML = icon + text.substring(0, i + 1);
                i++;
                setTimeout(type, 80);
            }
        }
        type();
    }
});
</script>

