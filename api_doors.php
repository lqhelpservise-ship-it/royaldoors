<?php
/**
 * API для интеграции с Django системой замеров
 * Возвращает данные о дверях из HostCMS для автозаполнения
 */

// Подключаем HostCMS
require_once 'bootstrap.php';

// Настройки CORS для Django
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: http://31.207.77.225:8000');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Обработка preflight запросов
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    // Получаем параметры запроса
    $article = isset($_GET['article']) ? trim($_GET['article']) : '';
    $type = isset($_GET['type']) ? trim($_GET['type']) : ''; // entrance|interior
    
    if (empty($article)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Параметр article обязателен'
        ], JSON_UNESCAPED_UNICODE);
        exit();
    }
    
    // Создаем объект магазина по ID (ID=1 - основной магазин)
    $oShop = Core_Entity::factory('Shop', 1);
    if (!$oShop) {
        throw new Exception('Магазин не найден');
    }
    
    // Ищем товар по артикулу
    $oShop_Item = Core_Entity::factory('Shop_Item');
    $oShop_Item->queryBuilder()
        ->where('shop_items.shop_id', '=', $oShop->id)
        ->where('shop_items.marking', '=', $article)
        ->where('shop_items.active', '=', 1)
        ->limit(1);
    
    $aShop_Items = $oShop_Item->findAll();
    
    if (empty($aShop_Items)) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'error' => 'Дверь с артикулом "' . $article . '" не найдена'
        ], JSON_UNESCAPED_UNICODE);
        exit();
    }
    
    $oItem = $aShop_Items[0];
    
    // Определяем тип двери по группе товара
    $door_type = 'entrance'; // По умолчанию входная
    $oGroup = $oItem->Shop_Group;
    if ($oGroup) {
        $group_name = strtolower($oGroup->name);
        if (strpos($group_name, 'межкомнатн') !== false) {
            $door_type = 'interior';
        }
    }
    
    // Формируем ответ с базовыми данными
    $response = [
        'success' => true,
        'data' => [
            'article' => $oItem->marking,
            'model' => $oItem->name,
            'price' => number_format($oItem->price, 2, '.', ''),
            'door_type' => $door_type,
            'color_out' => '', // Пока не используем дополнительные свойства
            'color_in' => '', 
            'width' => '',
            'height' => '',
            'description' => strip_tags($oItem->description),
            'image_url' => $oItem->image_large ? 'https://royaldoors.shop' . $oItem->getLargeFileHref() : '',
            'updated_at' => date('Y-m-d H:i:s', strtotime($oItem->datetime))
        ]
    ];
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Ошибка сервера: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>