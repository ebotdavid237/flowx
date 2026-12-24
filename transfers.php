<?php
require 'config.php';
require 'auth.php';

class Transfers {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    // Process money transfer
    public function process_transfer($user_id, $sender_network, $receiver_network, $amount, $recipient_phone, $recipient_name) {
        $allowed_networks = ['MTN', 'Orange'];
        if (empty($sender_network) || empty($receiver_network) || empty($amount) || empty($recipient_phone) || empty($recipient_name)) {
            return ["success" => false, "message" => "All fields are required"];
        }
        if (!in_array($sender_network, $allowed_networks, true) || !in_array($receiver_network, $allowed_networks, true) || $sender_network === $receiver_network) {
            return ["success" => false, "message" => "Choose two different supported networks"];
        }
        if ($amount < 100 || $amount > 1000000) {
            return ["success" => false, "message" => "Transfer amount must be between 100 and 1,000,000 FCFA"];
        }
        if (!preg_match('/^(?:\+?237)?6[0-9]{8}$/', preg_replace('/\s+/', '', $recipient_phone))) {
            return ["success" => false, "message" => "Enter a valid Cameroon recipient phone number"];
        }
        if (mb_strlen(trim($recipient_name)) < 2 || mb_strlen(trim($recipient_name)) > 100) {
            return ["success" => false, "message" => "Enter a valid recipient name"];
        }
        
        // Generate reference number
        $reference = "TRF" . date("YmdHis") . rand(1000, 9999);
        
        // Start transaction
        $this->conn->begin_transaction();
        
        try {
            // Deduct from sender
            $deduct_query = "UPDATE users SET account_balance = account_balance - ? WHERE id = ? AND account_balance >= ?";
            $stmt = $this->conn->prepare($deduct_query);
            $stmt->bind_param("did", $amount, $user_id, $amount);
            $stmt->execute();
            if ($stmt->affected_rows !== 1) {
                throw new Exception('Insufficient balance');
            }
            
            // Record transaction
            $insert_query = "INSERT INTO transactions (user_id, transaction_type, sender_network, receiver_network, amount, recipient_phone, recipient_name, status, reference_number, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $trans_type = "transfer";
            $status = "completed";
            $description = "Transfer from " . $sender_network . " to " . $receiver_network;
            
            $stmt = $this->conn->prepare($insert_query);
            $stmt->bind_param("isssdsssss", $user_id, $trans_type, $sender_network, $receiver_network, $amount, $recipient_phone, $recipient_name, $status, $reference, $description);
            $stmt->execute();
            
            // Commit transaction
            $this->conn->commit();
            
            return [
                "success" => true,
                "message" => "Transfer successful",
                "reference" => $reference,
                "amount" => $amount,
                "recipient" => $recipient_phone
            ];
            
        } catch (Exception $e) {
            $this->conn->rollback();
            return ["success" => false, "message" => "Transfer failed: " . $e->getMessage()];
        }
    }
    
    // Get transfer history
    public function get_history($user_id, $limit = 10) {
        $query = "SELECT * FROM transactions WHERE user_id = ? AND transaction_type = 'transfer' ORDER BY created_at DESC LIMIT ?";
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
    
    // Validate phone number
    public function validate_phone($phone) {
        // Basic validation - adjust regex based on your region
        return preg_match('/^(\+?233|0)[0-9]{9}$/', $phone);
    }
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    header('Content-Type: application/json');
    
    if (!Auth::is_logged_in()) {
        echo json_encode(["success" => false, "message" => "Please login first"]);
        exit();
    }
    
    $transfers = new Transfers($conn);
    $user_id = Auth::get_user_id();
    $action = $_POST['action'] ?? '';
    
    if ($action == 'transfer') {
        $response = $transfers->process_transfer(
            $user_id,
            $_POST['sender_network'] ?? '',
            $_POST['receiver_network'] ?? '',
            floatval($_POST['amount'] ?? 0),
            $_POST['recipient_phone'] ?? '',
            $_POST['recipient_name'] ?? ''
        );
        echo json_encode($response);
    } elseif ($action == 'history') {
        $transactions = $transfers->get_history($user_id);
        echo json_encode(["success" => true, "data" => $transactions]);
    }
    exit();
}
?>
