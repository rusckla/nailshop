<?php
class PerformanceMetrics {
    private static $start_time;
    private static $memory_start;
    private static $metrics = [];
    
    public static function startMeasurement($operation) {
        self::$start_time = microtime(true);
        self::$memory_start = memory_get_usage();
        self::$metrics[$operation] = [
            'start_time' => self::$start_time,
            'start_memory' => self::$memory_start
        ];
    }
    
    public static function endMeasurement($operation) {
        if (!isset(self::$metrics[$operation])) return;
        
        $end_time = microtime(true);
        $end_memory = memory_get_usage();
        
        self::$metrics[$operation]['execution_time'] = round(($end_time - self::$metrics[$operation]['start_time']) * 1000, 2); // ms
        self::$metrics[$operation]['memory_used'] = $end_memory - self::$metrics[$operation]['start_memory'];
        self::$metrics[$operation]['peak_memory'] = memory_get_peak_usage();
        self::$metrics[$operation]['timestamp'] = date('Y-m-d H:i:s');
    }
    
    public static function logError($error_type, $message, $file = '', $line = '') {
        $error_log = [
            'timestamp' => date('Y-m-d H:i:s'),
            'type' => $error_type,
            'message' => $message,
            'file' => $file,
            'line' => $line,
            'url' => $_SERVER['REQUEST_URI'] ?? ''
        ];
        
        file_put_contents('logs/errors.log', json_encode($error_log) . "\n", FILE_APPEND);
    }
    
    public static function getMetrics() {
        return self::$metrics;
    }
    
    public static function saveMetrics() {
        $log_entry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'metrics' => self::$metrics,
            'total_requests' => count(self::$metrics)
        ];
        
        file_put_contents('logs/performance.log', json_encode($log_entry) . "\n", FILE_APPEND);
    }
}
?>