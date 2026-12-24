<?php
require 'config.php';

class Auth {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    // User Registration
    public function register($username, $email, $password, $full_name, $phone) {
        // Validate input
        if (empty($username) || empty($email) || empty($password)) {
            return ["success" => false, "message" => "All fields are required"];
        }
        
        // Check if user already exists
        $check_query = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($check_query);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        
        if ($stmt->get_result()->num_rows > 0) {
            return ["success" => false, "message" => "Username or email already exists"];
        }
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        
        // Insert user
        $insert_query = "INSERT INTO users (username, email, password, full_name, phone) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($insert_query);
        $stmt->bind_param("sssss", $username, $email, $hashed_password, $full_name, $phone);
        
        if ($stmt->execute()) {
            session_regenerate_id(true);
            return ["success" => true, "message" => "Registration successful! Please login."];
        } else {
            return ["success" => false, "message" => "Registration failed. Please try again."];
        }
    }
    
    // User Login
    public function login($username, $password) {
        if (empty($username) || empty($password)) {
            return ["success" => false, "message" => "Username and password required"];
        }
        
        $query = "SELECT id, username, email, password, account_balance, status FROM users WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 0) {
            return ["success" => false, "message" => "Invalid username or password"];
        }
        
        $user = $result->fetch_assoc();
        
        if ($user['status'] != 'active') {
            return ["success" => false, "message" => "Your account is " . $user['status']];
        }
        
        if (password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['balance'] = $user['account_balance'];
            $_SESSION['remember_me'] = !empty($_POST['remember_me']);

            if ($_SESSION['remember_me']) {
                setcookie('flowx_remember', '1', [
                    'expires' => time() + 2592000,
                    'path' => '/',
                    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);
            } else {
                setcookie('flowx_remember', '', time() - 3600, '/');
            }
            
            return ["success" => true, "message" => "Login successful", "redirect" => "dashboard.php"];
        } else {
            return ["success" => false, "message" => "Invalid username or password"];
        }
    }
    
    // Logout
    public function logout() {
        session_unset();
        session_destroy();
        setcookie('flowx_remember', '', time() - 3600, '/');
        return ["success" => true, "message" => "Logout successful"];
    }
    
    // Check if user is logged in
    public static function is_logged_in() {
        return isset($_SESSION['user_id']);
    }
    
    // Get current user ID
    public static function get_user_id() {
        return $_SESSION['user_id'] ?? null;
    }
    
    // Get current user info
    public static function get_user_info() {
        return [
            'id' => $_SESSION['user_id'] ?? null,
            'username' => $_SESSION['username'] ?? null,
            'email' => $_SESSION['email'] ?? null,
            'balance' => $_SESSION['balance'] ?? 0
        ];
    }
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] == 'POST' && in_array($_POST['action'] ?? '', ['register', 'login', 'logout'], true)) {
    header('Content-Type: application/json');
    
    $auth = new Auth($conn);
    $action = $_POST['action'] ?? '';
    
    if ($action == 'register') {
        $response = $auth->register(
            $_POST['username'] ?? '',
            $_POST['email'] ?? '',
            $_POST['password'] ?? '',
            $_POST['full_name'] ?? '',
            $_POST['phone'] ?? ''
        );
        echo json_encode($response);
    } elseif ($action == 'login') {
        $response = $auth->login(
            $_POST['username'] ?? '',
            $_POST['password'] ?? ''
        );
        echo json_encode($response);
    } elseif ($action == 'logout') {
        $response = $auth->logout();
        if ($response['success']) {
            header('Location: login.php', true, 303);
        } else {
            echo json_encode($response);
        }
    }
    exit();
}
?>
