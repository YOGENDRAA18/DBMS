<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Service Record</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn { padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Service Record</h2>
        <?php
        $id = $_GET['id'];
        $service = $conn->query("SELECT * FROM service_record WHERE service_record_id = $id")->fetch_assoc();
        ?>
        <form method="POST" action="service_update.php">
            <input type="hidden" name="service_record_id" value="<?php echo $id; ?>">
            <div class="form-group">
                <label>Service Date</label>
                <input type="date" name="service_date" value="<?php echo $service['service_date']; ?>" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3"><?php echo $service['description']; ?></textarea>
            </div>
            <div class="form-group">
                <label>Labor Cost</label>
                <input type="number" name="labor_cost" step="0.01" value="<?php echo $service['labor_cost']; ?>">
            </div>
            <button type="submit" class="btn">Update Service</button>
            <a href="service_record.php">Cancel</a>
        </form>
    </div>
</body>
</html>