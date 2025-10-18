<?php
/**
 * Dolyami Checkout Handler
 * Обработчик оформления заказа через Dolyami
 * 
 * Этот файл вызывается при клике на кнопку Dolyami
 * Создает заявку через API и перенаправляет клиента на форму Dolyami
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

// Логируем начало обработки
$logger->info('Checkout: Начало оформления заказа через Dolyami', [
    'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
]);

// Проверяем метод запроса
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $logger->error('Checkout: Неверный метод запроса', [
        'method' => $_SERVER['REQUEST_METHOD']
    ]);
    
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Получаем данные из POST
$cart_data = $_POST['cart_data'] ?? null;
$customer_data = $_POST['customer_data'] ?? null;

// Или получаем из JSON body
if (!$cart_data || !$customer_data) {
    $json_input = file_get_contents('php://input');
    $post_data = json_decode($json_input, true);
    
    if ($post_data) {
        $cart_data = $post_data['cart_data'] ?? null;
        $customer_data = $post_data['customer_data'] ?? null;
    }
}

// Валидация данных
if (!$cart_data || !$customer_data) {
    $logger->error('Checkout: Отсутствуют данные корзины или клиента');
    
    http_response_code(400);
    echo json_encode(['error' => 'Missing cart or customer data']);
    exit;
}

// Получаем текущий магазин
$oShop = Core_Entity::factory('Shop', 1);

// Создаем заказ в HostCMS
$oShop_Order = Core_Entity::factory('Shop_Order');
$oShop_Order->shop_id = $oShop->id;

// Заполняем данные клиента
$oShop_Order->name = $customer_data['name'] ?? '';
$oShop_Order->surname = $customer_data['surname'] ?? '';
$oShop_Order->patronymic = $customer_data['patronymic'] ?? '';
$oShop_Order->email = $customer_data['email'] ?? '';
$oShop_Order->phone = $customer_data['phone'] ?? '';
$oShop_Order->address = $customer_data['address'] ?? '';

// Устанавливаем источник оплаты
$oShop_Order->company = 'Dolyami';

// Устанавливаем статус "Новый" или "Dolyami - Ожидание"
$oShop_Order_Status = Core_Entity::factory('Shop_Order_Status')->getByName('Dolyami - Ожидание');
if (!$oShop_Order_Status) {
    $oShop_Order_Status = Core_Entity::factory('Shop_Order_Status')->getByName('Новый');
}

if ($oShop_Order_Status) {
    $oShop_Order->shop_order_status_id = $oShop_Order_Status->id;
}

// Создаем GUID для заказа (для связи с Dolyami)
$oShop_Order->guid = Core_Guid::get();

// Сохраняем заказ
$oShop_Order->save();

$logger->info('Checkout: Заказ создан в HostCMS', [
    'order_id' => $oShop_Order->id,
    'guid' => $oShop_Order->guid
]);

// Добавляем товары в заказ
$items_for_api = [];
$total_amount = 0;

foreach ($cart_data['items'] as $item) {
    // Создаем товар заказа
    $oShop_Order_Item = Core_Entity::factory('Shop_Order_Item');
    $oShop_Order_Item->shop_order_id = $oShop_Order->id;
    
    // Получаем товар из магазина
    $oShop_Item = Core_Entity::factory('Shop_Item')->find($item['item_id']);
    
    if ($oShop_Item) {
        $oShop_Order_Item->shop_item_id = $oShop_Item->id;
        $oShop_Order_Item->name = $oShop_Item->name;
        $oShop_Order_Item->marking = $oShop_Item->marking;
        $oShop_Order_Item->price = $oShop_Item->price;
        $oShop_Order_Item->quantity = $item['quantity'];
        $oShop_Order_Item->save();
        
        // Добавляем в массив для API
        $items_for_api[] = [
            'name' => $oShop_Item->name,
            'price' => $oShop_Item->price,
            'quantity' => $item['quantity'],
            'article' => $oShop_Item->marking ?: '',
            'receipt_type' => 'item'
        ];
        
        $total_amount += $oShop_Item->price * $item['quantity'];
    }
}

// Обновляем сумму заказа
$oShop_Order->setAmount($total_amount);
$oShop_Order->save();

$logger->info('Checkout: Товары добавлены в заказ', [
    'order_id' => $oShop_Order->id,
    'items_count' => count($items_for_api),
    'total_amount' => $total_amount
]);

// Проверяем минимальную сумму
if ($total_amount < DOLYAMI_MIN_AMOUNT) {
    $logger->error('Checkout: Сумма заказа меньше минимальной', [
        'amount' => $total_amount,
        'min_amount' => DOLYAMI_MIN_AMOUNT
    ]);
    
    http_response_code(400);
    echo json_encode([
        'error' => 'Amount is less than minimum',
        'min_amount' => DOLYAMI_MIN_AMOUNT
    ]);
    exit;
}

// Подготавливаем данные для API Dolyami
$order_data = [
    'order' => [
        'id' => $oShop_Order->guid, // Используем GUID
        'amount' => $total_amount,
        'items' => $items_for_api,
        'client_info' => [
            'first_name' => $customer_data['name'] ?? '',
            'last_name' => $customer_data['surname'] ?? '',
            'phone' => $customer_data['phone'] ?? '',
            'email' => $customer_data['email'] ?? ''
        ],
        'success_url' => defined('DOLYAMI_SUCCESS_URL') ? DOLYAMI_SUCCESS_URL . '?order_id=' . $oShop_Order->id : '',
        'fail_url' => defined('DOLYAMI_FAIL_URL') ? DOLYAMI_FAIL_URL . '?order_id=' . $oShop_Order->id : ''
    ]
];

// Создаем заявку через API Dolyami
$logger->info('Checkout: Отправка запроса к API Dolyami', [
    'order_id' => $oShop_Order->id
]);

$result = $api->createOrder($order_data);

if ($result['success']) {
    // Заявка создана успешно
    $dolyami_link = $result['data']['link'] ?? null;
    
    if ($dolyami_link) {
        $logger->info('Checkout: Заявка создана успешно', [
            'order_id' => $oShop_Order->id,
            'dolyami_link' => $dolyami_link
        ]);
        
        // Добавляем комментарий к заказу
        $oShop_Order->addSystemOrderChangeStatusComment(
            'Создана заявка Dolyami. Ожидание оплаты.'
        );
        $oShop_Order->save();
        
        // Возвращаем ссылку на форму Dolyami
        echo json_encode([
            'success' => true,
            'redirect_url' => $dolyami_link,
            'order_id' => $oShop_Order->id
        ]);
    } else {
        $logger->error('Checkout: API вернул успех, но нет ссылки', [
            'order_id' => $oShop_Order->id,
            'response' => $result
        ]);
        
        http_response_code(500);
        echo json_encode([
            'error' => 'No redirect link in response',
            'details' => $result
        ]);
    }
} else {
    // Ошибка создания заявки
    $logger->error('Checkout: Ошибка создания заявки', [
        'order_id' => $oShop_Order->id,
        'error' => $result['error'],
        'details' => $result['details'] ?? []
    ]);
    
    // Обновляем статус заказа на "Ошибка"
    $oShop_Order->addSystemOrderChangeStatusComment(
        'Ошибка создания заявки Dolyami: ' . $result['error']
    );
    $oShop_Order->save();
    
    http_response_code(500);
    echo json_encode([
        'error' => 'Failed to create Dolyami order',
        'message' => $result['error'],
        'details' => $result['details'] ?? []
    ]);
}

exit;

/**
 * Альтернативный вариант: Использование существующей корзины
 * Если вызывается напрямую из корзины без передачи данных
 */
