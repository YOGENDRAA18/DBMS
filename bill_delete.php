<?php
include 'db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM bill WHERE bill_id = $id");
header("Location: bill.php?msg=Bill deleted");
?>