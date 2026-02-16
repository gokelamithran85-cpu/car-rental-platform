<?php
require_once __DIR__ . '/db_connection.php';

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function login($username, $password) {
        $conn = $this->db->getConnection();
        $username = $this->db->escapeString($username);
        
        $query = "SELECT * FROM users WHERE username = '$username' OR email = '$username'";
        $result = $conn->query($query);
        
        if ($result && $result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['logged_in'] = true;
                return true;
            }
        }
        return false;
    }
    
    public function register($data) {
        $conn = $this->db->getConnection();
        
        $username = $this->db->escapeString($data['username']);
        $email = $this->db->escapeString($data['email']);
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        $full_name = $this->db->escapeString($data['full_name']);
        $phone = $this->db->escapeString($data['phone']);
        
        $query = "INSERT INTO users (username, email, password, full_name, phone) 
                  VALUES ('$username', '$email', '$password', '$full_name', '$phone')";
        
        return $conn->query($query);
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    public function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }
    
    public function logout() {
        session_destroy();
        return true;
    }
    
    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            $conn = $this->db->getConnection();
            $user_id = $_SESSION['user_id'];
            $query = "SELECT * FROM users WHERE user_id = $user_id";
            $result = $conn->query($query);
            return $result->fetch_assoc();
        }
        return null;
    }
    
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: ' . SITE_URL . 'login.php');
            exit();
        }
    }
    
    public function requireAdmin() {
        $this->requireLogin();
        if (!$this->isAdmin()) {
            header('Location: ' . SITE_URL . 'index.php');
            exit();
        }
    }
}
?>