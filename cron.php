<?php
// cron.php - Скрипт для автоматического управления акциями
require_once 'config/database.php';

class PromotionAutomation {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Автоматическое включение/отключение акций по расписанию
     */
    public function autoTogglePromotions() {
        $now = date('Y-m-d H:i:s');
        
        // Активировать запланированные акции
        $stmt = $this->pdo->prepare("
            UPDATE promotions 
            SET status = 'active' 
            WHERE status = 'scheduled' 
            AND start_date <= ? 
            AND end_date > ?
        ");
        $stmt->execute([$now, $now]);
        $activated = $stmt->rowCount();
        
        // Деактивировать завершенные акции
        $stmt = $this->pdo->prepare("
            UPDATE promotions 
            SET status = 'inactive' 
            WHERE status = 'active' 
            AND end_date <= ?
        ");
        $stmt->execute([$now]);
        $deactivated = $stmt->rowCount();
        
        // Восстановить цены для завершенных акций
        if ($deactivated > 0) {
            $this->restorePricesForExpiredPromotions();
        }
        
        return [
            'activated' => $activated,
            'deactivated' => $deactivated
        ];
    }
    
    /**
     * Отправка уведомлений об окончании акций
     */
    public function sendExpirationNotifications() {
        $notifications_sent = 0;
        $twenty_four_hours_later = date('Y-m-d H:i:s', strtotime('+24 hours'));
        $one_hour_later = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        // Акции, которые закончатся через 24 часа
        $stmt = $this->pdo->prepare("
            SELECT * FROM promotions 
            WHERE status = 'active' 
            AND end_date <= ? 
            AND notification_sent = 0
            AND TIMESTAMPDIFF(HOUR, NOW(), end_date) <= 24
        ");
        $stmt->execute([$twenty_four_hours_later]);
        $promotions_24h = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($promotions_24h as $promo) {
            if ($this->sendNotification($promo, '24h')) {
                $this->markNotificationSent($promo['id']);
                $notifications_sent++;
            }
        }
        
        // Акции, которые закончатся через 1 час
        $stmt = $this->pdo->prepare("
            SELECT * FROM promotions 
            WHERE status = 'active' 
            AND end_date <= ? 
            AND notification_sent = 0
            AND TIMESTAMPDIFF(MINUTE, NOW(), end_date) <= 60
        ");
        $stmt->execute([$one_hour_later]);
        $promotions_1h = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($promotions_1h as $promo) {
            if ($this->sendNotification($promo, '1h')) {
                $this->markNotificationSent($promo['id']);
                $notifications_sent++;
            }
        }
        
        return $notifications_sent;
    }
    
    /**
     * Восстановление первоначальных цен
     */
    private function restorePricesForExpiredPromotions() {
        $expired_promotions = $this->pdo->query("
            SELECT p.* 
            FROM promotions p 
            WHERE p.status = 'inactive' 
            AND p.auto_restore_prices = 1 
            AND p.original_prices IS NOT NULL
        ")->fetchAll(PDO::FETCH_ASSOC);
        
        $restored_count = 0;
        
        foreach ($expired_promotions as $promotion) {
            $original_prices = json_decode($promotion['original_prices'], true);
            
            foreach ($original_prices as $product_id => $original_price) {
                $stmt = $this->pdo->prepare("
                    UPDATE products 
                    SET price = ?, sale_price = NULL 
                    WHERE id = ?
                ");
                $stmt->execute([$original_price, $product_id]);
            }
            
            // Помечаем, что цены восстановлены
            $stmt = $this->pdo->prepare("
                UPDATE promotions 
                SET auto_restore_prices = 0 
                WHERE id = ?
            ");
            $stmt->execute([$promotion['id']]);
            
            $restored_count++;
        }
        
        return $restored_count;
    }
    
    /**
     * Сохранение оригинальных цен при создании акции
     */
    public function saveOriginalPrices($promotion_id, $product_ids) {
        $prices = [];
        
        foreach ($product_ids as $product_id) {
            $stmt = $this->pdo->prepare("SELECT price FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($product) {
                $prices[$product_id] = $product['price'];
            }
        }
        
        $stmt = $this->pdo->prepare("
            UPDATE promotions 
            SET original_prices = ? 
            WHERE id = ?
        ");
        $stmt->execute([json_encode($prices), $promotion_id]);
    }
    
    /**
     * Отправка уведомления (заглушка - в реальности интегрировать с email/telegram)
     */
    private function sendNotification($promotion, $type) {
        $time_left = '';
        $subject = '';
        
        switch ($type) {
            case '24h':
                $time_left = '24 часа';
                $subject = 'Акция скоро завершится';
                break;
            case '1h':
                $time_left = '1 час';
                $subject = 'СРОЧНО: Акция завершается через час!';
                break;
        }
        
        $message = "
            Уведомление о завершении акции:
            
            Акция: {$promotion['title']}
            Завершается через: {$time_left}
            Дата окончания: " . date('d.m.Y H:i', strtotime($promotion['end_date'])) . "
            
            Ссылка для управления: http://yourdomain.com/admin/promotions_admin.php
        ";
        
        // Здесь должна быть реальная отправка email/telegram
        $this->logNotification($promotion['id'], $subject, $message);
        
        return true;
    }
    
    private function markNotificationSent($promotion_id) {
        $stmt = $this->pdo->prepare("
            UPDATE promotions 
            SET notification_sent = 1 
            WHERE id = ?
        ");
        $stmt->execute([$promotion_id]);
    }
    
    private function logNotification($promotion_id, $subject, $message) {
        $stmt = $this->pdo->prepare("
            INSERT INTO notification_logs (promotion_id, subject, message, created_at) 
            VALUES (?, ?, ?, NOW())
        ");
        $stmt->execute([$promotion_id, $subject, $message]);
    }
}

// Создаем таблицу для логов уведомлений
$pdo->exec("
    CREATE TABLE IF NOT EXISTS notification_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        promotion_id INT,
        subject VARCHAR(255),
        message TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (promotion_id) REFERENCES promotions(id)
    )
");

// Запуск автоматизации
if (php_sapi_name() === 'cli') {
    $automation = new PromotionAutomation($pdo);
    
    $result = $automation->autoTogglePromotions();
    $notifications = $automation->sendExpirationNotifications();
    
    echo "Автоматизация завершена:\n";
    echo "Активировано акций: {$result['activated']}\n";
    echo "Деактивировано акций: {$result['deactivated']}\n";
    echo "Отправлено уведомлений: {$notifications}\n";
}
?>