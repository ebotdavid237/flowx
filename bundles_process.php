<?php
require 'config.php';
require 'auth.php';

class Bundles {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    // Get all available bundles
    public function get_bundles($network = null, $category = null) {
        $query = "SELECT * FROM bundles WHERE is_active = TRUE";
        $params = [];
        $types = "";
        
        if ($network) {
            $query .= " AND network = ?";
            $params[] = $network;
            $types .= "s";
        }
        
        if ($category) {
            $query .= " AND category = ?";
            $params[] = $category;
            $types .= "s";
        }
        
        $query .= " ORDER BY network, price";
        
        $stmt = $this->conn->prepare($query);
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        $bundles = [];
        while ($row = $result->fetch_assoc()) {
            $bundles[] = $row;
        }
        
        return $bundles;
    }
    
    // Purchase bundle
    public function purchase_bundle($user_id, $bundle_id, $phone_number) {
        // Validate bundle
        $bundle_query = "SELECT * FROM bundles WHERE id = ? AND is_active = TRUE";
        $stmt = $this->conn->prepare($bundle_query);
        $stmt->bind_param("i", $bundle_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 0) {
            return ["success" => false, "message" => "Bundle not found"];
        }
        
        $bundle = $result->fetch_assoc();
        $price = $bundle['price'];
        
        // Check user balance
        $balance_query = "SELECT account_balance FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($balance_query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $balance_result = $stmt->get_result();
        $user = $balance_result->fetch_assoc();
        
        if ($user['account_balance'] < $price) {
            return ["success" => false, "message" => "Insufficient balance. Bundle costs " . $price];
        }
        
        // Generate reference number
        $reference = "BND" . date("YmdHis") . rand(1000, 9999);
        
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
            
            $trans_type = "bundle";
            $status = "completed";
            $description = $bundle['bundle_name'] . " (" . $bundle['data_volume'] . ") - Valid for " . $bundle['validity'];
            
            $stmt = $this->conn->prepare($insert_query);
            $stmt->bind_param("isssdsss", $user_id, $trans_type, $bundle['network'], $price, $phone_number, $status, $reference, $description);
            $stmt->execute();
            
            $this->conn->commit();
            
            return [
                "success" => true,
                "message" => "Bundle purchased successfully",
                "reference" => $reference,
                "bundle_name" => $bundle['bundle_name'],
                "data_volume" => $bundle['data_volume'],
                "validity" => $bundle['validity'],
                "network" => $bundle['network'],
                "phone" => $phone_number,
                "price_paid" => $price
            ];
            
        } catch (Exception $e) {
            $this->conn->rollback();
            return ["success" => false, "message" => "Purchase failed: " . $e->getMessage()];
        }
    }
    
    // Get bundle history
    public function get_history($user_id, $limit = 10) {
        $query = "SELECT * FROM transactions WHERE user_id = ? AND transaction_type = 'bundle' ORDER BY created_at DESC LIMIT ?";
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
    
    $bundles = new Bundles($conn);
    $action = $_POST['action'] ?? '';
    
    if ($action == 'get_bundles') {
        $network = $_POST['network'] ?? null;
        $category = $_POST['category'] ?? null;
        $bundle_list = $bundles->get_bundles($network, $category);
        echo json_encode(["success" => true, "data" => $bundle_list]);
    } elseif ($action == 'purchase') {
        if (!Auth::is_logged_in()) {
            echo json_encode(["success" => false, "message" => "Please login first"]);
            exit();
        }
        
        $response = $bundles->purchase_bundle(
            Auth::get_user_id(),
            intval($_POST['bundle_id'] ?? 0),
            $_POST['phone_number'] ?? ''
        );
        echo json_encode($response);
    } elseif ($action == 'history') {
        if (!Auth::is_logged_in()) {
            echo json_encode(["success" => false, "message" => "Please login first"]);
            exit();
        }
        
        $transactions = $bundles->get_history(Auth::get_user_id());
        echo json_encode(["success" => true, "data" => $transactions]);
    }
    exit();
}
?>
