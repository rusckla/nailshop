<?php
// promotions_admin.php - Управление акциями для NailShop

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
$password = '24022006Qaz'; // Замените на реальный пароль

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}

// Создание таблицы promotions если не существует
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS promotions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            discount_type ENUM('percentage', 'fixed', 'bogo') NOT NULL,
            discount_value DECIMAL(10,2),
            start_date DATETIME,
            end_date DATETIME,
            product_ids TEXT,
            category_ids TEXT,
            status ENUM('active', 'inactive', 'draft', 'scheduled') DEFAULT 'draft',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
} catch(PDOException $e) {
    // Продолжаем работу даже если таблица уже существует
}

// Обработка действий с акциями
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['add_promotion'])) {
            // Добавление новой акции
            $stmt = $pdo->prepare("INSERT INTO promotions (title, description, discount_type, discount_value, start_date, end_date, product_ids, category_ids, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
            
            $product_ids = isset($_POST['product_ids']) ? implode(',', $_POST['product_ids']) : '';
            $category_ids = isset($_POST['category_ids']) ? implode(',', $_POST['category_ids']) : '';
            
            $stmt->execute([
                $_POST['title'],
                $_POST['description'],
                $_POST['discount_type'],
                $_POST['discount_value'],
                $_POST['start_date'],
                $_POST['end_date'],
                $product_ids,
                $category_ids,
                $_POST['status']
            ]);
            
            $success = "Акция успешно создана!";
            
        } elseif (isset($_POST['delete_promotion'])) {
            // Удаление акции
            $stmt = $pdo->prepare("DELETE FROM promotions WHERE id = ?");
            $stmt->execute([$_POST['promotion_id']]);
            $success = "Акция успешно удалена!";
        }
    } catch(PDOException $e) {
        $error = "Ошибка базы данных: " . $e->getMessage();
    }
}

