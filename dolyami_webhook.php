<?php
/**
 * Dolyami Webhook Handler
 * Обработчик webhook уведомлений от Dolyami
 * 
 * URL для настройки в ЛК Dolyami: https://royaldoors.shop/dolyami_webhook.php
 * 
 * @version 1.0
 * @author royaldoors.shop
 */

// Подключаем HostCMS
require_once 'bootstrap.php';

// Подключаем API и логгер
require_once 'dolyami_api.php';
require_once 'dolyami_logger.php';

// Создаем экземпляры
$api = new DolyamiAPI();
$logger = new DolyamiLogger();

// Логируем начало обработки webhook
$logger->info('Webhook: Получен запрос', [
    'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
]);

// Получаем тело запроса
$payload = file_get_contents('php://input');

// Получаем подпись из заголовка
$signature = $_SERVER['HTTP_X_DOLYAME_SIGNATURE'] ?? '';

// Логируем сырые данные
$logger->debug('Webhook: Сырые данные', [
    'payload' => $payload,
    'signature' => $signature
]);

// Валидация подписи
$signature_valid = $api->validateWebhookSignature($payload, $signature);

if (!$signature_valid) {
    $logger->error('Webhook: Невалидная подпись', [
        'signature' => $signature,
        'payload' => $payload
    ]);
    
    http_response_code(403);
    echo json_encode(['error' => 'Invalid signature']);
    exit;
}

// Декодируем JSON данные
$webhook_data = json_decode($payload, true);

if (!$webhook_data) {
    $logger->error('Webhook: Невалидный JSON', [
        'payload' => $payload
    ]);
    
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
    exit;
}

// Логируем webhook
$logger->logWebhook($webhook_data, $signature, $signature_valid);

// Извлекаем данные события
$event = $webhook_data['event'] ?? null;
$order_id = $webhook_data['order']['id'] ?? null;
$amount = $webhook_data['order']['amount'] ?? 0;
$status = $webhook_data['order']['status'] ?? '';

if (!$event || !$order_id) {
    $logger->error('Webhook: Отсутствуют обязательные поля', [
        'webhook_data' => $webhook_data
    ]);
    
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields']);
    exit;
}

$logger->info('Webhook: Обработка события', [
    'event' => $event,
    'order_id' => $order_id,
    'status' => $status,
    'amount' => $amount
]);

// Находим заказ в HostCMS по ID
$oShop = Core_Entity::factory('Shop', 1);
$oShop_Order = $oShop->Shop_Orders->getByGuid($order_id);

if (!$oShop_Order) {
    // Пытаемся найти по другим критериям
    $oShop_Order = $oShop->Shop_Orders->getById($order_id);
}

if (!$oShop_Order) {
    $logger->warning('Webhook: Заказ не найден в HostCMS', [
        'order_id' => $order_id
    ]);
    
    // Возвращаем успех чтобы Dolyami не повторял запрос
    http_response_code(200);
    echo json_encode(['status' => 'order_not_found']);
    exit;
}

// Обработка события в зависимости от типа
$result = processWebhookEvent($event, $oShop_Order, $webhook_data, $api, $logger);

// Возвращаем ответ
http_response_code($result['http_code']);
echo json_encode($result['response']);

exit;

/**
 * Обработка события webhook
 * 
 * @param string $event Тип события
 * @param object $oShop_Order Объект заказа HostCMS
 * @param array $webhook_data Данные webhook
 * @param DolyamiAPI $api API класс
 * @param DolyamiLogger $logger Логгер
 * @return array Результат обработки
 */
