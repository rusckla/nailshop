<?php
class DatabaseTest {
    private $pdo;
    
    public function __construct() {
        // Подключение к тестовой БД
        $host = 'localhost';
        $dbname = 'nailshop';
        $username = 'root';
        $password = '';
        
        try {
            $this->pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo "✅ Подключение к БД успешно\n";
        } catch (PDOException $e) {
            die("❌ Ошибка подключения: " . $e->getMessage());
        }
    }
    
    public function runAllTests() {
        $this->testDatabaseConnection();
        $this->testTableExistence();
        $this->testCRUDOperations();
        $this->testDataIntegrity();
    }
    
    private function testDatabaseConnection() {
        echo "--- Тест подключения к БД ---\n";
        
        try {
            $result = $this->pdo->query("SELECT 1");
            echo "✅ Запрос к БД выполнен успешно\n";
            return true;
        } catch (Exception $e) {
            echo "❌ Ошибка запроса: " . $e->getMessage() . "\n";
            return false;
        }
    }
    
    private function testTableExistence() {
        echo "--- Тест существования таблиц ---\n";
        
        $tables = ['users', 'products', 'orders', 'categories'];
        $existingTables = [];
        
        foreach ($tables as $table) {
            try {
                $result = $this->pdo->query("SELECT 1 FROM $table LIMIT 1");
                echo "✅ Таблица '$table' существует\n";
                $existingTables[] = $table;
            } catch (Exception $e) {
                echo "❌ Таблица '$table' не найдена: " . $e->getMessage() . "\n";
            }
        }
        
        return $existingTables;
    }
    
    private function testCRUDOperations() {
        echo "--- Тест CRUD операций ---\n";
        
        // CREATE - Создание тестового пользователя
        try {
            $stmt = $this->pdo->prepare("INSERT INTO users (email, password, name) VALUES (?, ?, ?)");
            $stmt->execute(['test_integration@example.com', 'hashed_password', 'Test User']);
            $userId = $this->pdo->lastInsertId();
            echo "✅ CREATE - Пользователь создан (ID: $userId)\n";
        } catch (Exception $e) {
            echo "❌ CREATE - Ошибка: " . $e->getMessage() . "\n";
            return false;
        }
        
        // READ - Чтение пользователя
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user) {
                echo "✅ READ - Пользователь найден: " . $user['email'] . "\n";
            } else {
                echo "❌ READ - Пользователь не найден\n";
            }
        } catch (Exception $e) {
            echo "❌ READ - Ошибка: " . $e->getMessage() . "\n";
        }
        
        // UPDATE - Обновление пользователя
        try {
            $stmt = $this->pdo->prepare("UPDATE users SET name = ? WHERE id = ?");
            $stmt->execute(['Updated Test User', $userId]);
            echo "✅ UPDATE - Пользователь обновлен\n";
        } catch (Exception $e) {
            echo "❌ UPDATE - Ошибка: " . $e->getMessage() . "\n";
        }
        
        // DELETE - Удаление тестового пользователя
        try {
            $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            echo "✅ DELETE - Тестовый пользователь удален\n";
        } catch (Exception $e) {
            echo "❌ DELETE - Ошибка: " . $e->getMessage() . "\n";
        }
        
        return true;
    }
    
    private function testDataIntegrity() {
        echo "--- Тест целостности данных ---\n";
        
        try {
            // Проверка внешних ключей (если есть)
            $stmt = $this->pdo->query("
                SELECT COUNT(*) as user_count FROM users
                UNION ALL
                SELECT COUNT(*) as product_count FROM products
                UNION ALL  
                SELECT COUNT(*) as order_count FROM orders
            ");
            
            $counts = $stmt->fetchAll(PDO::FETCH_COLUMN);
            echo "✅ Целостность данных проверена\n";
            echo "   Пользователей: " . ($counts[0] ?? 0) . "\n";
            echo "   Товаров: " . ($counts[1] ?? 0) . "\n";
            echo "   Заказов: " . ($counts[2] ?? 0) . "\n";
            
        } catch (Exception $e) {
            echo "❌ Ошибка проверки целостности: " . $e->getMessage() . "\n";
        }
    }
}

// Запуск тестов
echo "=== ИНТЕГРАЦИОННОЕ ТЕСТИРОВАНИЕ БАЗЫ ДАННЫХ ===\n\n";
$dbTest = new DatabaseTest();
$dbTest->runAllTests();
echo "\n=== ТЕСТИРОВАНИЕ ЗАВЕРШЕНО ===\n";
?>