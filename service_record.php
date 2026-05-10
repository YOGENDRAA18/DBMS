<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Records</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 1400px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .btn { display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; }
        .btn-danger { background: #e74c3c; }
        .btn-warning { background: #f39c12; }
        .btn-success { background: #27ae60; }
        .form-card, .table-card { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 15px; align-items: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #667eea; color: white; }
        tr:hover { background: #f5f5f5; }
        .action-buttons a { margin: 0 5px; padding: 5px 10px; font-size: 0.8rem; display: inline-block; }
        .nav { margin-bottom: 20px; }
        .nav a { color: white; margin-right: 15px; text-decoration: none; }
        .remove-part { background: #e74c3c; color: white; border: none; padding: 8px 15px; border-radius: 3px; cursor: pointer; margin-top: 24px; }
        .remove-part:hover { background: #c0392b; }
        .add-part-btn { margin-top: 10px; }
        .alert-success { background: #d4edda; color: #155724; padding: 12px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>🔧 Service Records</h2>
            <div class="nav">
                <a href="index.php">🏠 Dashboard</a>
                <a href="customer.php">👤 Customers</a>
                <a href="vehicle.php">🚗 Vehicles</a>
                <a href="spare.php">🧩 Spare Parts</a>
                <a href="bill.php">💵 Billing</a>
            </div>
        </div>
        
        <?php if(isset($_GET['msg'])): ?>
            <div class="alert-success">✅ <?php echo htmlspecialchars($_GET['msg']); ?></div>
        <?php endif; ?>
        
        <?php if(isset($_GET['error'])): ?>
            <div class="alert-error">❌ <?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>
        
        <div class="form-card">
            <h3>Add Service Record with Parts</h3>
            <form method="POST" action="service_insert.php" id="serviceForm" onsubmit="return validateForm()">
                <div class="form-row" style="grid-template-columns: 1fr 1fr;">
                    <div class="form-group">
                        <label>Select Vehicle *</label>
                        <select name="vehicle_id" required>
                            <option value="">Select Vehicle</option>
                            <?php
                            $vehicles = $conn->query("SELECT v.vehicle_id, v.vehicle_number, c.cus_name FROM vehicle v JOIN customer c ON v.cus_id = c.cus_id ORDER BY c.cus_name");
                            while($v = $vehicles->fetch_assoc()){
                                echo "<option value='{$v['vehicle_id']}'>{$v['cus_name']} - {$v['vehicle_number']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Service Date *</label>
                        <input type="date" name="service_date" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Service Description</label>
                    <textarea name="description" rows="3" placeholder="Describe the service performed..."></textarea>
                </div>
                
                <div class="form-group">
                    <label>Labor Cost (₹)</label>
                    <input type="number" name="labor_cost" id="labor_cost" step="0.01" value="0" onchange="calculateTotal()" onkeyup="calculateTotal()">
                </div>
                
                <h4>Spare Parts Used</h4>
                <div id="partsContainer">
                    <div class="part-row" style="display: grid; grid-template-columns: 1fr 0.5fr 0.5fr auto; gap: 15px; margin-bottom: 10px; align-items: center;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <select name="part_id[]" class="part-select" onchange="updatePrice(this)" style="width: 100%;">
                                <option value="">Select Part</option>
                                <?php
                                $parts = $conn->query("SELECT spare_part_id, part_name, unit_price, stock_quantity FROM spare_part WHERE stock_quantity > 0 ORDER BY part_name");
                                while($p = $parts->fetch_assoc()){
                                    echo "<option value='{$p['spare_part_id']}' data-price='{$p['unit_price']}' data-stock='{$p['stock_quantity']}'>{$p['part_name']} - ₹{$p['unit_price']} (Stock: {$p['stock_quantity']})</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <input type="number" name="quantity[]" placeholder="Quantity" class="part-quantity" min="1" onchange="calculateTotal()" onkeyup="calculateTotal()" style="width: 100%;">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <input type="text" name="part_price[]" placeholder="Unit Price" class="part-price" readonly style="width: 100%; background: #f0f0f0;">
                        </div>
                        <div>
                            <button type="button" class="remove-part" onclick="removePart(this)">Remove</button>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn add-part-btn" onclick="addPart()">➕ Add Another Part</button>
                
                <div class="form-group" style="margin-top: 20px;">
                    <label>Total Service Cost: ₹</label>
                    <input type="number" name="total_service_cost" id="total_cost" readonly style="background:#f0f0f0; font-weight:bold; font-size: 1.2em;">
                </div>
                
                <button type="submit" class="btn btn-success" style="margin-top: 20px;">💾 Save Service Record</button>
            </form>
        </div>
        
        <div class="table-card">
            <h3>Service History</h3>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Vehicle</th>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Labor Cost</th>
                            <th>Parts Cost</th>
                            <th>Total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("
                            SELECT s.*, v.vehicle_number, c.cus_name,
                            (SELECT COALESCE(SUM(sps.quantity * sps.unit_price), 0) 
                             FROM service_parts sps 
                             WHERE sps.service_record_id = s.service_record_id) as parts_cost
                            FROM service_record s 
                            JOIN vehicle v ON s.vehicle_id = v.vehicle_id
                            JOIN customer c ON v.cus_id = c.cus_id
                            ORDER BY s.service_record_id DESC
                        ");
                        
                        if($res->num_rows > 0) {
                            while($row = $res->fetch_assoc()){
                                $total = $row['labor_cost'] + $row['parts_cost'];
                                $description = !empty($row['description']) ? substr($row['description'], 0, 50) : 'No description';
                                if(strlen($row['description']) > 50) $description .= '...';
                                
                                echo "<tr>
                                    <td>{$row['service_record_id']}</td>
                                    <td>{$row['cus_name']}<br><small>{$row['vehicle_number']}</small></td>
                                    <td>" . date('d M Y', strtotime($row['service_date'])) . "</td>
                                    <td>" . htmlspecialchars($description) . "</td>
                                    <td>₹" . number_format($row['labor_cost'], 2) . "</td>
                                    <td>₹" . number_format($row['parts_cost'], 2) . "</td>
                                    <td><strong>₹" . number_format($total, 2) . "</strong></td>
                                    <td class='action-buttons'>
                                        <a href='service_view.php?id={$row['service_record_id']}' class='btn' style='background:#3498db;'>👁️ View</a>
                                        <a href='service_edit.php?id={$row['service_record_id']}' class='btn btn-warning'>✏️ Edit</a>
                                        <a href='service_delete.php?id={$row['service_record_id']}' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this service record?\")'>🗑️ Delete</a>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8' style='text-align: center;'>No service records found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
        let partCounter = 1;
        
        function addPart() {
            const container = document.getElementById('partsContainer');
            const firstPart = container.querySelector('.part-row');
            const newPart = firstPart.cloneNode(true);
            
            // Clear all input values in the new part
            newPart.querySelectorAll('select, input').forEach(el => {
                if(el.tagName === 'SELECT') {
                    el.selectedIndex = 0;
                } else {
                    el.value = '';
                }
            });
            
            // Update select options with current stock
            updatePartSelectOptions(newPart);
            
            container.appendChild(newPart);
            calculateTotal();
        }
        
        function updatePartSelectOptions(partRow) {
            const select = partRow.querySelector('.part-select');
            const currentValue = select.value;
            
            // Fetch current stock data via AJAX (simplified - just use existing options)
            // The options are already loaded from PHP, so we just need to ensure they're correct
        }
        
        function removePart(btn) {
            const parts = document.querySelectorAll('.part-row');
            if(parts.length > 1) {
                btn.closest('.part-row').remove();
                calculateTotal();
            } else {
                alert('At least one part row is required. If no parts are used, leave the part selection empty.');
            }
        }
        
        function updatePrice(select) {
            const row = select.closest('.part-row');
            const priceInput = row.querySelector('.part-price');
            const quantityInput = row.querySelector('.part-quantity');
            const selectedOption = select.options[select.selectedIndex];
            const price = selectedOption.getAttribute('data-price');
            priceInput.value = price || '';
            
            // Set minimum quantity to 1
            if(quantityInput && quantityInput.value < 1) {
                quantityInput.value = 1;
            }
            
            calculateTotal();
        }
        
        function calculateTotal() {
            let laborCost = parseFloat(document.getElementById('labor_cost').value) || 0;
            let partsTotal = 0;
            
            document.querySelectorAll('.part-row').forEach(row => {
                const select = row.querySelector('.part-select');
                const quantity = parseFloat(row.querySelector('.part-quantity').value) || 0;
                const price = parseFloat(row.querySelector('.part-price').value) || 0;
                
                if(select.value && quantity > 0 && price > 0) {
                    partsTotal += quantity * price;
                }
            });
            
            const total = laborCost + partsTotal;
            document.getElementById('total_cost').value = total.toFixed(2);
        }
        
        function validateForm() {
            const vehicleSelect = document.querySelector('select[name="vehicle_id"]');
            if(!vehicleSelect.value) {
                alert('Please select a vehicle');
                return false;
            }
            
            const serviceDate = document.querySelector('input[name="service_date"]');
            if(!serviceDate.value) {
                alert('Please select service date');
                return false;
            }
            
            // Validate parts quantities
            let hasInvalid = false;
            document.querySelectorAll('.part-row').forEach(row => {
                const select = row.querySelector('.part-select');
                const quantity = row.querySelector('.part-quantity');
                
                if(select.value && (!quantity.value || quantity.value < 1)) {
                    alert('Please enter valid quantity for selected part');
                    hasInvalid = true;
                }
            });
            
            if(hasInvalid) return false;
            
            return true;
        }
        
        // Auto-calculate on page load
        document.addEventListener('DOMContentLoaded', function() {
            calculateTotal();
        });
    </script>
</body>
</html>