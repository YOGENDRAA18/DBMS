<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Service Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: white;
            padding: 30px 0;
            font-size: 2.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        .card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: #333;
            display: block;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .card h2 {
            margin: 15px 0;
            color: #667eea;
        }
        .card p {
            color: #666;
            font-size: 0.9rem;
        }
        .icon {
            font-size: 3rem;
        }
        .stats {
            background: rgba(255,255,255,0.9);
            border-radius: 15px;
            padding: 20px;
            margin-top: 40px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .stat {
            text-align: center;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
        }
        .stat-label {
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚗 Vehicle Service Management System</h1>
        
        <div class="dashboard">
            <a href="customer.php" class="card">
                <div class="icon">👤</div>
                <h2>Customer Management</h2>
                <p>Add, edit, and manage customer information</p>
            </a>
            
            <a href="vehicle.php" class="card">
                <div class="icon">🚗</div>
                <h2>Vehicle Management</h2>
                <p>Register vehicles and link to customers</p>
            </a>
            
            <a href="service_record.php" class="card">
                <div class="icon">🔧</div>
                <h2>Service Records</h2>
                <p>Track service history and parts used</p>
            </a>
            
            <a href="spare.php" class="card">
                <div class="icon">🧩</div>
                <h2>Spare Parts</h2>
                <p>Manage inventory and pricing</p>
            </a>
            
            <a href="bill.php" class="card">
                <div class="icon">💵</div>
                <h2>Billing</h2>
                <p>Generate invoices and track payments</p>
            </a>
        </div>
        
        <?php
        include 'db.php';
        $customer_count = $conn->query("SELECT COUNT(*) as count FROM customer")->fetch_assoc()['count'];
        $vehicle_count = $conn->query("SELECT COUNT(*) as count FROM vehicle")->fetch_assoc()['count'];
        $service_count = $conn->query("SELECT COUNT(*) as count FROM service_record")->fetch_assoc()['count'];
        $pending_bills = $conn->query("SELECT COUNT(*) as count FROM bill WHERE payment_status='Pending'")->fetch_assoc()['count'];
        ?>
        
        <div class="stats">
            <div class="stat">
                <div class="stat-number"><?php echo $customer_count; ?></div>
                <div class="stat-label">Total Customers</div>
            </div>
            <div class="stat">
                <div class="stat-number"><?php echo $vehicle_count; ?></div>
                <div class="stat-label">Registered Vehicles</div>
            </div>
            <div class="stat">
                <div class="stat-number"><?php echo $service_count; ?></div>
                <div class="stat-label">Services Completed</div>
            </div>
            <div class="stat">
                <div class="stat-number"><?php echo $pending_bills; ?></div>
                <div class="stat-label">Pending Payments</div>
            </div>
        </div>
    </div>
</body>
</html>