<?php
/**
 * Конфигурация интеграции Dolyami (Долями) - рассрочка
 * Настройте параметры в соответствии с вашими данными из личного кабинета Dolyami
 */

// ВАЖНО: Замените эти значения на ваши реальные данные из личного кабинета Dolyami
define('DOLYAMI_PARTNER_ID', '83703d47-9c7b-4bbb-82d0-4518b80cc7de'); // Ваш партнерский ID из ЛК Dolyami
define('DOLYAMI_SHOP_ID', 'YOUR_SHOP_ID'); // ID магазина (если требуется)
define('DOLYAMI_API_KEY', 'YOUR_API_KEY'); // API ключ для серверных запросов (ОБЯЗАТЕЛЬНО получить из ЛК)
define('DOLYAMI_MIN_AMOUNT', 3000); // Минимальная сумма для показа рассрочки (в рублях)

// URL endpoints для серверной интеграции
define('DOLYAMI_API_URL', 'https://api.dolyame.ru/v1'); // API URL Dolyami
define('DOLYAMI_SUCCESS_URL', 'https://royaldoors.shop/dolyami_success.php'); // Success URL
define('DOLYAMI_FAIL_URL', 'https://royaldoors.shop/dolyami_fail.php'); // Fail URL
define('DOLYAMI_WEBHOOK_URL', 'https://royaldoors.shop/dolyami_webhook.php'); // Webhook URL
define('DOLYAMI_WEBHOOK_SECRET', 'royaldoors_dolyami_secret_2025'); // Секрет для webhook (любая строка)

/**
 * Получить данные товара для интеграции с Dolyami
 * @param object $shop_item Объект товара
 * @return array Массив данных для интеграции
 */
function getDolyamiItemData($shop_item) {
    return array(
        'name' => $shop_item->name,
        'price' => $shop_item->price, // Dolyami принимает цену в рублях
        'quantity' => 1,
        'article' => isset($shop_item->marking) ? $shop_item->marking : '',
        'item_id' => $shop_item->id
    );
}

/**
 * Получить данные корзины для интеграции с Dolyami
 * @param array $cart_items Массив товаров в корзине
 * @return array Массив данных для интеграции
 */
function getDolyamiCartData($cart_items) {
    $items = array();
    $total_sum = 0;
    
    foreach ($cart_items as $cart_item) {
        $item_data = array(
            'name' => $cart_item->shop_item->name,
            'price' => $cart_item->shop_item->price, // В рублях
            'quantity' => $cart_item->quantity,
            'article' => isset($cart_item->shop_item->marking) ? $cart_item->shop_item->marking : '',
            'item_id' => $cart_item->shop_item->id
        );
        $items[] = $item_data;
        $total_sum += $cart_item->shop_item->price * $cart_item->quantity;
    }
    
    return array(
        'items' => $items,
        'sum' => $total_sum // В рублях
    );
}

/**
 * Генерация JSON строки для виджета Dolyami
 * @param array $data Данные для интеграции
 * @return string JSON строка параметров
 */
function generateDolyamiWidgetData($data) {
    $widget_data = array();
    
    if (isset($data['items']) && is_array($data['items'])) {
        $widget_data['items'] = $data['items'];
    }
    
    if (isset($data['sum'])) {
        $widget_data['sum'] = $data['sum'];
    }
    
    // Добавляем партнерский ID
    $widget_data['partner_id'] = DOLYAMI_PARTNER_ID;
    
    return json_encode($widget_data, JSON_UNESCAPED_UNICODE);
}

/**
 * Рассчитать ежемесячный платеж для рассрочки на 4 месяца
 * @param float $price Цена товара
 * @return float Ежемесячный платеж (сумма / 4)
 */
function calculateDolyamiMonthlyPayment($price) {
    // Dolyami делит на 4 части (4 месяца рассрочки)
    return ceil($price / 4);
}

/**
 * Проверка минимальной суммы для показа виджета Dolyami
 * @param float $amount Сумма заказа
 * @return bool Показывать ли виджет
 */
function shouldShowDolyamiWidget($amount) {
    return $amount >= DOLYAMI_MIN_AMOUNT;
}

/**
 * Получить текст для подзаголовка виджета
 * @param float $price Цена товара
 * @return string Текст подзаголовка
 */
function getDolyamiSubtext($price) {
    $monthly_payment = calculateDolyamiMonthlyPayment($price);
    return 'от ' . number_format($monthly_payment, 0, ',', ' ') . ' ₽ в месяц';
}

/**
 * Создать заявку в Dolyami через API (опционально, для серверной интеграции)
 * @param array $order_data Данные заказа
 * @return array Результат создания заявки
 */
function createDolyamiOrder($order_data) {
    // TODO: Реализовать при необходимости серверной интеграции
    // Использовать API метод Create из документации Dolyami
    
    $api_url = 'https://api.dolyame.ru/v1/orders/create';
    
    $request_data = array(
        'order' => array(
            'id' => $order_data['order_id'],
            'amount' => $order_data['amount'],
            'items' => $order_data['items'],
            'client_info' => $order_data['client_info'],
            'notification_url' => $order_data['notification_url'],
            'success_url' => $order_data['success_url'],
            'fail_url' => $order_data['fail_url']
        )
    );
    
    // Здесь должна быть отправка запроса к API Dolyami
    // С использованием DOLYAMI_API_KEY для авторизации
    
    return array(
        'success' => false,
        'message' => 'API integration not implemented yet'
    );
}
?>