function processWebhookEvent($event, $oShop_Order, $webhook_data, $api, $logger) {
    
    switch ($event) {
        
        case 'approved':
            // Заявка одобрена - клиент прошел скоринг
            return handleApproved($oShop_Order, $webhook_data, $logger);
        
        case 'rejected':
            // Заявка отклонена - клиент не прошел скоринг
            return handleRejected($oShop_Order, $webhook_data, $logger);
        
        case 'committed':
            // Заявка подтверждена - клиент внес первый платеж
            return handleCommitted($oShop_Order, $webhook_data, $logger);
        
        case 'completed':
            // Покупка завершена - все платежи внесены
            return handleCompleted($oShop_Order, $webhook_data, $logger);
        
        case 'canceled':
            // Заявка отменена
            return handleCanceled($oShop_Order, $webhook_data, $logger);
        
        case 'wait_for_commit':
            // Ожидание подтверждения от мерчанта
            return handleWaitForCommit($oShop_Order, $webhook_data, $api, $logger);
        
        default:
            $logger->warning('Webhook: Неизвестный тип события', [
                'event' => $event,
                'order_id' => $oShop_Order->id
            ]);
            
            return [
                'http_code' => 200,
                'response' => ['status' => 'unknown_event']
            ];
    }
}

/**
 * Обработка события "approved" - заявка одобрена
 */
function handleApproved($oShop_Order, $webhook_data, $logger) {
    $logger->info('Webhook: Заявка одобрена', [
        'order_id' => $oShop_Order->id
    ]);
    
    // Обновляем статус заказа на "Одобрен"
    // Можно создать отдельный статус "Dolyami - Одобрен" в HostCMS
    $oShop_Order_Status = Core_Entity::factory('Shop_Order_Status')->getByName('Dolyami - Одобрен');
    
    if ($oShop_Order_Status) {
        $oShop_Order->shop_order_status_id = $oShop_Order_Status->id;
    }
    
    // Добавляем комментарий
    $oShop_Order->addSystemOrderChangeStatusComment(
        'Заявка Dolyami одобрена (approved)'
    );
    
    $oShop_Order->save();
    
    return [
        'http_code' => 200,
        'response' => ['status' => 'processed']
    ];
}

/**
 * Обработка события "rejected" - заявка отклонена
 */
function handleRejected($oShop_Order, $webhook_data, $logger) {
    $logger->info('Webhook: Заявка отклонена', [
        'order_id' => $oShop_Order->id
    ]);
    
    // Обновляем статус на "Отклонен"
    $oShop_Order_Status = Core_Entity::factory('Shop_Order_Status')->getByName('Dolyami - Отклонен');
    
    if ($oShop_Order_Status) {
        $oShop_Order->shop_order_status_id = $oShop_Order_Status->id;
    }
    
    $oShop_Order->addSystemOrderChangeStatusComment(
        'Заявка Dolyami отклонена (rejected)'
    );
    
    $oShop_Order->save();
    
    return [
        'http_code' => 200,
        'response' => ['status' => 'processed']
    ];
}

/**
 * Обработка события "committed" - заявка подтверждена, первый платеж внесен
 */
function handleCommitted($oShop_Order, $webhook_data, $logger) {
    $logger->info('Webhook: Заявка подтверждена (первый платеж)', [
        'order_id' => $oShop_Order->id
    ]);
    
    // Обновляем статус на "Оплачен"
    $oShop_Order_Status = Core_Entity::factory('Shop_Order_Status')->getByName('Оплачен');
    
    if ($oShop_Order_Status) {
        $oShop_Order->shop_order_status_id = $oShop_Order_Status->id;
        $oShop_Order->paid = 1; // Помечаем как оплаченный
    }
    
    $oShop_Order->addSystemOrderChangeStatusComment(
        'Заявка Dolyami подтверждена, первый платеж внесен (committed)'
    );
    
    $oShop_Order->save();
    
    return [
        'http_code' => 200,
        'response' => ['status' => 'processed']
    ];
}

/**
 * Обработка события "completed" - все платежи внесены
 */
function handleCompleted($oShop_Order, $webhook_data, $logger) {
    $logger->info('Webhook: Все платежи внесены', [
        'order_id' => $oShop_Order->id
    ]);
    
    // Обновляем статус на "Завершен"
    $oShop_Order_Status = Core_Entity::factory('Shop_Order_Status')->getByName('Выполнен');
    
    if ($oShop_Order_Status) {
        $oShop_Order->shop_order_status_id = $oShop_Order_Status->id;
    }
    
    $oShop_Order->addSystemOrderChangeStatusComment(
        'Все платежи Dolyami внесены (completed)'
    );
    
    $oShop_Order->save();
    
    return [
        'http_code' => 200,
        'response' => ['status' => 'processed']
    ];
}

