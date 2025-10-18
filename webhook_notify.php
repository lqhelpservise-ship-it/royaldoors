<?php
/**
 * Webhook для уведомления Django о изменениях в каталоге дверей
 * Вызывается при добавлении/изменении/удалении товаров в HostCMS
 */

// Подключаем HostCMS
require_once 'bootstrap.php';

/**
 * Отправка webhook уведомления в Django
 */
function sendWebhookNotification($event_type, $door_data) {
    // URL Django webhook endpoint (продакшн)
    $django_webhook_url = 'https://royaldoors.shop/zamer/api/hostcms-webhook/';
    
    // Секретный ключ для подписи (должен совпадать с Django настройками)
    $webhook_secret = 'zamer_webhook_secret_2024_royaldoors';
    
    $payload = json_encode([
        'event_type' => $event_type,
        'data' => $door_data,
        'timestamp' => time()
    ], JSON_UNESCAPED_UNICODE);
    
    // Создаем подпись для безопасности
    $signature = 'sha256=' . hash_hmac('sha256', $payload, $webhook_secret);
    
    // Отправляем webhook
    $ch = curl_init($django_webhook_url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'X-HostCMS-Signature: ' . $signature,
        'User-Agent: HostCMS-Webhook/1.0'
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    // Логируем результат
    if ($http_code >= 200 && $http_code < 300) {
        error_log("Webhook sent successfully for {$event_type}: {$door_data['article']}");
    } else {
        error_log("Webhook failed for {$event_type}: {$door_data['article']}, HTTP {$http_code}");
    }
    
    return $http_code >= 200 && $http_code < 300;
}

/**
 * Получение данных двери для webhook
 */
function getDoorDataForWebhook($oItem) {
    // Определяем тип двери по группе
    $door_type = 'entrance'; // по умолчанию
    $oGroup = $oItem->Shop_Group;
    if ($oGroup) {
        $group_path = $oGroup->getGroupPath();
        if (strpos($group_path, 'межкомнатные') !== false || 
            strpos($group_path, '77') !== false) {
            $door_type = 'interior';
        }
    }
    
    // Получаем дополнительные свойства
    $aProperties = [];
    $aShop_Item_Properties = $oItem->Shop_Item_Properties->findAll();
    foreach ($aShop_Item_Properties as $oProperty) {
        $property_name = strtolower($oProperty->Shop_Property->name);
        $aProperties[$property_name] = $oProperty->value;
    }
    
    return [
        'article' => $oItem->marking,
        'model' => $oItem->name,
        'price' => $oItem->price,
        'door_type' => $door_type,
        'color_out' => isset($aProperties['цвет снаружи']) ? $aProperties['цвет снаружи'] : '',
        'color_in' => isset($aProperties['цвет внутри']) ? $aProperties['цвет внутри'] : '',
        'width' => isset($aProperties['ширина']) ? $aProperties['ширина'] : '',
        'height' => isset($aProperties['высота']) ? $aProperties['высота'] : '',
        'description' => strip_tags($oItem->description),
        'image_url' => $oItem->image_large ? 'https://royaldoors.shop' . $oItem->getLargeFileHref() : '',
        'updated_at' => date('Y-m-d H:i:s', strtotime($oItem->datetime))
    ];
}

/**
 * Хук для создания товара
 */
function onShopItemCreate($oItem) {
    // Проверяем что это дверь (артикул соответствует паттерну)
    if (preg_match('/^[LA]\d{6}|[EФШЭ]\d{4}|A\d{6}$/', $oItem->marking)) {
        $door_data = getDoorDataForWebhook($oItem);
        sendWebhookNotification('door_created', $door_data);
    }
}

/**
 * Хук для обновления товара
 */
function onShopItemUpdate($oItem) {
    // Проверяем что это дверь
    if (preg_match('/^[LA]\d{6}|[EФШЭ]\d{4}|A\d{6}$/', $oItem->marking)) {
        $door_data = getDoorDataForWebhook($oItem);
        sendWebhookNotification('door_updated', $door_data);
    }
}

/**
 * Хук для удаления товара
 */
function onShopItemDelete($oItem) {
    // Проверяем что это дверь
    if (preg_match('/^[LA]\d{6}|[EФШЭ]\d{4}|A\d{6}$/', $oItem->marking)) {
        $door_data = ['article' => $oItem->marking];
        sendWebhookNotification('door_deleted', $door_data);
    }
}

// Регистрируем хуки (это зависит от версии HostCMS и может отличаться)
// Обычно хуки регистрируются в модулях или в основном конфиге
// Пример для HostCMS 6+:
if (class_exists('Core_Event')) {
    Core_Event::attach('shop_item.onAfterRedeclaredInsert', 'onShopItemCreate');
    Core_Event::attach('shop_item.onAfterRedeclaredUpdate', 'onShopItemUpdate'); 
    Core_Event::attach('shop_item.onBeforeRedeclaredDelete', 'onShopItemDelete');
}

// Для тестирования webhook'а вручную (можно вызывать через браузер)
if (isset($_GET['test_webhook']) && $_GET['test_webhook'] === 'true') {
    $test_door_data = [
        'article' => 'TEST123',
        'model' => 'Тестовая дверь',
        'price' => '25000',
        'door_type' => 'entrance',
        'color_out' => 'Белый',
        'color_in' => 'Белый',
        'width' => '960',
        'height' => '2050',
        'description' => 'Тестовое описание',
        'image_url' => '',
        'updated_at' => date('Y-m-d H:i:s')
    ];
    
    if (sendWebhookNotification('door_created', $test_door_data)) {
        echo "Тестовый webhook отправлен успешно!";
    } else {
        echo "Ошибка отправки тестового webhook!";
    }
}
?>