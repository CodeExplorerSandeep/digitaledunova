<?php
require_once 'includes/db.php';

echo '<h2>Add GST Columns to Invoices Table</h2>';

try {
    // Add GST-related columns to invoices table
    $sql = "ALTER TABLE invoices 
            ADD COLUMN subtotal DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER amount,
            ADD COLUMN gst_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER subtotal,
            ADD COLUMN gst_percentage DECIMAL(5,2) NOT NULL DEFAULT 18.00 AFTER gst_amount";
    
    $db->exec($sql);
    echo '<p style="color: green;">Successfully added GST columns to invoices table.</p>';
    
    // Update existing invoices to calculate GST
    $update_sql = "UPDATE invoices SET 
                   subtotal = ROUND(amount / 1.18, 2),
                   gst_amount = ROUND(amount - (amount / 1.18), 2),
                   gst_percentage = 18.00
                   WHERE gst_percentage = 0 OR gst_percentage IS NULL";
    
    $db->exec($update_sql);
    echo '<p style="color: green;">Successfully updated existing invoices with GST calculation.</p>';
    
} catch (PDOException $e) {
    echo '<p style="color: red;">Error: ' . $e->getMessage() . '</p>';
}

echo '<p><a href="admin/dashboard.php">Back to Dashboard</a></p>';
?>
