<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Spare Part</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn { padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Spare Part</h2>
        <?php
        $id = $_GET['id'];
        $result = $conn->query("SELECT * FROM spare_part WHERE spare_part_id = $id");
        $row = $result->fetch_assoc();
        ?>
        <form method="POST" action="spare_update.php">
            <input type="hidden" name="spare_part_id" value="<?php echo $row['spare_part_id']; ?>">
            <div class="form-group">
                <label>Part Name</label>
                <input type="text" name="part_name" value="<?php echo $row['part_name']; ?>" required>
            </div>
            <div class="form-group">
                <label>Unit Price</label>
                <input type="number" name="unit_price" step="0.01" value="<?php echo $row['unit_price']; ?>" required>
            </div>
            <div class="form-group">
                <label>Stock Quantity</label>
                <input type="number" name="stock_quantity" value="<?php echo $row['stock_quantity']; ?>" required>
            </div>
            <button type="submit" class="btn">Update Part</button>
            <a href="spare.php">Cancel</a>
        </form>
    </div>
</body>
</html>