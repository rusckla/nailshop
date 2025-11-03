<?php
echo "=== ОТЛАДКА ОШИБОК ===\n\n";

class DebugErrors {
    public function debugCalculationError() {
        echo "🔧 Отладка: Ошибка в расчетах\n";
        
        $prices = [100, 200, 300];
        $quantities = [2, 1, 0]; // Ошибка: количество 0
        
        $total = 0;
        for ($i = 0; $i <= count($prices); $i++) { // Ошибка: выход за границы массива
            $total += $prices[$i] * $quantities[$i];
        }
        
        return $total;
    }
    
    public function debugDataValidationError() {
        echo "🔧 Отладка: Ошибка валидации\n";
        
        $userData = [
            'name' => 'Анна',
            'email' => 'invalid-email',
            'password' => '123'
        ];
        
        // Установите точку останова здесь!
        $errors = [];
        
        if (strlen($userData['password']) < 8) {
            $errors[] = "Пароль слишком короткий";
        }
        
        if (!filter_var($userData['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Некорректный email";
        }
        
        // Ошибка: не проверяем пустое имя
        // if (empty($userData['name'])) {
        //     $errors[] = "Имя обязательно";
        // }
        
        return $errors;
    }
}

// Запуск отладки ошибок
try {
    $debugErrors = new DebugErrors();
    
    echo "--- Ошибка 1: Выход за границы массива ---\n";
    $result = $debugErrors->debugCalculationError();
    echo "Результат: $result\n";
    
    echo "\n--- Ошибка 2: Неполная валидация ---\n";
    $errors = $debugErrors->debugDataValidationError();
    print_r($errors);
    
} catch (Exception $e) {
    echo "❌ Поймано исключение: " . $e->getMessage() . "\n";
    echo "📍 Файл: " . $e->getFile() . "\n";
    echo "📍 Строка: " . $e->getLine() . "\n";
}
?>