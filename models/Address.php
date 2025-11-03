<?php
class Address {
    private $conn;
    private $table_name = "addresses";

    public $id;
    public $user_id;
    public $title;
    public $address;
    public $is_default;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Создание адреса
    public function create() {
        // Если устанавливается как адрес по умолчанию, снимаем флаг с других адресов
        if($this->is_default) {
            $this->unsetDefaultAddresses();
        }

        $query = "INSERT INTO " . $this->table_name . "
                SET user_id=:user_id, title=:title, address=:address, is_default=:is_default";

        $stmt = $this->conn->prepare($query);

        // Очистка данных
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->address = htmlspecialchars(strip_tags($this->address));

        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":address", $this->address);
        $stmt->bindParam(":is_default", $this->is_default);

        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // Получение всех адресов пользователя
    public function readByUser() {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE user_id = :user_id 
                 ORDER BY is_default DESC, created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->execute();

        return $stmt;
    }

    // Удаление адреса
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " 
                 WHERE id = :id AND user_id = :user_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":user_id", $this->user_id);

        return $stmt->execute();
    }

    // Установка адреса по умолчанию
    public function setDefault() {
        // Сначала снимаем флаг со всех адресов пользователя
        $this->unsetDefaultAddresses();

        // Устанавливаем флаг для текущего адреса
        $query = "UPDATE " . $this->table_name . "
                SET is_default = 1
                WHERE id = :id AND user_id = :user_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":user_id", $this->user_id);

        return $stmt->execute();
    }

    // Снятие флага "по умолчанию" со всех адресов пользователя
    private function unsetDefaultAddresses() {
        $query = "UPDATE " . $this->table_name . " 
                 SET is_default = 0 
                 WHERE user_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $this->user_id);
        return $stmt->execute();
    }
}
?>