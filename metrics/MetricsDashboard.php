<?php
require_once 'PerformanceMetrics.php';
require_once 'BusinessMetrics.php';
require_once 'DatabaseMetrics.php';

class MetricsDashboard {
    public static function showDashboard() {
        echo "=== 📊 ПАНЕЛЬ МОНИТОРИНГА NAILSHOP ===\n\n";
        
        // Производительность
        echo "🎯 МЕТРИКИ ПРОИЗВОДИТЕЛЬНОСТИ:\n";
        self::showPerformanceMetrics();
        
        echo "\n💰 БИЗНЕС-МЕТРИКИ:\n";
        self::showBusinessMetrics();
        
        echo "\n🗄️ МЕТРИКИ БАЗЫ ДАННЫХ:\n";
        self::showDatabaseMetrics();
        
        echo "\n📈 СТАТИСТИКА ОШИБОК:\n";
        self::showErrorStats();
    }
    
    private static function showPerformanceMetrics() {
        $performance_logs = [];
        if (file_exists('logs/performance.log')) {
            $lines = file('logs/performance.log', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $performance_logs[] = json_decode($line, true);
            }
        }
        
        if (empty($performance_logs)) {
            echo "   Нет данных о производительности\n";
            return;
        }
        
        $last_log = end($performance_logs);
        echo "   Последние операции:\n";
        foreach ($last_log['metrics'] as $operation => $metrics) {
            echo "   • {$operation}: {$metrics['execution_time']}ms, {$metrics['memory_used']} байт\n";
        }
    }
    
    private static function showBusinessMetrics() {
        $daily_stats = BusinessMetrics::getDailyStats();
        
        echo "   За сегодня:\n";
        echo "   • Регистрации: {$daily_stats['registrations']}\n";
        echo "   • Заказы: {$daily_stats['orders']}\n";
        echo "   • Просмотры: {$daily_stats['page_views']}\n";
        echo "   • Выручка: {$daily_stats['total_revenue']} руб.\n";
        
        // Конверсия
        if ($daily_stats['registrations'] > 0) {
            $conversion = round(($daily_stats['orders'] / $daily_stats['registrations']) * 100, 2);
            echo "   • Конверсия: {$conversion}%\n";
        }
    }
    
    private static function showDatabaseMetrics() {
        $stats = DatabaseMetrics::getQueryStats();
        
        echo "   Статистика запросов:\n";
        echo "   • Всего запросов: {$stats['total_queries']}\n";
        echo "   • Среднее время: {$stats['avg_time']}ms\n";
        echo "   • Максимальное время: {$stats['max_time']}ms\n";
        echo "   • Минимальное время: {$stats['min_time']}ms\n";
        
        // Медленные запросы
        if (file_exists('logs/slow_queries.log')) {
            $slow_queries = file('logs/slow_queries.log', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            echo "   • Медленных запросов: " . count($slow_queries) . "\n";
        }
    }
    
    private static function showErrorStats() {
        $error_counts = [
            'warning' => 0,
            'error' => 0,
            'critical' => 0
        ];
        
        if (file_exists('logs/errors.log')) {
            $lines = file('logs/errors.log', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $error = json_decode($line, true);
                if (isset($error['type'])) {
                    $error_counts[$error['type']] = ($error_counts[$error['type']] ?? 0) + 1;
                }
            }
        }
        
        echo "   Количество ошибок:\n";
        echo "   • Предупреждения: {$error_counts['warning']}\n";
        echo "   • Ошибки: {$error_counts['error']}\n";
        echo "   • Критические: {$error_counts['critical']}\n";
    }
}

// Запуск дашборда
MetricsDashboard::showDashboard();
?>