<?php
class Favorite {
    private $conn;
    private $table_name = "favorites";

    public $id;
    public $user_id;
    public $product_id;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Метод проверки существования товара в избранном
    public function productExists() {
        $query = "SELECT id FROM " . $this->table_name . " 
                  WHERE user_id = ? AND product_id = ? 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->user_id);
        $stmt->bindParam(2, $this->product_id);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }

   public function create() {
        // Сначала проверяем, есть ли уже такая запись
        if ($this->productExists()) {
            return false;
        }
        
        // Устанавливаем текущее время
        $this->created_at = date('Y-m-d H:i:s');
        
        $query = "INSERT INTO " . $this->table_name . " 
                SET user_id=:user_id, product_id=:product_id, created_at=:created_at";
        
        $stmt = $this->conn->prepare($query);
        
        // Очистка данных
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->product_id = htmlspecialchars(strip_tags($this->product_id));
        $this->created_at = htmlspecialchars(strip_tags($this->created_at));
        
        // Привязка значений
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":product_id", $this->product_id);
        $stmt->bindParam(":created_at", $this->created_at);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Удаление из избранного
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " 
                 WHERE user_id = :user_id AND product_id = :product_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":product_id", $this->product_id);

        return $stmt->execute();
    }

    // Проверка, есть ли товар в избранном
    public function isFavorite() {
        $query = "SELECT id FROM " . $this->table_name . " 
                 WHERE user_id = :user_id AND product_id = :product_id 
                 LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":product_id", $this->product_id);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    // Получение избранных товаров пользователя
    public function getUserFavorites() {
        $query = "SELECT p.*, f.id as favorite_id 
                  FROM " . $this->table_name . " f
                  INNER JOIN products p ON f.product_id = p.id
                  WHERE f.user_id = :user_id 
                  ORDER BY f.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->execute();

        return $stmt;
    }

    // Получение количества избранных товаров
    public function getCount() {
        $query = "SELECT COUNT(*) as count FROM " . $this->table_name . " 
                 WHERE user_id = :user_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['count'];
    }
}
?>