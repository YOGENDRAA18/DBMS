<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; padding: 20px; }
        .invoice { max-width: 800px; margin: 0 auto; background: white; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); overflow: hidden; }
        .invoice-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
        .invoice-body { padding: 30px; }
        .invoice-footer { background: #f9f9f9; padding: 20px; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #667eea; color: white; }
        .total-row { font-size: 1.2rem; font-weight: bold; background: #f0f0f0; }
        .status-paid { color: #27ae60; font-weight: bold; }
        .status-pending { color: #e74c3c; font-weight: bold; }
        .btn-print { background: #667eea; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-top: 20px; margin-right: 10px; }
        .btn-print:hover { background: #5a67d8; }
    </style>
</head>
<body>
    <div class="invoice" id="invoice">
        <?php
        $id = $_GET['id'];
        $bill_query = $conn->prepare("
            SELECT b.*, s.service_date, s.description, s.labor_cost, s.total_service_cost,
                   v.vehicle_number, v.model, c.cus_name, c.phone, c.address
            FROM bill b
            JOIN service_record s ON b.service_record_id = s.service_record_id
            JOIN vehicle v ON s.vehicle_id = v.vehicle_id
            JOIN customer c ON v.cus_id = c.cus_id
            WHERE b.bill_id = ?
        ");
        $bill_query->bind_param("i", $id);
        $bill_query->execute();
        $bill = $bill_query->get_result()->fetch_assoc();
        
        if (!$bill) {
            echo "<div class='invoice-body'><h2>Bill not found!</h2></div>";
            echo "<div class='invoice-footer'><button class='btn-print' onclick=\"window.location.href='bill.php'\">← Back to Bills</button></div>";
            exit;
        }
        ?>
        
        <div class="invoice-header">
            <h1>VEHICLE SERVICE INVOICE</h1>
            <p>Authorized Service Center</p>
        </div>
        
        <div class="invoice-body">
            <div style="display: flex; justify-content: space-between; margin-bottom: 30px;">
                <div>
                    <strong>Bill No:</strong> INV-<?php echo str_pad($bill['bill_id'], 5, '0', STR_PAD_LEFT); ?><br>
                    <strong>Date:</strong> <?php echo date('d M Y', strtotime($bill['bill_date'])); ?>
                </div>
                <div>
                    <strong>Status:</strong> 
                    <span class="<?php echo $bill['payment_status'] == 'Paid' ? 'status-paid' : 'status-pending'; ?>">
                        <?php echo $bill['payment_status']; ?>
                    </span>
                </div>
            </div>
            
            <div style="margin-bottom: 30px;">
                <h3>Customer Details</h3>
                <p>
                    <strong>Name:</strong> <?php echo htmlspecialchars($bill['cus_name']); ?><br>
                    <strong>Phone:</strong> <?php echo htmlspecialchars($bill['phone']); ?><br>
                    <strong>Address:</strong> <?php echo nl2br(htmlspecialchars($bill['address'])); ?>
                </p>
            </div>
            
            <div style="margin-bottom: 30px;">
                <h3>Vehicle Details</h3>
                <p>
                    <strong>Registration No:</strong> <?php echo htmlspecialchars($bill['vehicle_number']); ?><br>
                    <strong>Model:</strong> <?php echo htmlspecialchars($bill['model']); ?>
                </p>
            </div>
            
            <div style="margin-bottom: 30px;">
                <h3>Service Details</h3>
                <p><strong>Service Date:</strong> <?php echo date('d M Y', strtotime($bill['service_date'])); ?></p>
                <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($bill['description'])); ?></p>
            </div>
            
            <h3>Parts Used</h3>
            <table>
                <thead>
                    <tr>
                        <th>Part Name</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fixed query with JOIN to spare_part
                    $parts_query = $conn->prepare("
                        SELECT sp.part_name, sps.quantity, sps.unit_price, (sps.quantity * sps.unit_price) as total
                        FROM service_parts sps
                        JOIN spare_part sp ON sps.spare_part_id = sp.spare_part_id
                        WHERE sps.service_record_id = ?
                    ");
                    $parts_query->bind_param("i", $bill['service_record_id']);
                    $parts_query->execute();
                    $parts = $parts_query->get_result();
                    
                    $parts_total = 0;
                    if ($parts->num_rows > 0) {
                        while($part = $parts->fetch_assoc()){
                            $parts_total += $part['total'];
                            echo "<tr>
                                <td>" . htmlspecialchars($part['part_name']) . "</td>
                                <td>{$part['quantity']}</td>
                                <td>₹" . number_format($part['unit_price'], 2) . "</td>
                                <td>₹" . number_format($part['total'], 2) . "</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align: center;'>No parts used</td></tr>";
                    }
                    ?>
                    <tr class="total-row">
                        <td colspan="3" style="text-align: right;"><strong>Parts Total:</strong></td>
                        <td><strong>₹<?php echo number_format($parts_total, 2); ?></strong></td>
                    </tr>
                    <tr class="total-row">
                        <td colspan="3" style="text-align: right;"><strong>Labor Cost:</strong></td>
                        <td><strong>₹<?php echo number_format($bill['labor_cost'], 2); ?></strong></td>
                    </tr>
                    <tr style="font-size: 1.3rem; font-weight: bold; background: #e8e8e8;">
                        <td colspan="3" style="text-align: right;"><strong>GRAND TOTAL:</strong></td>
                        <td><strong>₹<?php echo number_format($bill['total_amount'], 2); ?></strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="invoice-footer">
            <p>Thank you for your business!</p>
            <button class="btn-print" onclick="window.print()">🖨️ Print Invoice</button>
            <button class="btn-print" onclick="window.location.href='bill.php'" style="background: #27ae60;">← Back to Bills</button>
        </div>
    </div>
</body>
</html>