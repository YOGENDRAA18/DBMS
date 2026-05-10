<?php
include 'db.php';

$stmt = $conn->prepare("INSERT INTO spare_part (part_name, unit_price, stock_quantity) VALUES (?, ?, ?)");
$stmt->bind_param("sdi", $_POST['part_name'], $_POST['unit_price'], $_POST['stock_quantity']);

if ($stmt->execute()) {
    header("Location: spare.php?msg=Part added successfully");
} else {
    header("Location: spare.php?error=" . $conn->error);
}
$stmt->close();
$conn->close();
?>