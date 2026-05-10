<?php
include 'db.php';

$stmt = $conn->prepare("UPDATE spare_part SET part_name=?, unit_price=?, stock_quantity=? WHERE spare_part_id=?");
$stmt->bind_param("sdii", $_POST['part_name'], $_POST['unit_price'], $_POST['stock_quantity'], $_POST['spare_part_id']);

$stmt->execute();
header("Location: spare.php?msg=Part updated");
$stmt->close();
$conn->close();
?>