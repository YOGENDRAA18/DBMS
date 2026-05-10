<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .btn { display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; }
        .btn-success { background: #27ae60; }
        .btn-warning { background: #f39c12; }
        .btn-danger { background: #e74c3c; }
        .form-card, .table-card { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #667eea; color: white; }
        tr:hover { background: #f5f5f5; }
        .paid { color: #27ae60; font-weight: bold; }
        .pending { color: #e74c3c; font-weight: bold; }
        .action-buttons a { margin: 0 5px; padding: 5px 10px; font-size: 0.8rem; }
        .nav { margin-bottom: 20px; }
        .nav a { color: white; margin-right: 15px; text-decoration: none; }
        .invoice { background: white; padding: 20px; border-radius: 10px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>💵 Billing System</h2>
            <div class="nav">
                <a href="index.php">🏠 Dashboard</a>
                <a href="customer.php">👤 Customers</a>
                <a href="vehicle.php">🚗 Vehicles</a>
                <a href="service_record.php">🔧 Services</a>
                <a href="spare.php">🧩 Spare Parts</a>
            </div>
        </div>
        
        <div class="form-card">
            <h3>Generate New Bill</h3>
            <form method="POST" action="bill_insert.php">
                <div class="form-group">
                    <label>Select Service Record *</label>
                    <select name="service_record_id" required>
                        <option value="">Select Service (Unbilled only)</option>
                        <?php
                        $services = $conn->query("
                            SELECT s.service_record_id, s.service_date, s.total_service_cost, 
                                   v.vehicle_number, c.cus_name
                            FROM service_record s
                            JOIN vehicle v ON s.vehicle_id = v.vehicle_id
                            JOIN customer c ON v.cus_id = c.cus_id
                            LEFT JOIN bill b ON s.service_record_id = b.service_record_id
                            WHERE b.bill_id IS NULL
                            ORDER BY s.service_date DESC
                        ");
                        while($s = $services->fetch_assoc()){
                            echo "<option value='{$s['service_record_id']}'>
                                {$s['cus_name']} - {$s['vehicle_number']} | Date: {$s['service_date']} | Amount: ₹" . number_format($s['total_service_cost'], 2) . "
                            </option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Bill Date *</label>
                    <input type="date" name="bill_date" required value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label>Payment Status</label>
                    <select name="payment_status">
                        <option value="Pending">Pending</option>
                        <option value="Paid">Paid</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">💰 Generate Bill</button>
            </form>
        </div>
        
        <div class="table-card">
            <h3>Bill Records</h3>
            <table>
                <thead>
                    <tr><th>Bill ID</th><th>Customer</th><th>Vehicle</th><th>Service Date</th><th>Bill Date</th><th>Amount</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("
                        SELECT b.*, s.service_date, v.vehicle_number, c.cus_name, c.phone
                        FROM bill b
                        JOIN service_record s ON b.service_record_id = s.service_record_id
                        JOIN vehicle v ON s.vehicle_id = v.vehicle_id
                        JOIN customer c ON v.cus_id = c.cus_id
                        ORDER BY b.bill_id DESC
                    ");
                    while($row = $res->fetch_assoc()){
                        $statusClass = ($row['payment_status'] == 'Paid') ? 'paid' : 'pending';
                        echo "<tr>
                            <td>{$row['bill_id']}</td>
                            <td>{$row['cus_name']}<br><small>{$row['phone']}</small></td>
                            <td>{$row['vehicle_number']}</td>
                            <td>{$row['service_date']}</td>
                            <td>{$row['bill_date']}</td>
                            <td><strong>₹" . number_format($row['total_amount'], 2) . "</strong></td>
                            <td class='$statusClass'>{$row['payment_status']}</td>
                            <td class='action-buttons'>
                                <a href='bill_view.php?id={$row['bill_id']}' class='btn'>👁️ View</a>
                                <a href='bill_edit.php?id={$row['bill_id']}' class='btn btn-warning'>✏️ Edit</a>
                                <a href='bill_delete.php?id={$row['bill_id']}' class='btn btn-danger' onclick='return confirm(\"Are you sure?\")'>🗑️ Delete</a>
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