/**
 * Обработка события "canceled" - заявка отменена
 */
function handleCanceled($oShop_Order, $webhook_data, $logger) {
    $logger->info('Webhook: Заявка отменена', [
        'order_id' => $oShop_Order->id
    ]);
    
    // Обновляем статус на "Отменен"
    $oShop_Order_Status = Core_Entity::factory('Shop_Order_Status')->getByName('Отменен');
    
    if ($oShop_Order_Status) {
        $oShop_Order->shop_order_status_id = $oShop_Order_Status->id;
        $oShop_Order->canceled = 1;
    }
    
    $oShop_Order->addSystemOrderChangeStatusComment(
        'Заявка Dolyami отменена (canceled)'
    );
    
    $oShop_Order->save();
    
    return [
        'http_code' => 200,
        'response' => ['status' => 'processed']
    ];
}

/**
 * Обработка события "wait_for_commit" - ожидание подтверждения от мерчанта
 * Необходимо вызвать API метод Commit
 */
function handleWaitForCommit($oShop_Order, $webhook_data, $api, $logger) {
    $logger->info('Webhook: Ожидание подтверждения, вызываем Commit', [
        'order_id' => $oShop_Order->id
    ]);
    
    // Получаем данные заказа
    $order_id = $oShop_Order->guid ?: $oShop_Order->id;
    $amount = $webhook_data['order']['amount'] ?? $oShop_Order->getAmount();
    
    // Получаем товары заказа
    $items = [];
    $aShop_Order_Items = $oShop_Order->Shop_Order_Items->findAll();
    
    foreach ($aShop_Order_Items as $oShop_Order_Item) {
        $items[] = [
            'name' => $oShop_Order_Item->name,
            'price' => $oShop_Order_Item->price,
            'quantity' => $oShop_Order_Item->quantity,
            'receipt_type' => 'item'
        ];
    }
    
    // Вызываем API метод Commit
    $commit_result = $api->commitOrder($order_id, $amount, $items);
    
    if ($commit_result['success']) {
        $logger->info('Webhook: Commit успешно выполнен', [
            'order_id' => $oShop_Order->id
        ]);
        
        // Обновляем статус
        $oShop_Order->addSystemOrderChangeStatusComment(
            'Заявка Dolyami подтверждена автоматически (Commit)'
        );
        
        $oShop_Order->save();
        
        return [
            'http_code' => 200,
            'response' => ['status' => 'committed']
        ];
    } else {
        $logger->error('Webhook: Ошибка выполнения Commit', [
            'order_id' => $oShop_Order->id,
            'error' => $commit_result['error']
        ]);
        
        return [
            'http_code' => 500,
            'response' => ['error' => 'Commit failed']
        ];
    }
}

/**
 * Создание статусов заказов для Dolyami (если их нет)
 * Вызвать один раз вручную через /dolyami_webhook.php?create_statuses=1
 */
if (isset($_GET['create_statuses']) && $_GET['create_statuses'] == '1') {
    $oShop = Core_Entity::factory('Shop', 1);
    
    $statuses = [
        'Dolyami - Одобрен' => '#00AA00',
        'Dolyami - Отклонен' => '#FF0000',
        'Dolyami - Ожидание' => '#FFA500'
    ];
    
    foreach ($statuses as $name => $color) {
        $oStatus = $oShop->Shop_Order_Statuses->getByName($name);
        
        if (!$oStatus) {
            $oStatus = Core_Entity::factory('Shop_Order_Status');
            $oStatus->shop_id = $oShop->id;
            $oStatus->name = $name;
            $oStatus->color = $color;
            $oStatus->save();
            
            echo "Статус '{$name}' создан<br>";
        } else {
            echo "Статус '{$name}' уже существует<br>";
        }
    }
    
    echo "Создание статусов завершено!";
    exit;
}
?>