if (isset($_GET['use_current_cart']) && $_GET['use_current_cart'] == '1') {
    
    // Получаем текущую корзину
    $oShop = Core_Entity::factory('Shop', 1);
    
    $Shop_Cart_Controller = new Shop_Cart_Controller($oShop);
    $aShop_Cart = $Shop_Cart_Controller->getAll();
    
    if (empty($aShop_Cart)) {
        $logger->error('Checkout: Корзина пуста');
        
        http_response_code(400);
        echo json_encode(['error' => 'Cart is empty']);
        exit;
    }
    
    // Собираем данные корзины
    $cart_items = [];
    $total = 0;
    
    foreach ($aShop_Cart as $oShop_Cart) {
        if ($oShop_Cart->postpone == 0) {
            $cart_items[] = [
                'item_id' => $oShop_Cart->shop_item_id,
                'quantity' => $oShop_Cart->quantity
            ];
            
            $total += $oShop_Cart->shop_item->price * $oShop_Cart->quantity;
        }
    }
    
    // Получаем данные клиента из сессии или формы
    $customer_data = [
        'name' => $_SESSION['customer_name'] ?? '',
        'surname' => $_SESSION['customer_surname'] ?? '',
        'phone' => $_SESSION['customer_phone'] ?? '',
        'email' => $_SESSION['customer_email'] ?? ''
    ];
    
    // Далее обработка аналогична выше...
}
?>

