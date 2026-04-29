<?php
require_once 'config.php';
require_once 'includes/db.php';

echo "Adding course_image column to courses table...\n";

try {
    // Add course_image column
    $db->exec("ALTER TABLE courses ADD COLUMN course_image VARCHAR(255) AFTER description");
    echo "✓ Added course_image column\n";
    
    echo "\n✅ Course image column added successfully!\n";
    
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "⚠️  Column already exists. Continuing...\n";
    } else {
        echo "❌ Error: " . $e->getMessage() . "\n";
    }
}

echo "\nDone.\n";
?>
