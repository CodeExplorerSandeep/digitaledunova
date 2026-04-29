<?php
require_once 'includes/db.php';

try {
    $db->beginTransaction();
    
    // Add new columns to payments table
    $db->exec("ALTER TABLE payments ADD COLUMN total_amount DECIMAL(10,2) NOT NULL DEFAULT 0 AFTER invoice_number");
    echo "Added total_amount column\n";
    
    $db->exec("ALTER TABLE payments ADD COLUMN coupon_amount DECIMAL(10,2) DEFAULT 0 AFTER total_amount");
    echo "Added coupon_amount column\n";
    
    $db->exec("ALTER TABLE payments ADD COLUMN final_amount_paid DECIMAL(10,2) NOT NULL AFTER coupon_amount");
    echo "Added final_amount_paid column\n";
    
    // Update payment_method enum to include 'coupon'
    $db->exec("ALTER TABLE payments MODIFY COLUMN payment_method ENUM('cash', 'card', 'bank_transfer', 'online', 'upi', 'netbanking', 'coupon') DEFAULT 'cash'");
    echo "Updated payment_method enum\n";
    
    // Migrate existing data: copy amount to total_amount and final_amount_paid
    $db->exec("UPDATE payments SET total_amount = amount, final_amount_paid = amount WHERE total_amount = 0");
    echo "Migrated existing payment data\n";
    
    $db->commit();
    echo "\n✅ Payments table schema updated successfully!\n";
    
} catch (PDOException $e) {
    $db->rollBack();
    echo "❌ Error updating schema: " . $e->getMessage() . "\n";
}
