<?php
include 'db.php';

// Check if form was submitted
if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: service_record.php");
    exit;
}

// Validate required fields
if(empty($_POST['vehicle_id']) || empty($_POST['service_date'])) {
    header("Location: service_record.php?error=Vehicle and Service Date are required");
    exit;
}

// Start transaction
$conn->begin_transaction();

try {
    // Insert service record
    $vehicle_id = $_POST['vehicle_id'];
    $service_date = $_POST['service_date'];
    $description = $_POST['description'] ?? '';
    $labor_cost = floatval($_POST['labor_cost'] ?? 0);
    $total_service_cost = floatval($_POST['total_service_cost'] ?? 0);
    
    $stmt = $conn->prepare("INSERT INTO service_record (vehicle_id, service_date, description, labor_cost, total_service_cost) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issdd", $vehicle_id, $service_date, $description, $labor_cost, $total_service_cost);
    
    if(!$stmt->execute()) {
        throw new Exception("Failed to insert service record: " . $stmt->error);
    }
    
    $service_record_id = $conn->insert_id;
    
    // Insert parts and update stock
    if(isset($_POST['part_id']) && is_array($_POST['part_id'])) {
        for($i = 0; $i < count($_POST['part_id']); $i++) {
            $part_id = $_POST['part_id'][$i];
            $quantity = intval($_POST['quantity'][$i] ?? 0);
            
            // Skip if no part selected or quantity is 0
            if(empty($part_id) || $quantity <= 0) {
                continue;
            }
            
            // Get unit price and current stock
            $price_query = $conn->prepare("SELECT unit_price, stock_quantity FROM spare_part WHERE spare_part_id = ?");
            $price_query->bind_param("i", $part_id);
            $price_query->execute();
            $price_result = $price_query->get_result();
            
            if($price_result->num_rows === 0) {
                throw new Exception("Part ID $part_id not found");
            }
            
            $part_data = $price_result->fetch_assoc();
            $unit_price = $part_data['unit_price'];
            $current_stock = $part_data['stock_quantity'];
            
            // Check stock availability
            if($quantity > $current_stock) {
                throw new Exception("Insufficient stock for part. Available: $current_stock, Requested: $quantity");
            }
            
            // Insert into service_parts
            $part_stmt = $conn->prepare("INSERT INTO service_parts (service_record_id, spare_part_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
            $part_stmt->bind_param("iiid", $service_record_id, $part_id, $quantity, $unit_price);
            
            if(!$part_stmt->execute()) {
                throw new Exception("Failed to insert service part: " . $part_stmt->error);
            }
            
            // Update stock
            $update_stmt = $conn->prepare("UPDATE spare_part SET stock_quantity = stock_quantity - ? WHERE spare_part_id = ?");
            $update_stmt->bind_param("ii", $quantity, $part_id);
            
            if(!$update_stmt->execute()) {
                throw new Exception("Failed to update stock: " . $update_stmt->error);
            }
        }
    }
    
    // Commit transaction
    $conn->commit();
    
    header("Location: service_record.php?msg=Service record added successfully");
    exit;
    
} catch(Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    header("Location: service_record.php?error=" . urlencode($e->getMessage()));
    exit;
}
?>