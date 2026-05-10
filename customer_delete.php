<?php
include 'db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM customer WHERE cus_id = $id");
header("Location: customer.php?msg=Customer deleted");
?>