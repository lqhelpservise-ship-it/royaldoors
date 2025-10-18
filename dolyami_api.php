<?php
/**
 * Dolyami API Integration Class
 * Класс для работы с API Dolyami (рассрочка)
 * 
 * Документация API: https://dolyame.ru/api-documentation
 * 
 * @version 1.0
 * @author royaldoors.shop
 */

// Подключаем конфигурацию
require_once 'dolyami_integration.php';

class DolyamiAPI {
    
    /**
     * API URL Dolyami
     */
    private $api_url = 'https://api.dolyame.ru/v1';
    
    /**
     * Partner ID (публичный ключ)
     */
    private $partner_id;
    
    /**
     * API Key (секретный ключ)
     */
    private $api_key;
    
    /**
     * Логгер для записи операций
     */
    private $logger;
    
    /**
     * Конструктор
     */
    public function __construct() {
        $this->partner_id = defined('DOLYAMI_PARTNER_ID') ? DOLYAMI_PARTNER_ID : '';
        $this->api_key = defined('DOLYAMI_API_KEY') ? DOLYAMI_API_KEY : '';
        
        // Подключаем логгер если есть
        if (file_exists(__DIR__ . '/dolyami_logger.php')) {
            require_once __DIR__ . '/dolyami_logger.php';
            $this->logger = new DolyamiLogger();
        }
    }
    
    /**
     * Создание заявки на рассрочку (метод Create)
     * 
     * @param array $order_data Данные заказа
     * @return array Результат создания заявки
     */
    public function createOrder($order_data) {
        $endpoint = '/orders/create';
        
        // Валидация обязательных полей
        if (!isset($order_data['order']['id'])) {
            return $this->error('Не указан ID заказа');
        }
        
        if (!isset($order_data['order']['amount'])) {
            return $this->error('Не указана сумма заказа');
        }
        
        if (!isset($order_data['order']['items']) || empty($order_data['order']['items'])) {
            return $this->error('Не указаны товары в заказе');
        }
        
        // Подготовка данных для API
        $request_data = [
            'order' => [
                'id' => $order_data['order']['id'],
                'amount' => $order_data['order']['amount'], // В рублях
                'items' => $order_data['order']['items'],
                'client_info' => $order_data['order']['client_info'] ?? [],
                'notification_url' => defined('DOLYAMI_WEBHOOK_URL') ? DOLYAMI_WEBHOOK_URL : '',
                'success_url' => $order_data['order']['success_url'] ?? (defined('DOLYAMI_SUCCESS_URL') ? DOLYAMI_SUCCESS_URL : ''),
                'fail_url' => $order_data['order']['fail_url'] ?? (defined('DOLYAMI_FAIL_URL') ? DOLYAMI_FAIL_URL : '')
            ]
        ];
        
        // Отправка запроса к API
        $response = $this->sendRequest($endpoint, 'POST', $request_data);
        
        // Логирование
        $this->log('CREATE_ORDER', [
            'order_id' => $order_data['order']['id'],
            'amount' => $order_data['order']['amount'],
            'response' => $response
        ]);
        
        return $response;
    }
    
    /**
     * Подтверждение заявки (метод Commit)
     * Вызывается после первого платежа клиента
     * 
     * @param string $order_id ID заказа
     * @param float $amount Подтвержденная сумма
     * @param array $items Товары для подтверждения
     * @return array Результат
     */
    public function commitOrder($order_id, $amount, $items = []) {
        $endpoint = '/orders/commit';
        
        $request_data = [
            'order' => [
                'id' => $order_id,
                'amount' => $amount,
                'items' => $items
            ]
        ];
        
        $response = $this->sendRequest($endpoint, 'POST', $request_data);
        
        // Логирование
        $this->log('COMMIT_ORDER', [
            'order_id' => $order_id,
            'amount' => $amount,
            'response' => $response
        ]);
        
        return $response;
    }
    
