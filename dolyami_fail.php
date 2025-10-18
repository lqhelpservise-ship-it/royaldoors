<?php
/**
 * Dolyami Fail Page
 * Страница отказа/ошибки при оформлении рассрочки
 * 
 * Клиент перенаправляется сюда при отказе или ошибке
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
    
    $logger->warning('Fail page: Клиент вернулся с ошибкой', [
        'order_id' => $_GET['order_id'] ?? '',
        'error' => $_GET['error'] ?? '',
        'ip' => $_SERVER['REMOTE_ADDR'] ?? ''
    ]);
}

// Получаем ID заказа
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$error_message = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : 'Произошла ошибка при оформлении рассрочки';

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
    <title>Ошибка оформления - Dolyami</title>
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
        
        .fail-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
        }
        
        .fail-icon {
            width: 80px;
            height: 80px;
            background: #ef4444;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            animation: shake 0.5s ease-out;
        }
        
        .fail-icon svg {
            width: 50px;
            height: 50px;
            color: white;
        }
        
        h1 {
            color: #1f2937;
            font-size: 28px;
            margin-bottom: 15px;
        }
        
        .fail-message {
            color: #6b7280;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .error-details {
            background: #fee2e2;
            border-left: 4px solid #ef4444;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 30px;
            text-align: left;
        }
        
        .error-title {
            font-weight: 600;
            color: #991b1b;
            margin-bottom: 8px;
        }
        
        .error-text {
            color: #b91c1c;
            font-size: 14px;
        }
        
        .alternatives {
            background: #f3f4f6;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            text-align: left;
        }
        
        .alternatives-title {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 15px;
            text-align: center;
        }
        
        .alternative-item {
            padding: 12px;
            margin-bottom: 10px;
            background: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .alternative-icon {
            width: 40px;
            height: 40px;
            background: #667eea;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }
        
        .alternative-text {
            flex: 1;
            color: #4b5563;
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
        
        .btn-danger {
            background: #f59e0b;
            color: white;
        }
        
        .btn-danger:hover {
            background: #d97706;
            transform: translateY(-2px);
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
        
        @media (max-width: 600px) {
            .fail-container {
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
    <div class="fail-container">
        <div class="fail-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </div>
        
        <h1>❌ Не удалось оформить рассрочку</h1>
        
        <p class="fail-message">
            К сожалению, при оформлении заявки на рассрочку Dolyami произошла ошибка. 
            Попробуйте еще раз или выберите другой способ оплаты.
        </p>
        
        <div class="error-details">
            <div class="error-title">Причина отказа:</div>
            <div class="error-text"><?php echo $error_message; ?></div>
        </div>
        
        <div class="alternatives">
            <div class="alternatives-title">💡 Альтернативные варианты:</div>
            
            <div class="alternative-item">
                <div class="alternative-icon">💳</div>
                <div class="alternative-text">
                    <strong>Оплата картой</strong><br>
                    Оплатите заказ банковской картой
                </div>
            </div>
            
            <div class="alternative-item">
                <div class="alternative-icon">🏦</div>
                <div class="alternative-text">
                    <strong>Т-Банк рассрочка</strong><br>
                    Альтернативная рассрочка на 12 месяцев
                </div>
            </div>
            
            <div class="alternative-item">
                <div class="alternative-icon">📞</div>
                <div class="alternative-text">
                    <strong>Связаться с менеджером</strong><br>
                    Мы поможем подобрать удобный способ оплаты
                </div>
            </div>
        </div>
        
        <div class="button-group">
            <a href="/shop/cart/" class="btn btn-primary">Вернуться в корзину</a>
            <a href="/contacts/" class="btn btn-secondary">Связаться с нами</a>
        </div>
        
        <?php if ($oShop_Order): ?>
        <div style="margin-top: 20px;">
            <a href="/users/order/?order_id=<?php echo $oShop_Order->id; ?>" class="btn btn-danger" style="display: inline-block; min-width: auto;">
                Просмотреть заказ #<?php echo $oShop_Order->id; ?>
            </a>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Яндекс Метрика - цель "Ошибка Dolyami" -->
    <script>
        if (typeof ym !== 'undefined') {
            ym(89606932, 'reachGoal', 'DOLYAMI_FAIL');
            console.log('Яндекс Метрика: DOLYAMI_FAIL');
        }
    </script>
</body>
</html>

