<?php
include 'db.php';

$stmt = $conn->prepare("UPDATE vehicle SET cus_id=?, vehicle_number=?, vehicle_type=?, model=?, year_of_make=? WHERE vehicle_id=?");
$stmt->bind_param("issssi", $_POST['cus_id'], $_POST['vehicle_number'], $_POST['vehicle_type'], $_POST['model'], $_POST['year_of_make'], $_POST['vehicle_id']);

$stmt->execute();
header("Location: vehicle.php?msg=Vehicle updated");
$stmt->close();
$conn->close();
?>