<?php
class Auth {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Регистрация пользователя
    public function register($name, $email, $password, $phone) {
        $query = "INSERT INTO users (name, email, password, phone) VALUES (:name, :email, :password, :phone)";
        $stmt = $this->conn->prepare($query);

        // Хэширование пароля
        $password_hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt->bindParam(":name", htmlspecialchars(strip_tags($name)));
        $stmt->bindParam(":email", htmlspecialchars(strip_tags($email)));
        $stmt->bindParam(":password", $password_hash);
        $stmt->bindParam(":phone", htmlspecialchars(strip_tags($phone)));

        return $stmt->execute();
    }

    // Авторизация
    public function login($email, $password) {
        $query = "SELECT id, password, name FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $row['password'])) {
                session_start();
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                return true;
            }
        }
        return false;
    }
}
?>