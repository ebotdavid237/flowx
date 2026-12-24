<?php
require 'config.php';
require 'auth.php';

class Airtime {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    // Get available airtime options
    public function get_airtime_options() {
        $query = "SELECT * FROM airtime WHERE is_active = TRUE ORDER BY network, amount";
        $result = $this->conn->query($query);
        
        $options = [];
        while ($row = $result->fetch_assoc()) {
            $options[] = $row;
        }
        
        return $options;
    }
    
    // Purchase airtime
    public function purchase_airtime($user_id, $network, $amount, $phone_number) {
        // Validate input
        if (empty($network) || empty($amount) || empty($phone_number)) {
            return ["success" => false, "message" => "All fields are required"];
        }
        
        // Get airtime price
        $price_query = "SELECT price FROM airtime WHERE network = ? AND amount = ? AND is_active = TRUE";
        $stmt = $this->conn->prepare($price_query);
        $stmt->bind_param("ss", $network, $amount);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 0) {
            return ["success" => false, "message" => "Airtime option not found"];
        }
        
        $airtime = $result->fetch_assoc();
        $price = $airtime['price'];
        
        // Check user balance
        $balance_query = "SELECT account_balance FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($balance_query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $balance_result = $stmt->get_result();
        $user = $balance_result->fetch_assoc();
        
        if ($user['account_balance'] < $price) {
            return ["success" => false, "message" => "Insufficient balance. You need " . $price];
        }
        
        // Generate reference number
        $reference = "AIR" . date("YmdHis") . rand(1000, 9999);
        
        // Process purchase
        $this->conn->begin_transaction();
        
        try {
            // Deduct from account
            $deduct_query = "UPDATE users SET account_balance = account_balance - ? WHERE id = ?";
            $stmt = $this->conn->prepare($deduct_query);
            $stmt->bind_param("di", $price, $user_id);
            $stmt->execute();
            
            // Record transaction
            $insert_query = "INSERT INTO transactions (user_id, transaction_type, sender_network, amount, recipient_phone, status, reference_number, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
            $trans_type = "airtime";
            $status = "completed";
            $description = $amount . " airtime on " . $network;
            
            $stmt = $this->conn->prepare($insert_query);
            $stmt->bind_param("isssdsss", $user_id, $trans_type, $network, $price, $phone_number, $status, $reference, $description);
            $stmt->execute();
            
            $this->conn->commit();
            
            return [
                "success" => true,
                "message" => "Airtime purchase successful",
                "reference" => $reference,
                "amount" => $amount,
                "network" => $network,
                "phone" => $phone_number,
                "price_paid" => $price
            ];
            
        } catch (Exception $e) {
            $this->conn->rollback();
            return ["success" => false, "message" => "Purchase failed: " . $e->getMessage()];
        }
    }
    
    // Get airtime history
    public function get_history($user_id, $limit = 10) {
        $query = "SELECT * FROM transactions WHERE user_id = ? AND transaction_type = 'airtime' ORDER BY created_at DESC LIMIT ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $user_id, $limit);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $transactions = [];
        
        while ($row = $result->fetch_assoc()) {
            $transactions[] = $row;
        }
        
        return $transactions;
    }
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    header('Content-Type: application/json');
    
    $airtime = new Airtime($conn);
    $action = $_POST['action'] ?? '';
    
    if ($action == 'get_options') {
        $options = $airtime->get_airtime_options();
        echo json_encode(["success" => true, "data" => $options]);
    } elseif ($action == 'purchase') {
        if (!Auth::is_logged_in()) {
            echo json_encode(["success" => false, "message" => "Please login first"]);
            exit();
        }
        
        $response = $airtime->purchase_airtime(
            Auth::get_user_id(),
            $_POST['network'] ?? '',
            $_POST['amount'] ?? '',
            $_POST['phone_number'] ?? ''
        );
        echo json_encode($response);
    } elseif ($action == 'history') {
        if (!Auth::is_logged_in()) {
            echo json_encode(["success" => false, "message" => "Please login first"]);
            exit();
        }
        
        $transactions = $airtime->get_history(Auth::get_user_id());
        echo json_encode(["success" => true, "data" => $transactions]);
    }
    exit();
}
?>