// Получение списка акций
try {
    $promotions = $pdo->query("SELECT * FROM promotions ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $promotions = [];
    $error = "Ошибка при загрузке акций: " . $e->getMessage();
}

// Получение списка товаров и категорий (упрощенно для демо)
$products = [];
$categories = [];

try {
    // Проверяем существование таблиц перед запросом
    $table_exists = $pdo->query("SHOW TABLES LIKE 'products'")->rowCount() > 0;
    if ($table_exists) {
        $products = $pdo->query("SELECT id, name FROM products LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
    }
    
    $table_exists = $pdo->query("SHOW TABLES LIKE 'categories'")->rowCount() > 0;
    if ($table_exists) {
        $categories = $pdo->query("SELECT id, name FROM categories LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
    }
} catch(PDOException $e) {
    // Продолжаем работу даже если таблиц нет
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление акциями - NailShop Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; background: #f5f6fa; min-height: 100vh; }
        
        .admin-container { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #2c3e50; color: white; padding: 20px 0; }
        .sidebar-header { padding: 0 20px 20px; border-bottom: 1px solid #34495e; margin-bottom: 20px; }
        .sidebar-header h2 { color: #ecf0f1; }
        
        .nav-links { list-style: none; }
        .nav-links li { padding: 12px 20px; border-left: 4px solid transparent; transition: all 0.3s; }
        .nav-links li:hover, .nav-links li.active { background: #34495e; border-left-color: #3498db; }
        .nav-links a { color: #bdc3c7; text-decoration: none; display: block; }
        .nav-links li:hover a, .nav-links li.active a { color: #ecf0f1; }
        
        .main-content { flex: 1; padding: 20px; background: #ecf0f1; }
        .header { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        
        .stats-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 25px; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); text-align: center; }
        .stat-card.active { border-left: 4px solid #27ae60; }
        .stat-card.scheduled { border-left: 4px solid #3498db; }
        .stat-card.draft { border-left: 4px solid #f39c12; }
        .stat-card.inactive { border-left: 4px solid #e74c3c; }
        .stat-card h3 { color: #7f8c8d; margin-bottom: 8px; font-size: 0.9em; }
        .stat-number { font-size: 2em; font-weight: bold; color: #2c3e50; }
        
        .content-section { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid #ecf0f1; }
        .table th { background: #34495e; color: white; }
        .table tr:hover { background: #f8f9fa; }
        
        .status-badge { padding: 4px 8px; border-radius: 12px; font-size: 0.8em; font-weight: bold; }
        .status-active { background: #d5f4e6; color: #27ae60; }
        .status-inactive { background: #fadbd8; color: #e74c3c; }
        .status-draft { background: #fdebd0; color: #f39c12; }
        .status-scheduled { background: #d6eaf8; color: #3498db; }
        
        .btn { padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; transition: background 0.3s; margin: 2px; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-primary { background: #3498db; color: white; }
        .btn-success { background: #27ae60; color: white; }
        .btn-warning { background: #f39c12; color: white; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #2c3e50; font-weight: bold; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 5px; font-size: 14px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        
        .tabs { display: flex; margin-bottom: 20px; border-bottom: 2px solid #ecf0f1; }
        .tab { padding: 12px 24px; cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.3s; }
        .tab.active { border-bottom-color: #3498db; color: #3498db; font-weight: bold; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        
        .logout-btn { background: #e74c3c; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-top: 20px; width: 100%; }
        
        .alert { padding: 12px; border-radius: 5px; margin-bottom: 15px; }
        .alert-success { background: #d5f4e6; color: #27ae60; border: 1px solid #27ae60; }
        .alert-error { background: #fadbd8; color: #e74c3c; border: 1px solid #e74c3c; }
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
                <li><a href="admin.php">Пользователи</a></li>
                <li class="active"><a href="promotions_admin.php">Акции и промо</a></li>
                <li><a href="#">Товары</a></li>
                <li><a href="#">Заказы</a></li>
                <li><a href="#">Аналитика</a></li>
                <li><a href="#">Настройки</a></li>
            </ul>
            <button class="logout-btn" onclick="location.href='admin_logout.php'">Выйти</button>
        </div>

        <!-- Основной контент -->
        <div class="main-content">
            <div class="header">
                <h1>Управление акциями и промо-кампаниями</h1>
                <p>Создавайте и управляйте акционными предложениями для увеличения продаж</p>
            </div>

            <!-- Сообщения об ошибках/успехе -->
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Статистика акций -->
            <div class="stats-cards">
                <?php
                $active_promos = array_filter($promotions, function($p) { return $p['status'] == 'active'; });
                $scheduled_promos = array_filter($promotions, function($p) { return $p['status'] == 'scheduled'; });
                $draft_promos = array_filter($promotions, function($p) { return $p['status'] == 'draft'; });
                $inactive_promos = array_filter($promotions, function($p) { return $p['status'] == 'inactive'; });
                ?>
                <div class="stat-card active">
                    <h3>Активные акции</h3>
                    <div class="stat-number"><?php echo count($active_promos); ?></div>
                </div>
                <div class="stat-card scheduled">
                    <h3>Запланированные</h3>
                    <div class="stat-number"><?php echo count($scheduled_promos); ?></div>
                </div>
                <div class="stat-card draft">
                    <h3>Черновики</h3>
                    <div class="stat-number"><?php echo count($draft_promos); ?></div>
                </div>
                <div class="stat-card inactive">
                    <h3>Неактивные</h3>
                    <div class="stat-number"><?php echo count($inactive_promos); ?></div>
                </div>
            </div>

            <div class="tabs">
                <div class="tab active" onclick="switchTab('create')">Создать акцию</div>
                <div class="tab" onclick="switchTab('list')">Все акции</div>
            </div>

            <!-- Создание акции -->
            <div id="create" class="tab-content active">
                <div class="content-section">
                    <h2>Создать новую акцию</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label>Название акции *</label>
                            <input type="text" name="title" class="form-control" placeholder="Например: Летняя распродажа гель-лаков" required>
                        </div>

                        <div class="form-group">
                            <label>Описание акции</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Подробное описание акции для покупателей..."></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Тип скидки *</label>
                                <select name="discount_type" class="form-control" required>
                                    <option value="percentage">Процентная скидка (%)</option>
                                    <option value="fixed">Фиксированная сумма</option>
                                    <option value="bogo">Купи X получи Y</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Размер скидки *</label>
                                <input type="number" name="discount_value" class="form-control" step="0.01" min="0" placeholder="Например: 20" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Дата начала *</label>
                                <input type="datetime-local" name="start_date" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Дата окончания *</label>
                                <input type="datetime-local" name="end_date" class="form-control" required>
                            </div>
                        </div>

                        <?php if (!empty($products)): ?>
                        <div class="form-group">
                            <label>Товары для акции</label>
                            <select name="product_ids[]" class="form-control" multiple style="height: 120px;">
                                <?php foreach ($products as $product): ?>
                                <option value="<?php echo $product['id']; ?>"><?php echo htmlspecialchars($product['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small>Удерживайте Ctrl для выбора нескольких товаров</small>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($categories)): ?>
                        <div class="form-group">
                            <label>Категории для акции</label>
                            <select name="category_ids[]" class="form-control" multiple style="height: 120px;">
                                <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small>Удерживайте Ctrl для выбора нескольких категорий</small>
                        </div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label>Статус акции *</label>
                            <select name="status" class="form-control" required>
                                <option value="draft">Черновик</option>
                                <option value="scheduled">Запланирована</option>
                                <option value="active">Активная</option>
                                <option value="inactive">Неактивная</option>
                            </select>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Автоматическое управление</label>
                                <div style="margin-top: 10px;">
                                    <label style="font-weight: normal; display: flex; align-items: center;">
                                        <input type="checkbox" name="auto_management" value="1" checked style="margin-right: 8px;">
                                        Автоматически включать/выключать акцию по расписанию
                                    </label>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Уведомления</label>
                                <div style="margin-top: 10px;">
                                    <label style="font-weight: normal; display: flex; align-items: center;">
                                        <input type="checkbox" name="enable_notifications" value="1" checked style="margin-right: 8px;">
                                        Отправлять уведомления об окончании акции
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Восстановление цен</label>
                                <div style="margin-top: 10px;">
                                    <label style="font-weight: normal; display: flex; align-items: center;">
                                        <input type="checkbox" name="auto_restore_prices" value="1" checked style="margin-right: 8px;">
                                        Автоматически восстанавливать цены после окончания акции
                                    </label>
                                </div>
                            </div>
                        </div>

                        <button type="submit" name="add_promotion" class="btn btn-success">Создать акцию</button>
                    </form>
                </div>
            </div>

            <!-- Список акций -->
            <div id="list" class="tab-content">
                <div class="content-section">
                    <h2>Все акции</h2>
                    <?php if (empty($promotions)): ?>
                        <p>Акции еще не созданы.</p>
                    <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Название</th>
                                <th>Тип скидки</th>
                                <th>Размер</th>
                                <th>Период</th>
                                <th>Статус</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($promotions as $promo): ?>
                            <tr>
                                <td><?php echo $promo['id']; ?></td>
                                <td><?php echo htmlspecialchars($promo['title']); ?></td>
                                <td>
                                    <?php 
                                    $types = [
                                        'percentage' => 'Процент',
                                        'fixed' => 'Фиксированная',
                                        'bogo' => 'Купи X получи Y'
                                    ];
                                    echo $types[$promo['discount_type']] ?? $promo['discount_type'];
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                    if ($promo['discount_type'] == 'percentage') {
                                        echo $promo['discount_value'] . '%';
                                    } elseif ($promo['discount_type'] == 'fixed') {
                                        echo $promo['discount_value'] . ' руб.';
                                    } else {
                                        echo 'Спец. предложение';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php echo date('d.m.Y H:i', strtotime($promo['start_date'])); ?><br>
                                    до <?php echo date('d.m.Y H:i', strtotime($promo['end_date'])); ?>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo $promo['status']; ?>">
                                        <?php 
                                        $statuses = [
                                            'active' => 'Активна',
                                            'inactive' => 'Неактивна',
                                            'draft' => 'Черновик',
                                            'scheduled' => 'Запланирована'
                                        ];
                                        echo $statuses[$promo['status']] ?? $promo['status'];
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="promotion_id" value="<?php echo $promo['id']; ?>">
                                        <button type="submit" name="delete_promotion" class="btn btn-danger" onclick="return confirm('Удалить акцию?')">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tabName) {
            // Скрыть все вкладки
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Показать выбранную вкладку
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }
    </script>
</body>
</html>