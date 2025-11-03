<?php
class DatabaseMetrics {
    private static $queries = [];
    
    public static function startQuery($sql) {
        $query_id = uniqid();
        self::$queries[$query_id] = [
            'sql' => $sql,
            'start_time' => microtime(true),
            'start_memory' => memory_get_usage()
        ];
        return $query_id;
    }
    
    public static function endQuery($query_id) {
        if (!isset(self::$queries[$query_id])) return;
        
        $end_time = microtime(true);
        $end_memory = memory_get_usage();
        
        self::$queries[$query_id]['execution_time'] = round(($end_time - self::$queries[$query_id]['start_time']) * 1000, 2);
        self::$queries[$query_id]['memory_used'] = $end_memory - self::$queries[$query_id]['start_memory'];
        self::$queries[$query_id]['timestamp'] = date('Y-m-d H:i:s');
        
        // Логируем медленные запросы
        if (self::$queries[$query_id]['execution_time'] > 100) { // > 100ms
            self::logSlowQuery(self::$queries[$query_id]);
        }
        
        return self::$queries[$query_id];
    }
    
    private static function logSlowQuery($query_data) {
        $log_entry = [
            'timestamp' => $query_data['timestamp'],
            'type' => 'slow_query',
            'execution_time' => $query_data['execution_time'],
            'sql' => $query_data['sql'],
            'memory_used' => $query_data['memory_used']
        ];
        
        file_put_contents('logs/slow_queries.log', json_encode($log_entry) . "\n", FILE_APPEND);
    }
    
    public static function getQueryStats() {
        $times = array_column(self::$queries, 'execution_time');
        return [
            'total_queries' => count(self::$queries),
            'avg_time' => count($times) ? round(array_sum($times) / count($times), 2) : 0,
            'max_time' => count($times) ? max($times) : 0,
            'min_time' => count($times) ? min($times) : 0
        ];
    }
}
?>