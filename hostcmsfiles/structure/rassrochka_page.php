<?php
/**
 * Простая статическая страница рассрочки
 * Положить в: royaldoors.shop/hostcmsfiles/structure/rassrochka.php
 */

// Устанавливаем мета-теги
Core_Page::instance()
    ->title('Рассрочка и оплата долями | Royal Doors')
    ->description('Узнайте о новом способе оплаты «Долями» от Т-Банка в магазине Royal Doors')
    ->keywords('рассрочка, оплата долями, Royal Doors');

// Подключаем Font Awesome
Core_Page::instance()->css('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');
?>

<style>
/* Стили из dolyami.html */
.header {
    background: linear-gradient(135deg, #2c3e50, #3498db);
    color: white;
    padding: 60px 0;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.header h1 {
    font-size: 2.5rem;
    margin-bottom: 15px;
}

.features {
    padding: 60px 0;
}

.feature-card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.3s;
    margin-bottom: 30px;
}

.feature-card:hover {
    transform: translateY(-10px);
}

.feature-icon {
    font-size: 3rem;
    color: #3498db;
    margin-bottom: 20px;
}

.how-it-works {
    background: #f8f9fa;
    padding: 60px 0;
}

.step {
    background: white;
    border-radius: 15px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.step-number {
    display: inline-block;
    width: 50px;
    height: 50px;
    background: #3498db;
    color: white;
    border-radius: 50%;
    text-align: center;
    line-height: 50px;
    font-size: 1.5rem;
    font-weight: bold;
    margin-bottom: 15px;
}

.cta {
    background: linear-gradient(135deg, #3498db, #2c3e50);
    color: white;
    padding: 60px 0;
    text-align: center;
}

.btn-custom {
    background: white;
    color: #3498db;
    padding: 15px 40px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: bold;
    display: inline-block;
    margin-top: 20px;
    transition: all 0.3s;
}

.btn-custom:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 20px rgba(255,255,255,0.3);
}
</style>

<div class="header">
    <div class="container">
        <h1><i class="fas fa-credit-card"></i> Рассрочка Долями</h1>
        <p style="font-size: 1.2rem;">Новый способ оплаты от Т-Банка</p>
    </div>
</div>

<div class="features">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-percent"></i></div>
                    <h3>Без переплат</h3>
                    <p>Никаких процентов и скрытых комиссий. Платите только стоимость товара.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-clock"></i></div>
                    <h3>Быстрое оформление</h3>
                    <p>Решение за 1 минуту. Минимум документов и никаких походов в банк.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>Без кредитного договора</h3>
                    <p>Это не кредит! Просто разделите платеж на 4 части.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="how-it-works">
    <div class="container">
        <h2 style="text-align: center; margin-bottom: 50px;">Как это работает?</h2>
        <div class="row">
            <div class="col-md-6">
                <div class="step">
                    <div class="step-number">1</div>
                    <h4>Выберите товар</h4>
                    <p>Добавьте понравившиеся двери в корзину.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="step">
                    <div class="step-number">2</div>
                    <h4>Выберите "Оплата Долями"</h4>
                    <p>При оформлении заказа выберите способ оплаты "Долями".</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="step">
                    <div class="step-number">3</div>
                    <h4>Получите одобрение</h4>
                    <p>Заполните короткую форму и получите решение за 1 минуту.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="step">
                    <div class="step-number">4</div>
                    <h4>Платите частями</h4>
                    <p>Первая часть сейчас, остальные 3 части — каждые 2 недели автоматически.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="cta">
    <div class="container">
        <h2>Готовы оформить покупку?</h2>
        <p style="font-size: 1.1rem;">Выберите двери мечты и оплатите удобным способом</p>
        <a href="/shop/" class="btn-custom">Перейти в каталог</a>
    </div>
</div>

