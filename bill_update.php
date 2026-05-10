<?php
include 'db.php';

$stmt = $conn->prepare("UPDATE bill SET bill_date=?, payment_status=? WHERE bill_id=?");
$stmt->bind_param("ssi", $_POST['bill_date'], $_POST['payment_status'], $_POST['bill_id']);

$stmt->execute();
header("Location: bill.php?msg=Bill updated");
$stmt->close();
$conn->close();
?>