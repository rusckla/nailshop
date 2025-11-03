<?php
class PerformanceTest {
    private static $test_results = [];
    private static $concurrent_users = 0;
    
    public static function runComprehensiveTest($test_scenario) {
        $scenarios = [
            'low_load' => ['users' => 10, 'iterations' => 50],
            'medium_load' => ['users' => 50, 'iterations' => 200],
            'high_load' => ['users' => 100, 'iterations' => 500],
            'stress_test' => ['users' => 200, 'iterations' => 1000]
        ];
        
        $config = $scenarios[$test_scenario];
        echo "🚀 Запуск теста: {$test_scenario} ({$config['users']} пользователей, {$config['iterations']} запросов)\n";
        
        return self::executeLoadTest($config['users'], $config['iterations'], $test_scenario);
    }
    
    private static function executeLoadTest($users, $iterations, $test_name) {
        $start_time = microtime(true);
        $memory_start = memory_get_usage();
        
        $total_requests = $users * $iterations;
        $successful_requests = 0;
        $failed_requests = 0;
        $response_times = [];
        
        for ($user = 0; $user < $users; $user++) {
            for ($i = 0; $i < $iterations; $i++) {
                $request_start = microtime(true);
                
                try {
                    self::simulateUserRequest($user, $i);
                    $successful_requests++;
                } catch (Exception $e) {
                    $failed_requests++;
                }
                
                $response_time = (microtime(true) - $request_start) * 1000;
                $response_times[] = $response_time;
            }
        }
        
        $total_time = (microtime(true) - $start_time) * 1000;
        $memory_used = memory_get_usage() - $memory_start;
        
        // Анализ метрик
        $metrics = self::calculateMetrics($response_times, $total_requests, $successful_requests);
        
        $result = [
            'test_name' => $test_name,
            'environment' => self::getEnvironmentInfo(),
            'load_config' => [
                'users' => $users,
                'iterations' => $iterations,
                'total_requests' => $total_requests
            ],
            'performance' => [
                'total_time_ms' => round($total_time, 2),
                'requests_per_second' => round($total_requests / ($total_time / 1000), 2),
                'success_rate' => round(($successful_requests / $total_requests) * 100, 2),
                'average_response_time' => round($metrics['average'], 2),
                'p95_response_time' => round($metrics['p95'], 2),
                'p99_response_time' => round($metrics['p99'], 2),
                'max_response_time' => round($metrics['max'], 2),
                'min_response_time' => round($metrics['min'], 2)
            ],
            'resource_usage' => [
                'memory_used_bytes' => $memory_used,
                'memory_used_mb' => round($memory_used / 1024 / 1024, 2),
                'peak_memory_bytes' => memory_get_peak_usage(),
                'peak_memory_mb' => round(memory_get_peak_usage() / 1024 / 1024, 2)
            ],
            'database_metrics' => self::getDatabaseMetrics(),
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        self::$test_results[$test_name] = $result;
        return $result;
    }
    
    private static function simulateUserRequest($user_id, $request_id) {
        // Имитация различных сценариев пользователя
        $scenarios = [
            'browse_products' => 40,   // 40% - просмотр товаров
            'user_registration' => 20,  // 20% - регистрация
            'place_order' => 25,        // 25% - оформление заказа
            'search_products' => 15     // 15% - поиск товаров
        ];
        
        $random = rand(1, 100);
        $current_probability = 0;
        
        foreach ($scenarios as $scenario => $probability) {
            $current_probability += $probability;
            if ($random <= $current_probability) {
                self::executeScenario($scenario, $user_id, $request_id);
                break;
            }
        }
    }
    
    private static function executeScenario($scenario, $user_id, $request_id) {
        switch ($scenario) {
            case 'browse_products':
                PerformanceMetrics::startMeasurement("browse_products_{$user_id}_{$request_id}");
                BusinessMetrics::trackPageView('/products');
                // Имитация загрузки каталога товаров
                usleep(rand(50000, 200000)); // 50-200ms
                PerformanceMetrics::endMeasurement("browse_products_{$user_id}_{$request_id}");
                break;
                
            case 'user_registration':
                PerformanceMetrics::startMeasurement("user_registration_{$user_id}_{$request_id}");
                BusinessMetrics::trackUserRegistration(10000 + $user_id * 1000 + $request_id, "user_{$user_id}_{$request_id}@test.com");
                // Имитация сложной операции регистрации
                usleep(rand(100000, 300000)); // 100-300ms
                PerformanceMetrics::endMeasurement("user_registration_{$user_id}_{$request_id}");
                break;
                
            case 'place_order':
                PerformanceMetrics::startMeasurement("place_order_{$user_id}_{$request_id}");
                BusinessMetrics::trackOrderCreation(20000 + $user_id * 1000 + $request_id, 10000 + $user_id, rand(1000, 10000));
                // Имитация обработки заказа
                usleep(rand(150000, 400000)); // 150-400ms
                PerformanceMetrics::endMeasurement("place_order_{$user_id}_{$request_id}");
                break;
                
            case 'search_products':
                PerformanceMetrics::startMeasurement("search_products_{$user_id}_{$request_id}");
                // Имитация поискового запроса
                $query = DatabaseMetrics::startQuery("SELECT * FROM products WHERE name LIKE '%product%' AND price BETWEEN 100 AND 1000");
                usleep(rand(80000, 250000)); // 80-250ms
                DatabaseMetrics::endQuery($query);
                PerformanceMetrics::endMeasurement("search_products_{$user_id}_{$request_id}");
                break;
        }
    }
    
    private static function calculateMetrics($response_times, $total_requests, $successful_requests) {
        sort($response_times);
        
        return [
            'average' => array_sum($response_times) / count($response_times),
            'p95' => $response_times[ceil(count($response_times) * 0.95) - 1],
            'p99' => $response_times[ceil(count($response_times) * 0.99) - 1],
            'max' => max($response_times),
            'min' => min($response_times),
            'failed_requests' => $total_requests - $successful_requests
        ];
    }
    
    private static function getEnvironmentInfo() {
        return [
            'php_version' => PHP_VERSION,
            'php_memory_limit' => ini_get('memory_limit'),
            'php_max_execution_time' => ini_get('max_execution_time'),
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'CLI',
            'operating_system' => PHP_OS,
            'platform' => php_uname(),
            'load_average' => function_exists('sys_getloadavg') ? sys_getloadavg() : [0, 0, 0]
        ];
    }
    
    private static function getDatabaseMetrics() {
        // Получение метрик из системы мониторинга БД
        $db_metrics = DatabaseMetrics::getQueryStats();
        
        return [
            'total_queries' => $db_metrics['total_queries'],
            'avg_query_time' => $db_metrics['avg_time'],
            'slow_queries' => $db_metrics['slow_queries'],
            'query_efficiency' => $db_metrics['total_queries'] > 0 ? 
                round(($db_metrics['total_queries'] - $db_metrics['slow_queries']) / $db_metrics['total_queries'] * 100, 2) : 100
        ];
    }
    
    public static function saveResults($environment) {
        $filename = "test_results/performance_{$environment}_" . date('Y-m-d_H-i-s') . '.json';
        $results = [
            'test_session' => [
                'environment' => $environment,
                'test_date' => date('Y-m-d H:i:s'),
                'total_duration' => round(array_sum(array_column(array_column(self::$test_results, 'performance'), 'total_time_ms')) / 1000, 2)
            ],
            'test_results' => self::$test_results
        ];
        
        file_put_contents($filename, json_encode($results, JSON_PRETTY_PRINT));
        echo "💾 Результаты сохранены в: {$filename}\n";
        
        return $filename;
    }
}
?>