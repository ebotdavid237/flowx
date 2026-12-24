<?php
require 'config.php';
require 'auth.php';

class TransactionManager {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    // Get all transactions for a user
    public function get_all_transactions($user_id, $limit = 20, $offset = 0) {
        $query = "SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("iii", $user_id, $limit, $offset);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $transactions = [];
        
        while ($row = $result->fetch_assoc()) {
            $transactions[] = $row;
        }
        
        return $transactions;
    }
    
    // Get transactions by type
    public function get_transactions_by_type($user_id, $type, $limit = 20) {
        $query = "SELECT * FROM transactions WHERE user_id = ? AND transaction_type = ? ORDER BY created_at DESC LIMIT ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("isi", $user_id, $type, $limit);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $transactions = [];
        
        while ($row = $result->fetch_assoc()) {
            $transactions[] = $row;
        }
        
        return $transactions;
    }
    
    // Get transaction by reference number
    public function get_transaction_by_reference($reference, $user_id) {
        $query = "SELECT * FROM transactions WHERE reference_number = ? AND user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("si", $reference, $user_id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    // Get user balance
    public function get_user_balance($user_id) {
        $query = "SELECT account_balance FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            return $user['account_balance'];
        }
        return 0;
    }
    
    // Get transaction statistics
    public function get_statistics($user_id) {
        $query = "SELECT 
                    transaction_type,
                    COUNT(*) as count,
                    SUM(amount) as total_amount
                  FROM transactions 
                  WHERE user_id = ?
                  GROUP BY transaction_type";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $stats = [];
        
        while ($row = $result->fetch_assoc()) {
            $stats[$row['transaction_type']] = [
                'count' => $row['count'],
                'total' => $row['total_amount']
            ];
        }
        
        return $stats;
    }
    
    // Get recent transactions summary
    public function get_recent_summary($user_id, $days = 30) {
        $query = "SELECT 
                    DATE(created_at) as transaction_date,
                    transaction_type,
                    COUNT(*) as count,
                    SUM(amount) as total_amount
                  FROM transactions 
                  WHERE user_id = ? 
                    AND created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
                  GROUP BY transaction_date, transaction_type
                  ORDER BY transaction_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $user_id, $days);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $summary = [];
        
        while ($row = $result->fetch_assoc()) {
            $summary[] = $row;
        }
        
        return $summary;
    }
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    header('Content-Type: application/json');
    
    if (!Auth::is_logged_in()) {
        echo json_encode(["success" => false, "message" => "Please login first"]);
        exit();
    }
    
    $user_id = Auth::get_user_id();
    $manager = new TransactionManager($conn);
    $action = $_POST['action'] ?? '';
    
    if ($action == 'get_all') {
        $limit = intval($_POST['limit'] ?? 20);
        $offset = intval($_POST['offset'] ?? 0);
        $transactions = $manager->get_all_transactions($user_id, $limit, $offset);
        echo json_encode(["success" => true, "data" => $transactions]);
        
    } elseif ($action == 'get_by_type') {
        $type = $_POST['type'] ?? '';
        $transactions = $manager->get_transactions_by_type($user_id, $type);
        echo json_encode(["success" => true, "data" => $transactions]);
        
    } elseif ($action == 'get_reference') {
        $reference = $_POST['reference'] ?? '';
        $transaction = $manager->get_transaction_by_reference($reference, $user_id);
        if ($transaction) {
            echo json_encode(["success" => true, "data" => $transaction]);
        } else {
            echo json_encode(["success" => false, "message" => "Transaction not found"]);
        }
        
    } elseif ($action == 'get_balance') {
        $balance = $manager->get_user_balance($user_id);
        echo json_encode(["success" => true, "balance" => $balance]);
        
    } elseif ($action == 'get_statistics') {
        $stats = $manager->get_statistics($user_id);
        echo json_encode(["success" => true, "data" => $stats]);
        
    } elseif ($action == 'get_summary') {
        $days = intval($_POST['days'] ?? 30);
        $summary = $manager->get_recent_summary($user_id, $days);
        echo json_encode(["success" => true, "data" => $summary]);
    }
    exit();
}
?>
