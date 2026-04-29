<?php
require_once 'includes/db.php';

echo "Dropping username column from users table...\n";

try {
    $sql = "ALTER TABLE users DROP COLUMN username";
    $db->exec($sql);
    echo "Column dropped successfully.\n";
    echo "Operation completed successfully!\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Unknown column") !== false) {
        echo "Column does not exist. Skipping...\n";
    } else {
        echo "Error dropping column: " . $e->getMessage() . "\n";
        exit(1);
    }
}
?>
