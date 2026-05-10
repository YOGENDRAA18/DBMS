<?php
include 'db.php';

// Get the service total
$service_id = $_POST['service_record_id'];
$service_result = $conn->query("SELECT total_service_cost FROM service_record WHERE service_record_id = $service_id");
$service = $service_result->fetch_assoc();
$total_amount = $service['total_service_cost'];

$stmt = $conn->prepare("INSERT INTO bill (service_record_id, bill_date, total_amount, payment_status) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isds", $_POST['service_record_id'], $_POST['bill_date'], $total_amount, $_POST['payment_status']);

if ($stmt->execute()) {
    header("Location: bill.php?msg=Bill generated successfully");
} else {
    header("Location: bill.php?error=" . $conn->error);
}
$stmt->close();
$conn->close();
?>