    /**
     * Отмена заявки (метод Cancel)
     * 
     * @param string $order_id ID заказа
     * @return array Результат
     */
    public function cancelOrder($order_id) {
        $endpoint = '/orders/cancel';
        
        $request_data = [
            'order' => [
                'id' => $order_id
            ]
        ];
        
        $response = $this->sendRequest($endpoint, 'POST', $request_data);
        
        // Логирование
        $this->log('CANCEL_ORDER', [
            'order_id' => $order_id,
            'response' => $response
        ]);
        
        return $response;
    }
    
    /**
     * Возврат средств (метод Refund)
     * 
     * @param string $order_id ID заказа
     * @param float $amount Сумма возврата
     * @param array $items Товары для возврата
     * @return array Результат
     */
    public function refundOrder($order_id, $amount, $items = []) {
        $endpoint = '/orders/refund';
        
        $request_data = [
            'order' => [
                'id' => $order_id,
                'amount' => $amount,
                'items' => $items
            ]
        ];
        
        $response = $this->sendRequest($endpoint, 'POST', $request_data);
        
        // Логирование
        $this->log('REFUND_ORDER', [
            'order_id' => $order_id,
            'amount' => $amount,
            'response' => $response
        ]);
        
        return $response;
    }
    
    /**
     * Корректировка заказа (метод Correction)
     * Используется для изменения суммы заказа
     * 
     * @param string $order_id ID заказа
     * @param float $amount Новая сумма
     * @param array $items Обновленные товары
     * @return array Результат
     */
    public function correctionOrder($order_id, $amount, $items = []) {
        $endpoint = '/orders/correction';
        
        $request_data = [
            'order' => [
                'id' => $order_id,
                'amount' => $amount,
                'items' => $items
            ]
        ];
        
        $response = $this->sendRequest($endpoint, 'POST', $request_data);
        
        // Логирование
        $this->log('CORRECTION_ORDER', [
            'order_id' => $order_id,
            'amount' => $amount,
            'response' => $response
        ]);
        
        return $response;
    }
    
    /**
     * Получение информации о заявке (метод Info)
     * 
     * @param string $order_id ID заказа
     * @return array Результат
     */
    public function getOrderInfo($order_id) {
        $endpoint = '/orders/info';
        
        $request_data = [
            'order' => [
                'id' => $order_id
            ]
        ];
        
        $response = $this->sendRequest($endpoint, 'GET', $request_data);
        
        // Логирование
        $this->log('INFO_ORDER', [
            'order_id' => $order_id,
            'response' => $response
        ]);
        
        return $response;
    }
    
    /**
     * Отправка HTTP запроса к API Dolyami
     * 
     * @param string $endpoint Endpoint API
     * @param string $method Метод HTTP (GET, POST)
     * @param array $data Данные для отправки
     * @return array Ответ от API
     */
    private function sendRequest($endpoint, $method = 'POST', $data = []) {
        $url = $this->api_url . $endpoint;
        
        // Подготовка данных
        $json_data = json_encode($data, JSON_UNESCAPED_UNICODE);
        
        // Создание подписи для авторизации
        $signature = $this->generateSignature($json_data);
        
        // Инициализация cURL
        $ch = curl_init();
        
        // Настройка cURL
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        
        // Заголовки
        $headers = [
            'Content-Type: application/json',
            'X-Dolyame-Signature: ' . $signature,
            'User-Agent: royaldoors.shop/1.0'
        ];
        
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        // Метод и данные
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
        } elseif ($method === 'GET' && !empty($data)) {
            $url .= '?' . http_build_query($data);
            curl_setopt($ch, CURLOPT_URL, $url);
        }
        
        // Выполнение запроса
        $response_body = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($ch);
        
        curl_close($ch);
        
        // Обработка ошибок cURL
        if ($curl_error) {
            return $this->error('cURL Error: ' . $curl_error, [
                'endpoint' => $endpoint,
                'method' => $method
            ]);
        }
        
