<?php
/**
 * Dolyami Logger Class
 * Класс для логирования всех операций с Dolyami API
 * 
 * @version 1.0
 * @author royaldoors.shop
 */

class DolyamiLogger {
    
    /**
     * Путь к файлу логов
     */
    private $log_file;
    
    /**
     * Максимальный размер лог файла (в байтах)
     * 10 MB по умолчанию
     */
    private $max_file_size = 10485760;
    
    /**
     * Включено ли логирование
     */
    private $enabled = true;
    
    /**
     * Уровень логирования
     * debug, info, warning, error
     */
    private $log_level = 'info';
    
    /**
     * Конструктор
     * 
     * @param string $log_file_path Путь к файлу логов
     */
    public function __construct($log_file_path = null) {
        if ($log_file_path) {
            $this->log_file = $log_file_path;
        } else {
            // Путь по умолчанию
            $this->log_file = __DIR__ . '/hostcmsfiles/logs/dolyami.log';
        }
        
        // Создаем директорию если не существует
        $log_dir = dirname($this->log_file);
        if (!is_dir($log_dir)) {
            mkdir($log_dir, 0755, true);
        }
        
        // Проверяем размер файла и ротация если нужно
        $this->rotateLogIfNeeded();
    }
    
    /**
     * Логирование операции
     * 
     * @param string $action Действие (CREATE_ORDER, WEBHOOK_RECEIVED, и т.д.)
     * @param array $data Данные для логирования
     * @param string $level Уровень лога (debug, info, warning, error)
     */
    public function log($action, $data = [], $level = 'info') {
        if (!$this->enabled) {
            return;
        }
        
        // Проверяем уровень логирования
        if (!$this->shouldLog($level)) {
            return;
        }
        
        // Формируем запись лога
        $log_entry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'level' => strtoupper($level),
            'action' => $action,
            'data' => $data,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'CLI',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'CLI'
        ];
        
        // Форматируем в строку
        $log_line = $this->formatLogEntry($log_entry);
        
