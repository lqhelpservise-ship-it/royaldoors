<?php
/**
 * Конфигурация интеграции Т-Банк кредиты и рассрочки
 * Настройте параметры в соответствии с вашими данными из личного кабинета Т-Банка
 */

// ВАЖНО: Замените эти значения на ваши реальные данные из личного кабинета Т-Банка
define('TBANK_SHOP_ID', 'c7f677cb-e14d-4e04-ac56-9fe4972b81c4'); // Ваш реальный SHOP_ID
define('TBANK_SHOWCASE_ID', '48c0c4bd-dac7-452c-b2b9-3c9ea7f40ec2'); // Ваш реальный SHOWCASE_ID

/**
 * Получить данные товара для интеграции с Т-Банк
 * @param object $shop_item Объект товара
 * @return array Массив данных для интеграции
 */
function getTBankItemData($shop_item) {
    return array(
        'name' => $shop_item->name,
        'price' => $shop_item->price * 100, // Т-Банк принимает цену в копейках
        'quantity' => 1
    );
}

/**
 * Получить данные корзины для интеграции с Т-Банк
 * @param array $cart_items Массив товаров в корзине
 * @return array Массив данных для интеграции
 */
function getTBankCartData($cart_items) {
    $items = array();
    $total_sum = 0;
    
    foreach ($cart_items as $cart_item) {
        $item_data = array(
            'name' => $cart_item->shop_item->name,
            'price' => $cart_item->shop_item->price * 100, // В копейках
            'quantity' => $cart_item->quantity
        );
        $items[] = $item_data;
        $total_sum += $cart_item->shop_item->price * $cart_item->quantity;
    }
    
    return array(
        'items' => $items,
        'sum' => $total_sum * 100 // В копейках
    );
}

/**
 * Генерация payment-data строки для кнопки Т-Банка
 * @param array $data Данные для интеграции
 * @return string Закодированная строка параметров
 */
function generateTBankPaymentData($data) {
    $params = array();
    
    if (isset($data['items']) && is_array($data['items'])) {
        foreach ($data['items'] as $index => $item) {
            $params[] = "items.{$index}.name=" . urlencode($item['name']);
            $params[] = "items.{$index}.price=" . $item['price'];
            $params[] = "items.{$index}.quantity=" . $item['quantity'];
        }
    }
    
    if (isset($data['sum'])) {
        $params[] = "sum=" . $data['sum'];
    }
    
    // Добавляем демо-режим для тестирования
    $params[] = "demoFlow=sms";
    $params[] = "promoCode=default";
    
    return implode('&', $params);
}

/**
 * Рассчитать примерный ежемесячный платеж
 * @param float $price Цена товара
 * @param int $months Количество месяцев (по умолчанию 12)
 * @return int Примерный ежемесячный платеж
 */
function calculateMonthlyPayment($price, $months = 12) {
    // Примерная процентная ставка 15% годовых для расчета
    $monthly_rate = 0.15 / 12;
    $monthly_payment = ($price * $monthly_rate * pow(1 + $monthly_rate, $months)) / (pow(1 + $monthly_rate, $months) - 1);
    
    return ceil($monthly_payment);
}
?>