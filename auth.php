<?php
session_start();
require_once 'config.php';

class Auth {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    public function register($username, $email, $password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $this->conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashed_password);
        
        if ($stmt->execute()) {
            // Kirim email notifikasi
            $this->sendEmail($email, "Welcome to JPM Grup", "Selamat datang di JPM Grup! Akun Anda telah berhasil didaftarkan.");
            return ['success' => true, 'message' => 'Registrasi berhasil'];
        } else {
            return ['success' => false, 'message' => 'Username atau email sudah terdaftar'];
        }
    }
    
    public function login($username, $password) {
        $stmt = $this->conn->prepare("SELECT id, username, email, password, role FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['role'] = $row['role'];
                return ['success' => true, 'message' => 'Login berhasil', 'role' => $row['role']];
            }
        }
        
        return ['success' => false, 'message' => 'Username atau password salah'];
    }
    
    public function loginWithGoogle($google_id, $email, $name) {
        // Cek apakah user sudah ada
        $stmt = $this->conn->prepare("SELECT id, username, email, role FROM users WHERE google_id = ? OR email = ?");
        $stmt->bind_param("ss", $google_id, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            return ['success' => true];
        } else {
            // Buat user baru
            $username = explode('@', $email)[0];
            $stmt = $this->conn->prepare("INSERT INTO users (username, email, google_id) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $google_id);
            
            if ($stmt->execute()) {
                $user_id = $this->conn->insert_id;
                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $username;
                $_SESSION['role'] = 'free';
                return ['success' => true];
            }
        }
        
        return ['success' => false];
    }
    
    private function sendEmail($to, $subject, $message) {
        // Gunakan PHPMailer atau fungsi mail()
        $headers = "From: admin@jpmgrup.com\r\n";
        $headers .= "Reply-To: admin@jpmgrup.com\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();
        
        mail($to, $subject, $message, $headers);
    }
}

// Handle request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $auth = new Auth($conn);
    $action = $_POST['action'] ?? '';
    
    if ($action == 'register') {
        $result = $auth->register($_POST['username'], $_POST['email'], $_POST['password']);
        echo json_encode($result);
    } elseif ($action == 'login') {
        $result = $auth->login($_POST['username'], $_POST['password']);
        echo json_encode($result);
    }
}
?>