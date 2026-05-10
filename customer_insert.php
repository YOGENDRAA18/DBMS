<?php
include 'db.php';

$cus_name = $_POST['cus_name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];

$stmt = $conn->prepare("INSERT INTO customer (cus_name, phone, email, address) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $cus_name, $phone, $email, $address);

if ($stmt->execute()) {
    header("Location: customer.php?msg=Customer added successfully");
} else {
    header("Location: customer.php?error=" . $conn->error);
}
$stmt->close();
$conn->close();
?>