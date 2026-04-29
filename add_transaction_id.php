<?php
require_once 'includes/db.php';

echo '<h2>Generate Transaction IDs for Existing Payments</h2>';

try {
    // Check if column exists, if not add it
    $checkColumn = $db->query("SHOW COLUMNS FROM payments LIKE 'transaction_id'");
    if ($checkColumn->rowCount() == 0) {
        $sql = "ALTER TABLE payments 
                ADD COLUMN transaction_id VARCHAR(50) UNIQUE NULL AFTER payment_date";
        $db->exec($sql);
        echo '<p style="color: green;">Successfully added transaction_id column to payments table.</p>';
    } else {
        echo '<p style="color: blue;">transaction_id column already exists.</p>';
    }
    
    // Generate transaction IDs for existing payments
    $stmt = $db->query("SELECT payment_id FROM payments WHERE transaction_id IS NULL OR transaction_id = ''");
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $count = 0;
    foreach ($payments as $payment) {
        $transaction_id = 'TXN-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
        
        $update = $db->prepare("UPDATE payments SET transaction_id = ? WHERE payment_id = ?");
        $update->execute([$transaction_id, $payment['payment_id']]);
        $count++;
    }
    
    echo '<p style="color: green;">Generated transaction IDs for ' . $count . ' existing payments.</p>';
    
} catch (PDOException $e) {
    echo '<p style="color: red;">Error: ' . $e->getMessage() . '</p>';
}

echo '<p><a href="admin/dashboard.php">Back to Dashboard</a></p>';
?>
