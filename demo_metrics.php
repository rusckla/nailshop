<?php
require_once 'metrics/PerformanceMetrics.php';
require_once 'metrics/BusinessMetrics.php';
require_once 'metrics/DatabaseMetrics.php';

// Создаем папку для логов
if (!is_dir('logs')) {
    mkdir('logs');
}

echo "=== ДЕМОНСТРАЦИЯ СИСТЕМЫ МЕТРИК ===\n\n";

// Имитация работы приложения с метриками

// 1. Регистрация пользователя
PerformanceMetrics::startMeasurement('user_registration');
BusinessMetrics::trackUserRegistration(101, 'demo@example.com');
usleep(100000); // Имитация обработки
PerformanceMetrics::endMeasurement('user_registration');

// 2. Просмотр страницы
PerformanceMetrics::startMeasurement('page_view');
BusinessMetrics::trackPageView('/products');
usleep(50000);
PerformanceMetrics::endMeasurement('page_view');

// 3. Создание заказа
PerformanceMetrics::startMeasurement('order_processing');
BusinessMetrics::trackOrderCreation(1001, 101, 1500.50);
usleep(200000);
PerformanceMetrics::endMeasurement('order_processing');

// 4. Имитация SQL запросов
$query1 = DatabaseMetrics::startQuery("SELECT * FROM users WHERE id = 101");
usleep(50000);
DatabaseMetrics::endQuery($query1);

$query2 = DatabaseMetrics::startQuery("SELECT * FROM products WHERE category = 'cosmetics'");
usleep(150000); // Медленный запрос
DatabaseMetrics::endQuery($query2);

// 5. Логирование ошибок
PerformanceMetrics::logError('warning', 'Неверный формат email', 'auth.php', 45);
PerformanceMetrics::logError('error', 'Ошибка подключения к БД', 'database.php', 123);

// Сохраняем метрики
PerformanceMetrics::saveMetrics();

echo "✅ Метрики собраны и сохранены!\n\n";

// Показываем дашборд
require_once 'metrics/MetricsDashboard.php';
MetricsDashboard::showDashboard();

echo "\n📁 Логи сохранены в папке 'logs/':\n";
echo "• performance.log - метрики производительности\n";
echo "• errors.log - ошибки приложения\n";
echo "• slow_queries.log - медленные запросы\n";
echo "• business_metrics.json - бизнес-метрики\n";
?>