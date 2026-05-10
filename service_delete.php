<?php
include 'db.php';

$id = $_GET['id'];

// Start transaction
$conn->begin_transaction();

try {
    // Get parts used to restore stock
    $parts = $conn->query("SELECT spare_part_id, quantity FROM service_parts WHERE service_record_id = $id");
    while($part = $parts->fetch_assoc()) {
        $conn->query("UPDATE spare_part SET stock_quantity = stock_quantity + {$part['quantity']} WHERE spare_part_id = {$part['spare_part_id']}");
    }
    
    // Delete service record (cascade will delete service_parts)
    $conn->query("DELETE FROM service_record WHERE service_record_id = $id");
    
    $conn->commit();
    header("Location: service_record.php?msg=Service record deleted");
} catch(Exception $e) {
    $conn->rollback();
    header("Location: service_record.php?error=" . $e->getMessage());
}
?>