<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .btn { display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; }
        .btn-danger { background: #e74c3c; }
        .btn-warning { background: #f39c12; }
        .btn-success { background: #27ae60; }
        .form-card, .table-card { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #667eea; color: white; }
        tr:hover { background: #f5f5f5; }
        .action-buttons a { margin: 0 5px; padding: 5px 10px; font-size: 0.8rem; }
        .nav { margin-bottom: 20px; }
        .nav a { color: white; margin-right: 15px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>👤 Customer Management</h2>
            <div class="nav">
                <a href="index.php">🏠 Dashboard</a>
                <a href="vehicle.php">🚗 Vehicles</a>
                <a href="service_record.php">🔧 Services</a>
                <a href="spare.php">🧩 Spare Parts</a>
                <a href="bill.php">💵 Billing</a>
            </div>
        </div>
        
        <div class="form-card">
            <h3>Add New Customer</h3>
            <form method="POST" action="customer_insert.php">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="cus_name" required>
                </div>
                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="text" name="phone" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email">
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" rows="3"></textarea>
                </div>
                <button type="submit" class="btn">➕ Add Customer</button>
            </form>
        </div>
        
        <div class="table-card">
            <h3>Customer List</h3>
            <table>
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Address</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM customer ORDER BY cus_id DESC");
                    while($row = $res->fetch_assoc()){
                        echo "<tr>
                            <td>{$row['cus_id']}</td>
                            <td>{$row['cus_name']}</td>
                            <td>{$row['phone']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['address']}</td>
                            <td class='action-buttons'>
                                <a href='customer_edit.php?id={$row['cus_id']}' class='btn btn-warning'>✏️ Edit</a>
                                <a href='customer_delete.php?id={$row['cus_id']}' class='btn btn-danger' onclick='return confirm(\"Are you sure?\")'>🗑️ Delete</a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>