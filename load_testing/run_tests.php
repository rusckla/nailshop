<?php
require_once 'PerformanceTest.php';

// Создаем папку для результатов тестов
if (!is_dir('test_results')) {
    mkdir('test_results');
}

echo "=== 🧪 ЗАПУСК ТЕСТИРОВАНИЯ ПРОИЗВОДИТЕЛЬНОСТИ ===\n\n";

// Тест с низкой нагрузкой
PerformanceTest::runLoadTest('low_load_local', 50);

// Тест со средней нагрузкой
PerformanceTest::runLoadTest('medium_load_local', 200);

// Тест с высокой нагрузкой
PerformanceTest::runLoadTest('high_load_local', 500);

// Сохраняем результаты
$results_file = 'test_results/performance_results_' . date('Y-m-d_H-i-s') . '.json';
PerformanceTest::saveResults($results_file);

// Генерируем отчет
PerformanceTest::generateReport();

// Анализ метрик из системы мониторинга
echo "\n📊 АНАЛИЗ МЕТРИК ИЗ СИСТЕМЫ МОНИТОРИНГА:\n";
require_once '../metrics/MetricsDashboard.php';
MetricsDashboard::showDashboard();
?>