<?php
include 'db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM vehicle WHERE vehicle_id = $id");
header("Location: vehicle.php?msg=Vehicle deleted");
?>