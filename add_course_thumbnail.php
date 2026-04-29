<?php
require_once 'config.php';
require_once 'includes/db.php';

echo "Adding thumbnail column to courses table...\n";

try {
    // Add thumbnail column
    $db->exec("ALTER TABLE courses ADD COLUMN thumbnail VARCHAR(255) AFTER description");
    echo "✓ Added thumbnail column\n";
    
    echo "\n✅ Thumbnail column added successfully!\n";
    
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "⚠️  Column already exists. Continuing...\n";
    } else {
        echo "❌ Error: " . $e->getMessage() . "\n";
    }
}

echo "\nDone.\n";
?>
