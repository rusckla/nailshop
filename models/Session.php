<?php
class Session {
    private $conn;
    private $table_name = "sessions";

    public $id;
    public $user_id;
    public $token;
    public $expires_at;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Создание сессии
    public function create() {
        // Удаляем старые сессии пользователя
        $this->deleteByUser();

        $query = "INSERT INTO " . $this->table_name . "
                SET user_id=:user_id, token=:token, expires_at=:expires_at";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":token", $this->token);
        $stmt->bindParam(":expires_at", $this->expires_at);

        return $stmt->execute();
    }

    // Проверка валидности сессии
    public function isValid() {
        $query = "SELECT user_id FROM " . $this->table_name . " 
                 WHERE token = :token AND expires_at > NOW() 
                 LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":token", $this->token);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->user_id = $row['user_id'];
            return true;
        }
        return false;
    }

    // Удаление сессии по токену
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE token = :token";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":token", $this->token);
        return $stmt->execute();
    }

    // Удаление всех сессий пользователя
    public function deleteByUser() {
        $query = "DELETE FROM " . $this->table_name . " WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $this->user_id);
        return $stmt->execute();
    }

    // Очистка просроченных сессий
    public function cleanup() {
        $query = "DELETE FROM " . $this->table_name . " WHERE expires_at <= NOW()";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute();
    }
}
?>