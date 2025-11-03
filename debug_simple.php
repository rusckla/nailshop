<?php
/**
 * ПРОСТАЯ ОТЛАДКА БЕЗ XDEBUG
 * Запустите через OpenServer консоль
 */

echo "=== НАЧАЛО ОТЛАДКИ ===\n\n";

// Функция для имитации отладки
function debug_step($step, $message, $variables = []) {
    echo "🎯 ШАГ $step: $message\n";
    
    if (!empty($variables)) {
        foreach ($variables as $name => $value) {
            echo "   📍 $name = " . (is_array($value) ? json_encode($value) : $value) . "\n";
        }
    }
    echo "   ---\n";
}

// СЦЕНАРИЙ 1: Регистрация пользователя
debug_step(1, "Начало процесса регистрации");

$user_data = [
    'name' => 'Анна Иванова',
    'email' => 'anna@mail.ru',
    'password' => 'SecurePass123'
];

debug_step(2, "Получены данные пользователя", $user_data);

// Валидация
debug_step(3, "Валидация email");
$email_valid = filter_var($user_data['email'], FILTER_VALIDATE_EMAIL);
debug_step(4, "Результат валидации", ['email_valid' => $email_valid]);

debug_step(5, "Проверка пароля");
$password_strong = strlen($user_data['password']) >= 8;
debug_step(6, "Результат проверки", ['password_strong' => $password_strong]);

if ($email_valid && $password_strong) {
    debug_step(7, "Регистрация успешна", ['user_id' => 101]);
    echo "✅ ПОЛЬЗОВАТЕЛЬ ЗАРЕГИСТРИРОВАН\n";
} else {
    debug_step(7, "Ошибки валидации");
    echo "❌ ОШИБКА РЕГИСТРАЦИИ\n";
}

echo "\n=== ОТЛАДКА ЗАВЕРШЕНА ===\n";
?>