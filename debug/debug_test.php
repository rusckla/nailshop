<?php
echo "=== ЗАПУСК ОТЛАДКИ ===\n\n";

class DebugExample {
    private $users = [];
    private $products = [];
    
    public function __construct() {
        $this->initializeTestData();
    }
    
    private function initializeTestData() {
        // Инициализация тестовых данных
        $this->users = [
            ['id' => 1, 'name' => 'Иван', 'email' => 'ivan@mail.ru'],
            ['id' => 2, 'name' => 'Мария', 'email' => 'maria@yandex.ru']
        ];
        
        $this->products = [
            ['id' => 1, 'name' => 'Лак красный', 'price' => 150, 'stock' => 10],
            ['id' => 2, 'name' => 'Крем для рук', 'price' => 200, 'stock' => 5],
            ['id' => 3, 'name' => 'Пилка', 'price' => 80, 'stock' => 15]
        ];
    }
    
    public function debugUserRegistration($name, $email) {
        echo "🔧 Отладка: Начало регистрации пользователя\n";
        
        // Установите здесь точку останова!
        $validationResult = $this->validateUserData($name, $email);
        
        if ($validationResult['valid']) {
            
            $newUserId = count($this->users) + 1;
            $newUser = [
                'id' => $newUserId,
                'name' => $name,
                'email' => $email
            ];
            
            $this->users[] = $newUser;
            echo "✅ Пользователь зарегистрирован: $name ($email)\n";
            return $newUserId;
        } else {
            echo "❌ Ошибка валидации: " . $validationResult['error'] . "\n";
            return false;
        }
    }
    
    private function validateUserData($name, $email) {
        echo "🔧 Отладка: Валидация данных\n";
        
        // Проверка имени
        if (empty(trim($name))) {
            return ['valid' => false, 'error' => 'Имя не может быть пустым'];
        }
        
        // Проверка email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['valid' => false, 'error' => 'Некорректный email'];
        }
        
        // Проверка уникальности email
        foreach ($this->users as $user) {
            if ($user['email'] === $email) {
                return ['valid' => false, 'error' => 'Email уже используется'];
            }
        }
        
        return ['valid' => true, 'error' => ''];
    }
    
    public function debugOrderCalculation($productIds, $quantities) {
        echo "🔧 Отладка: Расчет заказа\n";
        
        $total = 0;
        $orderItems = [];
        
        foreach ($productIds as $index => $productId) {
            $product = $this->findProductById($productId);
            $quantity = $quantities[$index];
            
            if ($product && $quantity > 0) {
                $itemTotal = $product['price'] * $quantity;
                $total += $itemTotal;
                
                $orderItems[] = [
                    'product' => $product['name'],
                    'quantity' => $quantity,
                    'price' => $product['price'],
                    'item_total' => $itemTotal
                ];
                
                echo "📦 Товар: {$product['name']} x $quantity = $itemTotal руб.\n";
            }
        }
        
        // Применение скидки
        $discount = $this->calculateDiscount($total);
        $finalTotal = $total - $discount;
        
        echo "💰 Итого: $total руб.\n";
        echo "🎁 Скидка: $discount руб.\n";
        echo "💳 К оплате: $finalTotal руб.\n";
        
        return [
            'items' => $orderItems,
            'subtotal' => $total,
            'discount' => $discount,
            'total' => $finalTotal
        ];
    }
    
    private function findProductById($productId) {
        foreach ($this->products as $product) {
            if ($product['id'] == $productId) {
                return $product;
            }
        }
        return null;
    }
    
    private function calculateDiscount($total) {
        // Скидка 10% при заказе от 500 руб.
        if ($total >= 500) {
            return $total * 0.10;
        }
        return 0;
    }
    
    public function debugProductSearch($query) {
        echo "🔧 Отладка: Поиск товаров\n";
        
        $foundProducts = [];
        foreach ($this->products as $product) {
            if (stripos($product['name'], $query) !== false) {
                $foundProducts[] = $product;
            }
        }
        
        echo "🔍 Найдено товаров: " . count($foundProducts) . "\n";
        return $foundProducts;
    }
}

// Сценарии для отладки
echo "=== СЦЕНАРИЙ 1: Регистрация пользователя ===\n";
$debug = new DebugExample();
$userId = $debug->debugUserRegistration("Петр", "petr@gmail.com");

echo "\n=== СЦЕНАРИЙ 2: Расчет заказа ===\n";
$order = $debug->debugOrderCalculation([1, 2], [2, 1]);

echo "\n=== СЦЕНАРИЙ 3: Поиск товаров ===\n";
$products = $debug->debugProductSearch("лак");

echo "\n=== ОТЛАДКА ЗАВЕРШЕНА ===\n";
?>