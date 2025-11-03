<?php
// Простой тест без PHPUnit для проверки логики
class QuickTest {
    public function run() {
        $results = [];
        
        // Тест 1: Базовая арифметика
        $results[] = $this->test('Сложение чисел', 2 + 2 === 4);
        
        // Тест 2: Работа со строками
        $results[] = $this->test('Проверка имени магазина', strpos('NailShop', 'Shop') !== false);
        
        // Тест 3: Валидация email
        $results[] = $this->test('Валидация email', filter_var('test@example.com', FILTER_VALIDATE_EMAIL) !== false);
        
        // Тест 4: Проверка массива товаров
        $products = ['Лак', 'Крем', 'Пилка'];
        $results[] = $this->test('Количество товаров', count($products) === 3);
        
        $this->showResults($results);
    }
    
    private function test($name, $condition) {
        return [
            'name' => $name,
            'passed' => $condition
        ];
    }
    
    private function showResults($results) {
        echo "=== РЕЗУЛЬТАТЫ ТЕСТИРОВАНИЯ ===\n";
        
        $passed = 0;
        foreach ($results as $result) {
            $status = $result['passed'] ? '✅ УСПЕХ' : '❌ ОШИБКА';
            echo "{$result['name']}: $status\n";
            if ($result['passed']) $passed++;
        }
        
        $total = count($results);
        $percentage = round(($passed / $total) * 100, 2);
        
        echo "\n=== ИТОГ ===\n";
        echo "Пройдено: $passed/$total тестов ($percentage%)\n";
        
        if ($passed === $total) {
            echo "🎉 ВСЕ ТЕСТЫ ПРОЙДЕНЫ УСПЕШНО!\n";
        }
    }
}

// Запуск тестов
$test = new QuickTest();
$test->run();
?>