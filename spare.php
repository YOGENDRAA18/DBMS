<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spare Parts Inventory</title>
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
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #667eea; color: white; }
        tr:hover { background: #f5f5f5; }
        .low-stock { background: #ffe6e6; }
        .action-buttons a { margin: 0 5px; padding: 5px 10px; font-size: 0.8rem; }
        .nav { margin-bottom: 20px; }
        .nav a { color: white; margin-right: 15px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>🧩 Spare Parts Inventory</h2>
            <div class="nav">
                <a href="index.php">🏠 Dashboard</a>
                <a href="customer.php">👤 Customers</a>
                <a href="vehicle.php">🚗 Vehicles</a>
                <a href="service_record.php">🔧 Services</a>
                <a href="bill.php">💵 Billing</a>
            </div>
        </div>
        
        <div class="form-card">
            <h3>Add New Spare Part</h3>
            <form method="POST" action="spare_insert.php">
                <div class="form-group">
                    <label>Part Name *</label>
                    <input type="text" name="part_name" required>
                </div>
                <div class="form-group">
                    <label>Unit Price (₹) *</label>
                    <input type="number" name="unit_price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Initial Stock Quantity *</label>
                    <input type="number" name="stock_quantity" required>
                </div>
                <button type="submit" class="btn">➕ Add Part</button>
            </form>
        </div>
        
        <div class="table-card">
            <h3>Inventory List</h3>
            <table>
                <thead>
                    <tr><th>ID</th><th>Part Name</th><th>Unit Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM spare_part ORDER BY spare_part_id DESC");
                    while($row = $res->fetch_assoc()){
                        $lowStockClass = ($row['stock_quantity'] < 10) ? "low-stock" : "";
                        $status = ($row['stock_quantity'] > 0) ? "In Stock" : "Out of Stock";
                        $statusColor = ($row['stock_quantity'] > 0) ? "#27ae60" : "#e74c3c";
                        echo "<tr class='$lowStockClass'>
                            <td>{$row['spare_part_id']}</td>
                            <td>{$row['part_name']}</td>
                            <td>₹" . number_format($row['unit_price'], 2) . "</td>
                            <td>{$row['stock_quantity']}</td>
                            <td style='color: $statusColor; font-weight: bold;'>$status</td>
                            <td class='action-buttons'>
                                <a href='spare_edit.php?id={$row['spare_part_id']}' class='btn btn-warning'>✏️ Edit</a>
                                <a href='spare_delete.php?id={$row['spare_part_id']}' class='btn btn-danger' onclick='return confirm(\"Are you sure?\")'>🗑️ Delete</a>
                            </td>
                        　　　<tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
