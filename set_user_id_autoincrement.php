<?php
require_once 'includes/db.php';

echo "Setting user_id auto_increment to start from 1000...\n";

try {
    // Get the maximum user_id
    $stmt = $db->query("SELECT MAX(user_id) as max_id FROM users");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $max_id = $result['max_id'] ?? 0;
    
    // Set auto_increment to max of 1000 or current max + 1
    $auto_increment = max($max_id + 1, 1000);
    
    $sql = "ALTER TABLE users AUTO_INCREMENT = $auto_increment";
    $db->exec($sql);
    
    echo "Auto_increment set to: $auto_increment\n";
    echo "New user IDs will start from: $auto_increment\n";
    echo "Operation completed successfully!\n";
    
} catch (PDOException $e) {
    echo "Error setting auto_increment: " . $e->getMessage() . "\n";
    exit(1);
}
?>
