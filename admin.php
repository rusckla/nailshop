<?php
// admin.php - Панель администратора NailShop

session_start();

// Проверка авторизации администратора
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}

// Подключение к базе данных
$host = 'localhost';
$dbname = 'i967020e_1';
$username = 'i967020e_1';
$password = '24022006Qaz';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}

// Обработка действий
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_user'])) {
        // Добавление пользователя
        $stmt = $pdo->prepare("INSERT INTO users (username, email, first_name, last_name, phone, password, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())");
        $stmt->execute([
            $_POST['username'],
            $_POST['email'],
            $_POST['first_name'],
            $_POST['last_name'],
            $_POST['phone'],
            password_hash($_POST['password'], PASSWORD_DEFAULT)
        ]);
    } elseif (isset($_POST['delete_user'])) {
        // Удаление пользователя
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$_POST['user_id']]);
    }
}

// Получение списка пользователей
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель администратора - NailShop</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            padding: 20px 0;
        }

        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid #34495e;
            margin-bottom: 20px;
        }

        .sidebar-header h2 {
            color: #ecf0f1;
        }

        .nav-links {
            list-style: none;
        }

        .nav-links li {
            padding: 12px 20px;
            border-left: 4px solid transparent;
            transition: all 0.3s;
        }

        .nav-links li:hover, .nav-links li.active {
            background: #34495e;
            border-left-color: #3498db;
        }

        .nav-links a {
            color: #bdc3c7;
            text-decoration: none;
            display: block;
        }

        .nav-links li:hover a, .nav-links li.active a {
            color: #ecf0f1;
        }

        .main-content {
            flex: 1;
            padding: 20px;
            background: #ecf0f1;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-card h3 {
            color: #7f8c8d;
            margin-bottom: 10px;
        }

        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            color: #2c3e50;
        }

        .content-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .table th, .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ecf0f1;
        }

        .table th {
            background: #34495e;
            color: white;
        }

        .table tr:hover {
            background: #f8f9fa;
        }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: background 0.3s;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .btn-primary {
            background: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background: #2980b9;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #2c3e50;
            font-weight: bold;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #bdc3c7;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Боковая панель -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>NailShop Admin</h2>
                <p>Панель управления</p>
            </div>
            <ul class="nav-links">
                <li class="active"><a href="#">Пользователи</a></li>
                <li><a href="#">Товары</a></li>
                <li><a href="#">Заказы</a></li>
                <li><a href="promotions_admin.php">Акции</a></li>
                <li><a href="#">Аналитика</a></li>
                <li><a href="#">Настройки</a></li>
            </ul>
            <button class="logout-btn" onclick="location.href='admin_logout.php'">Выйти</button>
        </div>

        <!-- Основной контент -->
        <div class="main-content">
            <div class="header">
                <h1>Управление пользователями</h1>
                <p>Общее количество пользователей: <?php echo count($users); ?></p>
            </div>

            <!-- Статистика -->
            <div class="stats-cards">
                <div class="stat-card">
                    <h3>Всего пользователей</h3>
                    <div class="stat-number"><?php echo count($users); ?></div>
                </div>
                <div class="stat-card">
                    <h3>Новые за неделю</h3>
                    <div class="stat-number"><?php 
                        $week_ago = date('Y-m-d', strtotime('-1 week'));
                        $new_users = array_filter($users, function($user) use ($week_ago) {
                            return $user['created_at'] >= $week_ago;
                        });
                        echo count($new_users);
                    ?></div>
                </div>
                <div class="stat-card">
                    <h3>Подписки на рассылку</h3>
                    <div class="stat-number"><?php 
                        $subscribed = array_filter($users, function($user) {
                            return $user['newsletter'] == 1;
                        });
                        echo count($subscribed);
                    ?></div>
                </div>
            </div>

            <!-- Форма добавления пользователя -->
            <div class="content-section">
                <h2>Добавить нового пользователя</h2>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Имя пользователя</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Имя</label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Фамилия</label>
                            <input type="text" name="last_name" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Телефон</label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Пароль</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" name="add_user" class="btn btn-primary">Добавить пользователя</button>
                </form>
            </div>

            <!-- Список пользователей -->
            <div class="content-section">
                <h2>Список пользователей</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя пользователя</th>
                            <th>Email</th>
                            <th>Имя</th>
                            <th>Телефон</th>
                            <th>Дата регистрации</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['id']); ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone']); ?></td>
                            <td><?php echo htmlspecialchars($user['created_at']); ?></td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" name="delete_user" class="btn btn-danger" 
                                            onclick="return confirm('Удалить пользователя?')">Удалить</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>