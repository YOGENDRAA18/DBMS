<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Management</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .btn { display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; }
        .btn-danger { background: #e74c3c; }
        .btn-warning { background: #f39c12; }
        .form-card, .table-card { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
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
            <h2>🚗 Vehicle Management</h2>
            <div class="nav">
                <a href="index.php">🏠 Dashboard</a>
                <a href="customer.php">👤 Customers</a>
                <a href="service_record.php">🔧 Services</a>
                <a href="spare.php">🧩 Spare Parts</a>
                <a href="bill.php">💵 Billing</a>
            </div>
        </div>
        
        <div class="form-card">
            <h3>Register New Vehicle</h3>
            <form method="POST" action="vehicle_insert.php">
                <div class="form-group">
                    <label>Select Customer *</label>
                    <select name="cus_id" required>
                        <option value="">Select Customer</option>
                        <?php
                        $customers = $conn->query("SELECT cus_id, cus_name, phone FROM customer ORDER BY cus_name");
                        while($c = $customers->fetch_assoc()){
                            echo "<option value='{$c['cus_id']}'>{$c['cus_name']} - {$c['phone']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Vehicle Number *</label>
                    <input type="text" name="vehicle_number" placeholder="e.g., KA01AB1234" required>
                </div>
                <div class="form-group">
                    <label>Vehicle Type</label>
                    <select name="vehicle_type">
                        <option value="Car">Car</option>
                        <option value="Bike">Bike</option>
                        <option value="Truck">Truck</option>
                        <option value="Bus">Bus</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Model</label>
                    <input type="text" name="model" placeholder="e.g., Toyota Camry">
                </div>
                <div class="form-group">
                    <label>Year of Make</label>
                    <input type="number" name="year_of_make" placeholder="e.g., 2020">
                </div>
                <button type="submit" class="btn">➕ Register Vehicle</button>
            </form>
        </div>
        
        <div class="table-card">
            <h3>Vehicle List</h3>
            <table>
                <thead>
                    <tr><th>ID</th><th>Vehicle No</th><th>Owner</th><th>Type</th><th>Model</th><th>Year</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT v.*, c.cus_name FROM vehicle v JOIN customer c ON v.cus_id = c.cus_id ORDER BY v.vehicle_id DESC");
                    while($row = $res->fetch_assoc()){
                        echo "<tr>
                            <td>{$row['vehicle_id']}</td>
                            <td>{$row['vehicle_number']}</td>
                            <td>{$row['cus_name']}</td>
                            <td>{$row['vehicle_type']}</td>
                            <td>{$row['model']}</td>
                            <td>{$row['year_of_make']}</td>
                            <td class='action-buttons'>
                                <a href='vehicle_edit.php?id={$row['vehicle_id']}' class='btn btn-warning'>✏️ Edit</a>
                                <a href='vehicle_delete.php?id={$row['vehicle_id']}' class='btn btn-danger' onclick='return confirm(\"Are you sure?\")'>🗑️ Delete</a>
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