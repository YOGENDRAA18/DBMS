<?php
include 'db.php';

$stmt = $conn->prepare("INSERT INTO vehicle (cus_id, vehicle_number, vehicle_type, model, year_of_make) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("isssi", $_POST['cus_id'], $_POST['vehicle_number'], $_POST['vehicle_type'], $_POST['model'], $_POST['year_of_make']);

if ($stmt->execute()) {
    header("Location: vehicle.php?msg=Vehicle registered successfully");
} else {
    header("Location: vehicle.php?error=" . $conn->error);
}
$stmt->close();
$conn->close();
?>