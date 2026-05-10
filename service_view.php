<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Service Details</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #667eea; color: white; }
        .btn { display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
        .btn:hover { background: #5a67d8; }
        h2 { color: #333; margin-bottom: 20px; }
        h3 { color: #555; margin-top: 20px; margin-bottom: 10px; }
        .info-row { margin-bottom: 10px; }
        .label { font-weight: bold; display: inline-block; width: 120px; }
    </style>
</head>
<body>
    <div class="container">
        <?php
        $id = $_GET['id'];
        
        // Get service record with vehicle and customer details
        $service_query = $conn->prepare("
            SELECT s.*, v.vehicle_number, v.model, v.vehicle_type, c.cus_name, c.phone, c.email, c.address
            FROM service_record s
            JOIN vehicle v ON s.vehicle_id = v.vehicle_id
            JOIN customer c ON v.cus_id = c.cus_id
            WHERE s.service_record_id = ?
        ");
        $service_query->bind_param("i", $id);
        $service_query->execute();
        $service = $service_query->get_result()->fetch_assoc();
        
        if (!$service) {
            echo "<h2>Error: Service record not found!</h2>";
            echo "<a href='service_record.php' class='btn'>← Back to Services</a>";
            exit;
        }
        ?>
        
        <h2>🔧 Service Record Details</h2>
        
        <div class="info-row">
            <span class="label">Customer Name:</span> <?php echo htmlspecialchars($service['cus_name']); ?>
        </div>
        <div class="info-row">
            <span class="label">Phone:</span> <?php echo htmlspecialchars($service['phone']); ?>
        </div>
        <div class="info-row">
            <span class="label">Email:</span> <?php echo htmlspecialchars($service['email']); ?>
        </div>
        <div class="info-row">
            <span class="label">Address:</span> <?php echo nl2br(htmlspecialchars($service['address'])); ?>
        </div>
        
        <hr style="margin: 20px 0;">
        
        <div class="info-row">
            <span class="label">Vehicle Number:</span> <?php echo htmlspecialchars($service['vehicle_number']); ?>
        </div>
        <div class="info-row">
            <span class="label">Vehicle Model:</span> <?php echo htmlspecialchars($service['model']); ?>
        </div>
        <div class="info-row">
            <span class="label">Vehicle Type:</span> <?php echo htmlspecialchars($service['vehicle_type']); ?>
        </div>
        
        <hr style="margin: 20px 0;">
        
        <div class="info-row">
            <span class="label">Service Date:</span> <?php echo date('d M Y', strtotime($service['service_date'])); ?>
        </div>
        <div class="info-row">
            <span class="label">Description:</span>
            <div style="margin-top: 5px;"><?php echo nl2br(htmlspecialchars($service['description'])); ?></div>
        </div>
        <div class="info-row">
            <span class="label">Labor Cost:</span> ₹<?php echo number_format($service['labor_cost'], 2); ?>
        </div>
        
        <h3>🔩 Parts Used</h3>
        <table>
            <thead>
                <tr><th>Part Name</th><th>Quantity</th><th>Unit Price</th><th>Total</th></tr>
            </thead>
            <tbody>
                <?php
                // Fix: Join with spare_part table to get part_name
                $parts_query = $conn->prepare("
                    SELECT sp.part_name, sps.quantity, sps.unit_price
                    FROM service_parts sps
                    JOIN spare_part sp ON sps.spare_part_id = sp.spare_part_id
                    WHERE sps.service_record_id = ?
                ");
                $parts_query->bind_param("i", $id);
                $parts_query->execute();
                $parts = $parts_query->get_result();
                
                $parts_total = 0;
                if ($parts->num_rows > 0) {
                    while($part = $parts->fetch_assoc()){
                        $total = $part['quantity'] * $part['unit_price'];
                        $parts_total += $total;
                        echo "<tr>
                            <td>" . htmlspecialchars($part['part_name']) . "</td>
                            <td>" . $part['quantity'] . "</td>
                            <td>₹" . number_format($part['unit_price'], 2) . "</td>
                            <td>₹" . number_format($total, 2) . "</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align: center;'>No parts used in this service</td></tr>";
                }
                ?>
                <tr style="font-weight: bold; background: #f0f0f0;">
                    <td colspan="3" style="text-align: right;">Subtotal (Parts):</td>
                    <td>₹<?php echo number_format($parts_total, 2); ?></td>
                </tr>
                <tr style="font-weight: bold; background: #e8e8e8;">
                    <td colspan="3" style="text-align: right;">Labor Cost:</td>
                    <td>₹<?php echo number_format($service['labor_cost'], 2); ?></td>
                </tr>
                <tr style="font-weight: bold; background: #d8d8d8; font-size: 1.1em;">
                    <td colspan="3" style="text-align: right;">GRAND TOTAL:</td>
                    <td>₹<?php echo number_format($service['total_service_cost'], 2); ?></td>
                </tr>
            </tbody>
        </table>
        
        <a href="service_record.php" class="btn">← Back to Services</a>
    </div>
</body>
</html>