<?php
class TestOrchestrator {
    public static function runFullTestSuite($environment) {
        echo "🎯 ЗАПУСК ПОЛНОГО ТЕСТОВОГО НАБОРА - {$environment}\n";
        echo "=========================================\n\n";
        
        $test_scenarios = ['low_load', 'medium_load', 'high_load', 'stress_test'];
        $all_results = [];
        
        foreach ($test_scenarios as $scenario) {
            echo "\n🔹 Выполнение сценария: {$scenario}\n";
            echo "-----------------------------------------\n";
            
            $result = PerformanceTest::runComprehensiveTest($scenario);
            $all_results[$scenario] = $result;
            
            // Вывод промежуточных результатов
            self::displayScenarioResults($result);
            
            // Пауза между тестами
            if ($scenario !== 'stress_test') {
                sleep(10); // 10 секунд для стабилизации системы
            }
        }
        
        // Сохранение consolidated результатов
        $results_file = PerformanceTest::saveResults($environment);
        
        // Генерация отчета
        self::generateEnvironmentReport($all_results, $environment);
        
        return $results_file;
    }
    
    private static function displayScenarioResults($result) {
        $perf = $result['performance'];
        $resources = $result['resource_usage'];
        
        echo "📊 Результаты сценария:\n";
        echo "   • Время выполнения: {$perf['total_time_ms']}ms\n";
        echo "   • Запросов в секунду: {$perf['requests_per_second']}\n";
        echo "   • Успешных запросов: {$perf['success_rate']}%\n";
        echo "   • Среднее время ответа: {$perf['average_response_time']}ms\n";
        echo "   • P95 время ответа: {$perf['p95_response_time']}ms\n";
        echo "   • Использовано памяти: {$resources['memory_used_mb']}MB\n";
        echo "   • Пиковая память: {$resources['peak_memory_mb']}MB\n";
    }
    
    private static function generateEnvironmentReport($results, $environment) {
        echo "\n📈 ОТЧЕТ ПО СРЕДЕ: {$environment}\n";
        echo "=========================================\n";
        
        $headers = ["Метрика", "Низкая", "Средняя", "Высокая", "Стресс"];
        $data = [
            ["RPS", 
             $results['low_load']['performance']['requests_per_second'],
             $results['medium_load']['performance']['requests_per_second'],
             $results['high_load']['performance']['requests_per_second'],
             $results['stress_test']['performance']['requests_per_second']],
             
            ["Среднее время (ms)",
             $results['low_load']['performance']['average_response_time'],
             $results['medium_load']['performance']['average_response_time'],
             $results['high_load']['performance']['average_response_time'],
             $results['stress_test']['performance']['average_response_time']],
             
            ["P95 (ms)",
             $results['low_load']['performance']['p95_response_time'],
             $results['medium_load']['performance']['p95_response_time'],
             $results['high_load']['performance']['p95_response_time'],
             $results['stress_test']['performance']['p95_response_time']],
             
            ["Успешность (%)",
             $results['low_load']['performance']['success_rate'],
             $results['medium_load']['performance']['success_rate'],
             $results['high_load']['performance']['success_rate'],
             $results['stress_test']['performance']['success_rate']]
        ];
        
        // Вывод таблицы
        self::printTable($headers, $data);
        
        // Анализ производительности
        self::analyzePerformance($results, $environment);
    }
    
    private static function printTable($headers, $data) {
        $columnWidths = [];
        foreach ($headers as $header) {
            $columnWidths[] = strlen($header);
        }
        
        foreach ($data as $row) {
            foreach ($row as $index => $cell) {
                $columnWidths[$index] = max($columnWidths[$index], strlen((string)$cell));
            }
        }
        
        // Заголовок
        $headerLine = "|";
        foreach ($headers as $index => $header) {
            $headerLine .= " " . str_pad($header, $columnWidths[$index]) . " |";
        }
        echo $headerLine . "\n";
        
        // Разделитель
        $separator = "|";
        foreach ($columnWidths as $width) {
            $separator .= " " . str_repeat("-", $width) . " |";
        }
        echo $separator . "\n";
        
        // Данные
        foreach ($data as $row) {
            $dataLine = "|";
            foreach ($row as $index => $cell) {
                $dataLine .= " " . str_pad($cell, $columnWidths[$index]) . " |";
            }
            echo $dataLine . "\n";
        }
    }
    
    private static function analyzePerformance($results, $environment) {
        echo "\n🔍 АНАЛИЗ ПРОИЗВОДИТЕЛЬНОСТИ:\n";
        
        $stress_results = $results['stress_test']['performance'];
        
        if ($stress_results['success_rate'] < 95) {
            echo "   ⚠️  НИЗКАЯ НАДЕЖНОСТЬ: Успешность при стрессе {$stress_results['success_rate']}%\n";
        }
        
        if ($stress_results['p95_response_time'] > 1000) {
            echo "   ⚠️  ВЫСОКОЕ ВРЕМЯ ОТВЕТА: P95 при стрессе {$stress_results['p95_response_time']}ms\n";
        }
        
        $memory_usage = $results['stress_test']['resource_usage']['peak_memory_mb'];
        if ($memory_usage > 256) {
            echo "   ⚠️  ВЫСОКОЕ ИСПОЛЬЗОВАНИЕ ПАМЯТИ: {$memory_usage}MB при стрессе\n";
        }
        
        // Рекомендации
        echo "\n💡 РЕКОМЕНДАЦИИ ДЛЯ {$environment}:\n";
        self::provideRecommendations($results);
    }
    
    private static function provideRecommendations($results) {
        $recommendations = [];
        
        if ($results['stress_test']['performance']['success_rate'] < 99) {
            $recommendations[] = "• Увеличить memory_limit в PHP конфигурации";
            $recommendations[] = "• Оптимизировать запросы к базе данных";
        }
        
        if ($results['stress_test']['performance']['p95_response_time'] > 500) {
            $recommendations[] = "• Внедрить кэширование часто запрашиваемых данных";
            $recommendations[] = "• Оптимизировать обработку изображений";
        }
        
        if ($results['stress_test']['resource_usage']['peak_memory_mb'] > 200) {
            $recommendations[] = "• Проверить на утечки памяти в PHP скриптах";
            $recommendations[] = "• Использовать более эффективные структуры данных";
        }
        
        if (empty($recommendations)) {
            echo "   ✅ Система демонстрирует хорошую производительность\n";
        } else {
            foreach ($recommendations as $rec) {
                echo "   {$rec}\n";
            }
        }
    }
}
?>