<?php
include 'db.php';

$stmt = $conn->prepare("UPDATE customer SET cus_name=?, phone=?, email=?, address=? WHERE cus_id=?");
$stmt->bind_param("ssssi", $_POST['cus_name'], $_POST['phone'], $_POST['email'], $_POST['address'], $_POST['cus_id']);

if ($stmt->execute()) {
    header("Location: customer.php?msg=Customer updated");
} else {
    header("Location: customer_edit.php?id={$_POST['cus_id']}&error=" . $conn->error);
}
$stmt->close();
$conn->close();
?>