        // Записываем в файл
        $this->writeToFile($log_line);
    }
    
    /**
     * Логирование ошибки
     * 
     * @param string $message Сообщение об ошибке
     * @param array $context Контекст ошибки
     */
    public function error($message, $context = []) {
        $this->log('ERROR', [
            'message' => $message,
            'context' => $context
        ], 'error');
    }
    
    /**
     * Логирование предупреждения
     * 
     * @param string $message Сообщение
     * @param array $context Контекст
     */
    public function warning($message, $context = []) {
        $this->log('WARNING', [
            'message' => $message,
            'context' => $context
        ], 'warning');
    }
    
    /**
     * Логирование информационного сообщения
     * 
     * @param string $message Сообщение
     * @param array $context Контекст
     */
    public function info($message, $context = []) {
        $this->log('INFO', [
            'message' => $message,
            'context' => $context
        ], 'info');
    }
    
    /**
     * Логирование отладочной информации
     * 
     * @param string $message Сообщение
     * @param array $context Контекст
     */
    public function debug($message, $context = []) {
        $this->log('DEBUG', [
            'message' => $message,
            'context' => $context
        ], 'debug');
    }
    
    /**
     * Логирование HTTP запроса к API
     * 
     * @param string $url URL запроса
     * @param string $method Метод (GET, POST)
     * @param array $request_data Данные запроса
     * @param array $response_data Ответ
     * @param int $http_code HTTP код ответа
     */
    public function logRequest($url, $method, $request_data, $response_data, $http_code) {
        $this->log('API_REQUEST', [
            'url' => $url,
            'method' => $method,
            'request' => $request_data,
            'response' => $response_data,
            'http_code' => $http_code
        ]);
    }
    
    /**
     * Логирование webhook уведомления
     * 
     * @param array $webhook_data Данные webhook
     * @param string $signature Подпись webhook
     * @param bool $signature_valid Валидна ли подпись
     */
    public function logWebhook($webhook_data, $signature, $signature_valid) {
        $this->log('WEBHOOK_RECEIVED', [
            'webhook_data' => $webhook_data,
            'signature' => $signature,
            'signature_valid' => $signature_valid ? 'YES' : 'NO'
        ]);
    }
    
    /**
     * Логирование создания заказа
     * 
     * @param string $order_id ID заказа
     * @param float $amount Сумма
     * @param array $result Результат создания
     */
    public function logOrderCreated($order_id, $amount, $result) {
        $this->log('ORDER_CREATED', [
            'order_id' => $order_id,
            'amount' => $amount,
            'success' => $result['success'] ?? false,
            'link' => $result['data']['link'] ?? null
        ]);
    }
    
    /**
     * Проверка, нужно ли логировать сообщение с данным уровнем
     * 
     * @param string $level Уровень сообщения
     * @return bool
     */
    private function shouldLog($level) {
        $levels = ['debug' => 0, 'info' => 1, 'warning' => 2, 'error' => 3];
        
        $current_level = $levels[$this->log_level] ?? 1;
        $message_level = $levels[$level] ?? 1;
        
        return $message_level >= $current_level;
    }
    
    /**
     * Форматирование записи лога в строку
     * 
     * @param array $log_entry Запись лога
     * @return string Форматированная строка
     */
    private function formatLogEntry($log_entry) {
        // Простой формат: [timestamp] LEVEL ACTION: данные
        $formatted = sprintf(
            "[%s] %s %s: %s\n",
            $log_entry['timestamp'],
            $log_entry['level'],
            $log_entry['action'],
            json_encode($log_entry['data'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );
        
        return $formatted;
    }
    
    /**
     * Запись в файл
     * 
     * @param string $content Содержимое для записи
     */
    private function writeToFile($content) {
        try {
            file_put_contents($this->log_file, $content, FILE_APPEND | LOCK_EX);
        } catch (Exception $e) {
            // Не можем записать в лог - молча игнорируем
            // чтобы не прерывать работу приложения
        }
    }
    
    /**
     * Ротация лог файла если превышен размер
     */
    private function rotateLogIfNeeded() {
        if (!file_exists($this->log_file)) {
            return;
        }
        
        $file_size = filesize($this->log_file);
        
        if ($file_size > $this->max_file_size) {
            // Переименовываем старый лог
            $backup_file = $this->log_file . '.' . date('Y-m-d-His') . '.bak';
            rename($this->log_file, $backup_file);
            
            // Удаляем старые бэкапы (оставляем только последние 5)
            $this->cleanupOldBackups();
        }
    }
    
    /**
     * Удаление старых бэкапов лог файлов
     */
    private function cleanupOldBackups() {
        $log_dir = dirname($this->log_file);
        $log_basename = basename($this->log_file);
        
        $backups = glob($log_dir . '/' . $log_basename . '.*.bak');
        
        // Сортируем по времени создания
        usort($backups, function($a, $b) {
            return filemtime($b) - filemtime($a);
        });
        
        // Удаляем старые (оставляем только 5 последних)
        $backups_to_delete = array_slice($backups, 5);
        
        foreach ($backups_to_delete as $backup_file) {
            unlink($backup_file);
        }
    }
    
    /**
     * Получение последних записей из лога
     * 
     * @param int $lines_count Количество строк
     * @return string Последние записи
     */
    public function getLastLogs($lines_count = 100) {
        if (!file_exists($this->log_file)) {
            return 'Лог файл пуст';
        }
        
        $lines = file($this->log_file);
        $last_lines = array_slice($lines, -$lines_count);
        
        return implode('', $last_lines);
    }
    
    /**
     * Очистка лог файла
     */
    public function clearLogs() {
        if (file_exists($this->log_file)) {
            unlink($this->log_file);
        }
    }
    
    /**
     * Включение/выключение логирования
     * 
     * @param bool $enabled
     */
    public function setEnabled($enabled) {
        $this->enabled = $enabled;
    }
    
    /**
     * Установка уровня логирования
     * 
     * @param string $level debug, info, warning, error
     */
    public function setLogLevel($level) {
        $valid_levels = ['debug', 'info', 'warning', 'error'];
        
        if (in_array($level, $valid_levels)) {
            $this->log_level = $level;
        }
    }
    
    /**
     * Установка максимального размера файла лога
     * 
     * @param int $size_in_bytes Размер в байтах
     */
    public function setMaxFileSize($size_in_bytes) {
        $this->max_file_size = $size_in_bytes;
    }
}

// Пример использования:
/*
$logger = new DolyamiLogger();

// Простое логирование
$logger->log('TEST_ACTION', ['key' => 'value']);

// Логирование ошибки
$logger->error('Ошибка создания заявки', ['order_id' => '123']);

// Логирование API запроса
$logger->logRequest(
    'https://api.dolyame.ru/v1/orders/create',
    'POST',
    ['order' => ['id' => '123']],
    ['success' => true],
    200
);

// Логирование webhook
$logger->logWebhook(
    ['event' => 'approved', 'order_id' => '123'],
    'sha256=abc123',
    true
);

// Получение последних логов
echo $logger->getLastLogs(50);
*/
?>

