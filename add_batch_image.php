<?php
require_once 'includes/db.php';

try {
    // Add batch_image column to batches table
    $db->query("ALTER TABLE batches ADD COLUMN batch_image VARCHAR(255) DEFAULT NULL AFTER overview");
    echo "Success: batch_image column added to batches table\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Info: batch_image column already exists\n";
    } else {
        echo "Error: " . $e->getMessage() . "\n";
    }
}

try {
    // Add discount column to batches table
    $db->query("ALTER TABLE batches ADD COLUMN discount DECIMAL(10, 2) DEFAULT 0.00 AFTER price");
    echo "Success: discount column added to batches table\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Info: discount column already exists\n";
    } else {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
