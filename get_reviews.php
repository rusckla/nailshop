<?php
header('Content-Type: application/json; charset=utf-8');
session_start();

require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

if(!isset($_GET['product_id']) || empty($_GET['product_id'])) {
    echo json_encode(['success' => false, 'message' => 'Product ID not provided']);
    exit;
}

$product_id = (int)$_GET['product_id'];

try {
    // Получаем отзывы из базы данных - УБРАЛ ФИЛЬТРАЦИЮ ПО СТАТУСУ
    $stmt = $db->prepare("
        SELECT r.*, u.first_name, u.last_name 
        FROM reviews r 
        LEFT JOIN users u ON r.user_id = u.id 
        WHERE r.product_id = ? 
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$product_id]);
    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Форматируем данные для ответа
    $formattedReviews = [];
    foreach($reviews as $review) {
        $formattedReviews[] = [
            'id' => $review['id'],
            'user_name' => $review['first_name'] . ($review['last_name'] ? ' ' . mb_substr($review['last_name'], 0, 1) . '.' : ''),
            'rating' => (int)$review['rating'],
            'comment' => htmlspecialchars($review['comment']),
            'status' => $review['status'],
            'created_at' => $review['created_at']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'reviews' => $formattedReviews,
        'total' => count($formattedReviews)
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>