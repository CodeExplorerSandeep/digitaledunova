<?php
require_once 'config.php';
require_once 'includes/db.php';

echo "Adding discount and validity columns to batches table...\n";

try {
    // Add discount column
    $db->exec("ALTER TABLE batches ADD COLUMN discount DECIMAL(5,2) DEFAULT 0.00 AFTER price");
    echo "✓ Added discount column\n";
    
    // Add validity column
    $db->exec("ALTER TABLE batches ADD COLUMN validity VARCHAR(20) DEFAULT '1' AFTER max_students");
    echo "✓ Added validity column\n";
    
    echo "\n✅ Discount and validity columns added successfully!\n";
    
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "⚠️  Column already exists. Continuing...\n";
    } else {
        echo "❌ Error: " . $e->getMessage() . "\n";
    }
}

echo "\nDone.\n";
?>
