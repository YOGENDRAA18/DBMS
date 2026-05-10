<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; margin: 0; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn { padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Customer</h2>
        <?php
        $id = $_GET['id'];
        $result = $conn->query("SELECT * FROM customer WHERE cus_id = $id");
        $row = $result->fetch_assoc();
        ?>
        <form method="POST" action="customer_update.php">
            <input type="hidden" name="cus_id" value="<?php echo $row['cus_id']; ?>">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="cus_name" value="<?php echo $row['cus_name']; ?>" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo $row['email']; ?>">
            </div>
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" rows="3"><?php echo $row['address']; ?></textarea>
            </div>
            <button type="submit" class="btn">Update Customer</button>
            <a href="customer.php" style="margin-left: 10px;">Cancel</a>
        </form>
    </div>
</body>
</html>