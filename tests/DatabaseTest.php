<?php
class DatabaseTest {
    private $pdo;
    
    public function __construct() {
        // Подключение к БД - укажите ваши параметры
        $host = 'localhost';
        $dbname = 'nailshop';
        $username = 'root';
        $password = '';
        
        try {
            $this->pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Ошибка подключения: " . $e->getMessage());
        }
    }
    
    public function runDatabaseTests() {
        $results = [];
        
        // Тест 1: Подключение к БД
        $results[] = $this->test('Подключение к базе данных', $this->pdo !== null);
        
        // Тест 2: Проверка существования таблиц
        $results[] = $this->test('Таблица users существует', $this->checkTableExists('users'));
        $results[] = $this->test('Таблица products существует', $this->checkTableExists('products'));
        $results[] = $this->test('Таблица orders существует', $this->checkTableExists('orders'));
        
        // Тест 3: CRUD операции
        $results[] = $this->test('Создание тестового пользователя', $this->testUserCreation());
        $results[] = $this->test('Создание тестового заказа', $this->testOrderCreation());
        
        $this->showResults($results);
    }
    
    private function checkTableExists($tableName) {
        try {
            $result = $this->pdo->query("SELECT 1 FROM $tableName LIMIT 1");
            return $result !== false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function testUserCreation() {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO users (email, password, name) VALUES (?, ?, ?)");
            return $stmt->execute(['test@example.com', 'hashed_password', 'Test User']);
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function testOrderCreation() {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, ?)");
            return $stmt->execute([1, 1500.00, 'pending']);
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function test($name, $condition) {
        return ['name' => $name, 'passed' => $condition];
    }
    
    private function showResults($results) {
        echo "=== ТЕСТИРОВАНИЕ БАЗЫ ДАННЫХ ===\n";
        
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
    }
}

// Запуск тестов БД
$dbTest = new DatabaseTest();
$dbTest->runDatabaseTests();
?>