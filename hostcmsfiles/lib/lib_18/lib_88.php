<?php
/**
 * ========================================
 * LIB88 V2 - ВИДЖЕТ БАННЕРА SWIPER
 * ========================================
 * 
 * Новый виджет для отображения главного баннера
 * с использованием современного Swiper.js
 * 
 * Заменяет старый Slicebox на Swiper
 */

// Проверяем, что мы в HostCMS
if (!defined('CMS_FOLDER')) {
    exit('Access denied');
}

try {
    // Создаем контроллер для информационной системы баннеров
    $oInformationsystem_Controller_Show = new Informationsystem_Controller_Show(
        Core_Entity::factory('Informationsystem', 4) // ID системы баннеров
    );
    
    // Настройки контроллера
    $oInformationsystem_Controller_Show
        ->xsl(Core_Entity::factory('Xsl')->getByName('bannerSwiperV2')) // Новый XSL шаблон
        ->groupsMode('none') // Без группировки
        ->group(FALSE) // Все элементы
        ->itemsProperties(TRUE) // Включая свойства
        ->limit(10) // Максимум 10 баннеров
        ->offset(0) // С начала
        ->cache(TRUE) // Включить кеширование
        ->cacheTime(3600); // Кеш на 1 час
    
    // Фильтр: только активные баннеры
    $oInformationsystem_Controller_Show
        ->addCondition(
            array('where' => array('informationsystem_items.active', '=', 1))
        );
    
    // Сортировка по порядку
    $oInformationsystem_Controller_Show
        ->addCondition(
            array('orderBy' => array('informationsystem_items.sorting', 'ASC'))
        );
    
    // Выводим результат
    $oInformationsystem_Controller_Show->show();
    
} catch (Exception $e) {
    // Логируем ошибку
    Core_Log::instance()->clear()
        ->status(Core_Log::$ERROR)
        ->write('LIB88 V2 ERROR: ' . $e->getMessage());
    
    // В режиме разработки показываем ошибку
    if (defined('DEVELOPER_MODE') && DEVELOPER_MODE) {
        echo '<!-- LIB88 V2 ERROR: ' . htmlspecialchars($e->getMessage()) . ' -->';
    }
    
    // Fallback: показываем заглушку
    echo '<!-- LIB88 V2: Баннер временно недоступен -->';
}
?>