        // Декодирование ответа
        $response_data = json_decode($response_body, true);
        
        // Проверка HTTP кода
        if ($http_code >= 200 && $http_code < 300) {
            return [
                'success' => true,
                'data' => $response_data,
                'http_code' => $http_code
            ];
        } else {
            return $this->error('API Error (HTTP ' . $http_code . ')', [
                'endpoint' => $endpoint,
                'http_code' => $http_code,
                'response' => $response_data
            ]);
        }
    }
    
    /**
     * Генерация подписи для авторизации
     * 
     * @param string $data JSON данные для подписи
     * @return string HMAC SHA256 подпись
     */
    private function generateSignature($data) {
        if (empty($this->api_key)) {
            return '';
        }
        
        return 'sha256=' . hash_hmac('sha256', $data, $this->api_key);
    }
    
    /**
     * Валидация webhook подписи от Dolyami
     * 
     * @param string $payload Тело webhook запроса
     * @param string $signature Подпись из заголовка
     * @return bool Валидна ли подпись
     */
    public function validateWebhookSignature($payload, $signature) {
        $expected_signature = $this->generateSignature($payload);
        
        return hash_equals($expected_signature, $signature);
    }
    
    /**
     * Логирование операции
     * 
     * @param string $action Действие
     * @param array $data Данные для лога
     */
    private function log($action, $data = []) {
        if ($this->logger) {
            $this->logger->log($action, $data);
        }
    }
    
    /**
     * Формирование ответа с ошибкой
     * 
     * @param string $message Сообщение об ошибке
     * @param array $details Детали ошибки
     * @return array
     */
    private function error($message, $details = []) {
        $error_data = [
            'success' => false,
            'error' => $message,
            'details' => $details
        ];
        
        // Логирование ошибки
        $this->log('ERROR', $error_data);
        
        return $error_data;
    }
    
    /**
     * Форматирование товаров для API Dolyami
     * 
     * @param array $cart_items Товары из корзины HostCMS
     * @return array Форматированные товары
     */
    public function formatItemsForAPI($cart_items) {
        $items = [];
        
        foreach ($cart_items as $cart_item) {
            $items[] = [
                'name' => $cart_item->shop_item->name,
                'price' => $cart_item->shop_item->price, // В рублях
                'quantity' => $cart_item->quantity,
                'article' => isset($cart_item->shop_item->marking) ? $cart_item->shop_item->marking : '',
                'receipt_type' => 'item' // Тип позиции для чека
            ];
        }
        
        return $items;
    }
    
    /**
     * Расчет общей суммы заказа
     * 
     * @param array $items Товары
     * @return float Общая сумма
     */
    public function calculateTotalAmount($items) {
        $total = 0;
        
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return $total;
    }
}

// Пример использования:
/*
$api = new DolyamiAPI();

// Создание заявки
$order_data = [
    'order' => [
        'id' => 'ORDER_12345',
        'amount' => 15000,
        'items' => [
            [
                'name' => 'Дверь входная',
                'price' => 15000,
                'quantity' => 1,
                'article' => 'DOOR-001',
                'receipt_type' => 'item'
            ]
        ],
        'client_info' => [
            'first_name' => 'Иван',
            'last_name' => 'Иванов',
            'phone' => '+79991234567',
            'email' => 'ivan@example.com'
        ],
        'success_url' => 'https://royaldoors.shop/dolyami_success.php',
        'fail_url' => 'https://royaldoors.shop/dolyami_fail.php'
    ]
];

$result = $api->createOrder($order_data);

if ($result['success']) {
    // Заявка создана успешно
    $link = $result['data']['link']; // Ссылка на форму Dolyami
    header('Location: ' . $link);
} else {
    // Ошибка создания заявки
    echo 'Ошибка: ' . $result['error'];
}
*/
?>

