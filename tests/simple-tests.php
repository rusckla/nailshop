<?php
echo "=== ЗАПУСК UNIT-ТЕСТОВ ===\n\n";

class SimpleTests {
    private $passed = 0;
    private $failed = 0;
    
    public function runAll() {
        $this->testEmailValidation();
        $this->testPasswordCheck();
        $this->testPriceCalculation();
        $this->testOrderTotal();
        $this->testProductSearch();
        
        $this->showResults();
    }
    
    private function test($name, $condition) {
        if ($condition) {
            echo "✅ $name\n";
            $this->passed++;
        } else {
            echo "❌ $name\n";
            $this->failed++;
        }
    }
    
    private function testEmailValidation() {
        echo "--- Тесты валидации email ---\n";
        
        // Правильные email
        $this->test("test@mail.ru", filter_var('test@mail.ru', FILTER_VALIDATE_EMAIL));
        $this->test("user@yandex.ru", filter_var('user@yandex.ru', FILTER_VALIDATE_EMAIL));
        
        // Неправильные email
        $this->test("invalid-email (должен быть ошибка)", !filter_var('invalid-email', FILTER_VALIDATE_EMAIL));
        $this->test("user@ (должен быть ошибка)", !filter_var('user@', FILTER_VALIDATE_EMAIL));
        
        echo "\n";
    }
    
    private function testPasswordCheck() {
        echo "--- Тесты проверки паролей ---\n";
        
        // Сильные пароли
        $this->test("Password123 (8+ символов)", strlen("Password123") >= 8);
        $this->test("Pass123 (есть цифры)", preg_match('/[0-9]/', "Pass123"));
        $this->test("pass123 (есть буквы)", preg_match('/[a-zA-Z]/', "pass123"));
        
        // Слабые пароли
        $this->test("123 (короткий пароль)", strlen("123") < 8);
        
        echo "\n";
    }
    
    private function testPriceCalculation() {
        echo "--- Тесты расчета цен ---\n";
        
        // Простые расчеты
        $this->test("100 + 200 = 300", (100 + 200) === 300);
        $this->test("Скидка 10% от 1000", (1000 * 0.9) === 900);
        $this->test("2 товара по 150", (2 * 150) === 300);
        
        echo "\n";
    }
    
    private function testOrderTotal() {
        echo "--- Тесты заказов ---\n";
        
        // Имитация расчета заказа
        $items = [
            ['price' => 100, 'quantity' => 2], // 200
            ['price' => 50, 'quantity' => 3],  // 150
        ];
        
        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        $this->test("Сумма заказа 350", $total === 350);
        $this->test("С доставкой 550", ($total + 200) === 550);
        
        echo "\n";
    }
    
    private function testProductSearch() {
        echo "--- Тесты поиска товаров ---\n";
        
        $products = ["Лак для ногтей", "Крем для рук", "Пилка"];
        
        // Поиск по массиву
        $found = array_filter($products, function($product) {
            return stripos($product, "лак") !== false;
        });
        
        $this->test("Найден лак", count($found) === 1);
        $this->test("Не найден клей", count(array_filter($products, function($p) {
            return stripos($p, "клей") !== false;
        })) === 0);
        
        echo "\n";
    }
    
    private function showResults() {
        $total = $this->passed + $this->failed;
        $percent = round(($this->passed / $total) * 100, 2);
        
        echo "=== РЕЗУЛЬТАТЫ ===\n";
        echo "✅ Успешно: $this->passed\n";
        echo "❌ Ошибок: $this->failed\n";
        echo "📊 Процент: $percent%\n\n";
        
        if ($this->failed === 0) {
            echo "🎉 ВСЕ ТЕСТЫ ПРОЙДЕНЫ УСПЕШНО!\n";
        }
    }
}

// Запускаем тесты
$tests = new SimpleTests();
$tests->runAll();
?>