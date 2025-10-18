<?php
/**
 * Dolyami Success Page
 * Страница успешного оформления рассрочки
 * 
 * Клиент перенаправляется сюда после успешного оформления
 * 
 * @version 1.0
 * @author royaldoors.shop
 */

// Подключаем HostCMS
require_once 'bootstrap.php';

// Подключаем логгер
if (file_exists(__DIR__ . '/dolyami_logger.php')) {
    require_once 'dolyami_logger.php';
    $logger = new DolyamiLogger();
    
    $logger->info('Success page: Клиент вернулся с Dolyami', [
        'order_id' => $_GET['order_id'] ?? '',
        'ip' => $_SERVER['REMOTE_ADDR'] ?? ''
    ]);
}

// Получаем ID заказа
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

// Получаем заказ
$oShop_Order = null;
if ($order_id > 0) {
    $oShop = Core_Entity::factory('Shop', 1);
    $oShop_Order = $oShop->Shop_Orders->getById($order_id);
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заявка успешно оформлена - Dolyami</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .success-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
        }
        
        .success-icon {
            width: 80px;
            height: 80px;
            background: #10b981;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            animation: scaleIn 0.5s ease-out;
        }
        
        .success-icon svg {
            width: 50px;
            height: 50px;
            color: white;
        }
        
        h1 {
            color: #1f2937;
            font-size: 28px;
            margin-bottom: 15px;
        }
        
        .success-message {
            color: #6b7280;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        
        .order-info {
            background: #f3f4f6;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .order-info-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .order-info-item:last-child {
            border-bottom: none;
        }
        
        .order-info-label {
            color: #6b7280;
            font-size: 14px;
        }
        
        .order-info-value {
            color: #1f2937;
            font-weight: 600;
            font-size: 14px;
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .btn {
            flex: 1;
            min-width: 200px;
            padding: 14px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }
        
        .btn-secondary:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }
        
        .note {
            margin-top: 30px;
            padding: 15px;
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            border-radius: 8px;
            text-align: left;
            font-size: 14px;
            color: #92400e;
        }
        
        .note-title {
            font-weight: 600;
            margin-bottom: 8px;
            color: #78350f;
        }
        
        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }
        
        @media (max-width: 600px) {
            .success-container {
                padding: 30px 20px;
            }
            
            h1 {
                font-size: 24px;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                min-width: auto;
            }
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        
        <h1>✅ Заявка успешно оформлена!</h1>
        
        <p class="success-message">
            Ваша заявка на рассрочку Dolyami успешно создана и одобрена. 
            Мы получили ваш заказ и скоро свяжемся с вами для подтверждения.
        </p>
        
        <?php if ($oShop_Order): ?>
        <div class="order-info">
            <div class="order-info-item">
                <span class="order-info-label">Номер заказа:</span>
                <span class="order-info-value">#<?php echo $oShop_Order->id; ?></span>
            </div>
            <div class="order-info-item">
                <span class="order-info-label">Сумма заказа:</span>
                <span class="order-info-value"><?php echo number_format($oShop_Order->getAmount(), 0, ',', ' '); ?> ₽</span>
            </div>
            <div class="order-info-item">
                <span class="order-info-label">Ежемесячный платеж:</span>
                <span class="order-info-value"><?php echo number_format(ceil($oShop_Order->getAmount() / 4), 0, ',', ' '); ?> ₽</span>
            </div>
            <div class="order-info-item">
                <span class="order-info-label">Срок рассрочки:</span>
                <span class="order-info-value">4 месяца</span>
            </div>
            <div class="order-info-item">
                <span class="order-info-label">Статус:</span>
                <span class="order-info-value">Ожидает обработки</span>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="button-group">
            <a href="/" class="btn btn-primary">На главную</a>
            <?php if ($oShop_Order): ?>
            <a href="/users/order/?order_id=<?php echo $oShop_Order->id; ?>" class="btn btn-secondary">Мои заказы</a>
            <?php endif; ?>
        </div>
        
        <div class="note">
            <div class="note-title">📧 Что дальше?</div>
            <ul style="margin-left: 20px; line-height: 1.8;">
                <li>Вы получите подтверждение на email</li>
                <li>Наш менеджер свяжется с вами для уточнения деталей</li>
                <li>После подтверждения заказ будет отправлен</li>
                <li>Первый платеж спишется автоматически</li>
            </ul>
        </div>
    </div>
    
    <!-- Яндекс Метрика - цель "Успешное оформление Dolyami" -->
    <script>
        if (typeof ym !== 'undefined') {
            ym(89606932, 'reachGoal', 'DOLYAMI_SUCCESS');
            console.log('Яндекс Метрика: DOLYAMI_SUCCESS');
        }
    </script>
</body>
</html>

