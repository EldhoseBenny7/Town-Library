<?php
class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function register($first, $last, $email, $password, $role = 'user') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (first_name, last_name, email, password_hash, role) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);

        try {
            return $stmt->execute([$first, $last, $email, $hash, $role]);
        } catch (PDOException $e) {
    
            if ($e->getCode() === '23000') {
                return false; 
            }
            throw $e; // R
        }
    }

    public function login($email, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password_hash'])) {
            return $user;
        }
        return false;
    }
}
?>
