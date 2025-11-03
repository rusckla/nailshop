<?php
class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $first_name;
    public $last_name;
    public $email;
    public $phone;
    public $password;
    public $birthdate;
    public $newsletter;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Регистрация пользователя
    public function register() {
        $query = "INSERT INTO " . $this->table_name . "
                SET first_name=:first_name, last_name=:last_name, email=:email, 
                    phone=:phone, password=:password, birthdate=:birthdate, newsletter=:newsletter";

        $stmt = $this->conn->prepare($query);

        // Очистка данных
        $this->first_name = htmlspecialchars(strip_tags($this->first_name));
        $this->last_name = htmlspecialchars(strip_tags($this->last_name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->password = htmlspecialchars(strip_tags($this->password));
        $this->birthdate = htmlspecialchars(strip_tags($this->birthdate));

        // Хеширование пароля
        $this->password = password_hash($this->password, PASSWORD_DEFAULT);

        // Привязка значений
        $stmt->bindParam(":first_name", $this->first_name);
        $stmt->bindParam(":last_name", $this->last_name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":password", $this->password);
        $stmt->bindParam(":birthdate", $this->birthdate);
        $stmt->bindParam(":newsletter", $this->newsletter);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    // Вход пользователя
    public function login($email, $password) {
        $query = "SELECT id, first_name, last_name, email, phone, password, birthdate, newsletter 
                FROM " . $this->table_name . " 
                WHERE email = :email 
                LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if(password_verify($password, $row['password'])) {
                $this->id = $row['id'];
                $this->first_name = $row['first_name'];
                $this->last_name = $row['last_name'];
                $this->email = $row['email'];
                $this->phone = $row['phone'];
                $this->birthdate = $row['birthdate'];
                $this->newsletter = $row['newsletter'];
                
                return true;
            }
        }
        return false;
    }

    // Проверка существования email
    public function emailExists() {
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        
        // Очищаем email перед проверкой
        $email = htmlspecialchars(strip_tags($this->email));
        $stmt->bindParam(":email", $email);
        
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }

    // Обновление профиля
    public function update() {
        $query = "UPDATE " . $this->table_name . "
                SET first_name = :first_name,
                    last_name = :last_name,
                    email = :email,
                    phone = :phone,
                    birthdate = :birthdate,
                    newsletter = :newsletter
                WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":first_name", $this->first_name);
        $stmt->bindParam(":last_name", $this->last_name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":birthdate", $this->birthdate);
        $stmt->bindParam(":newsletter", $this->newsletter);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    // Проверка текущего пароля
    public function verifyPassword($password) {
        $query = "SELECT password FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return password_verify($password, $row['password']);
    }

    // Смена пароля с проверкой текущего пароля
    public function changePassword($current_password, $new_password) {
        // Проверяем текущий пароль
        if(!$this->verifyPassword($current_password)) {
            return false;
        }
        
        $query = "UPDATE " . $this->table_name . " SET password = :password WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt->bindParam(":password", $hashed_password);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    // Получение пользователя по ID
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            $this->first_name = $row['first_name'];
            $this->last_name = $row['last_name'];
            $this->email = $row['email'];
            $this->phone = $row['phone'];
            $this->birthdate = $row['birthdate'];
            $this->newsletter = $row['newsletter'];
            $this->created_at = $row['created_at'];
            return true;
        }
        return false;
    }
}
?>