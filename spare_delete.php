<?php
include 'db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM spare_part WHERE spare_part_id = $id");
header("Location: spare.php?msg=Part deleted");
?>