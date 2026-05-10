<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Vehicle</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn { padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Vehicle</h2>
        <?php
        $id = $_GET['id'];
        $result = $conn->query("SELECT * FROM vehicle WHERE vehicle_id = $id");
        $row = $result->fetch_assoc();
        ?>
        <form method="POST" action="vehicle_update.php">
            <input type="hidden" name="vehicle_id" value="<?php echo $row['vehicle_id']; ?>">
            <div class="form-group">
                <label>Customer</label>
                <select name="cus_id" required>
                    <?php
                    $customers = $conn->query("SELECT cus_id, cus_name FROM customer");
                    while($c = $customers->fetch_assoc()){
                        $selected = ($c['cus_id'] == $row['cus_id']) ? "selected" : "";
                        echo "<option value='{$c['cus_id']}' $selected>{$c['cus_name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label>Vehicle Number</label>
                <input type="text" name="vehicle_number" value="<?php echo $row['vehicle_number']; ?>" required>
            </div>
            <div class="form-group">
                <label>Vehicle Type</label>
                <select name="vehicle_type">
                    <option <?php echo $row['vehicle_type']=='Car'?'selected':''; ?>>Car</option>
                    <option <?php echo $row['vehicle_type']=='Bike'?'selected':''; ?>>Bike</option>
                    <option <?php echo $row['vehicle_type']=='Truck'?'selected':''; ?>>Truck</option>
                    <option <?php echo $row['vehicle_type']=='Bus'?'selected':''; ?>>Bus</option>
                </select>
            </div>
            <div class="form-group">
                <label>Model</label>
                <input type="text" name="model" value="<?php echo $row['model']; ?>">
            </div>
            <div class="form-group">
                <label>Year</label>
                <input type="number" name="year_of_make" value="<?php echo $row['year_of_make']; ?>">
            </div>
            <button type="submit" class="btn">Update Vehicle</button>
            <a href="vehicle.php">Cancel</a>
        </form>
    </div>
</body>
</html>