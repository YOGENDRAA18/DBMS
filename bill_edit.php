<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Bill</title>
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
        <h2>Edit Bill</h2>
        <?php
        $id = $_GET['id'];
        $result = $conn->query("SELECT * FROM bill WHERE bill_id = $id");
        $row = $result->fetch_assoc();
        ?>
        <form method="POST" action="bill_update.php">
            <input type="hidden" name="bill_id" value="<?php echo $row['bill_id']; ?>">
            <div class="form-group">
                <label>Bill Date</label>
                <input type="date" name="bill_date" value="<?php echo $row['bill_date']; ?>" required>
            </div>
            <div class="form-group">
                <label>Payment Status</label>
                <select name="payment_status">
                    <option <?php echo $row['payment_status']=='Pending'?'selected':''; ?>>Pending</option>
                    <option <?php echo $row['payment_status']=='Paid'?'selected':''; ?>>Paid</option>
                    <option <?php echo $row['payment_status']=='Cancelled'?'selected':''; ?>>Cancelled</option>
                </select>
            </div>
            <button type="submit" class="btn">Update Bill</button>
            <a href="bill.php">Cancel</a>
        </form>
    </div>
</body>
</html>