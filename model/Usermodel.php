<?php
require_once __DIR__ . '/../config/Database.php';

class UserModel {
    private $conn;
    private $table_name = "users";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Register a new user with role
    public function registerUserWithRole($fullname, $email, $username, $password, $role) {
        // Check if email or username already exists
        if ($this->isEmailExists($email)) {
            return ['status' => false, 'message' => 'Email already exists.'];
        }
        if ($this->isUsernameExists($username)) {
            return ['status' => false, 'message' => 'Username already exists.'];
        }

        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO " . $this->table_name . " 
                  SET fullname = :fullname, email = :email, username = :username, password = :password, role = :role";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':fullname', $fullname);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':role', $role);

        if ($stmt->execute()) {
            return ['status' => true, 'message' => 'User registered successfully.'];
        } else {
            return ['status' => false, 'message' => 'Registration failed. Please try again.'];
        }
    }

    // Check if email exists
    public function isEmailExists($email) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    // Check if username exists
    public function isUsernameExists($username) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    // Get user by username or email (for login)
    public function getUserByUsernameOrEmail($usernameOrEmail) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :identifier OR email = :identifier LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':identifier', $usernameOrEmail);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Get user by username or email and role (for login with role)
    public function getUserByUsernameOrEmailAndRole($usernameOrEmail, $role) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE (username = :identifier OR email = :identifier) AND role = :role LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':identifier', $usernameOrEmail);
        $stmt->bindParam(':role', $role);
        $stmt->execute();
        return $stmt->fetch();
    }
}
?>
