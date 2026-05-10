<?php
include 'db.php';

$new_total = $_POST['labor_cost']; // Simplified - would need to recalculate parts

$stmt = $conn->prepare("UPDATE service_record SET service_date=?, description=?, labor_cost=?, total_service_cost=? WHERE service_record_id=?");
$stmt->bind_param("ssddi", $_POST['service_date'], $_POST['description'], $_POST['labor_cost'], $_POST['labor_cost'], $_POST['service_record_id']);

$stmt->execute();
header("Location: service_record.php?msg=Service updated");
$stmt->close();
$conn->close();
?>