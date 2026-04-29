<?php
require_once 'includes/db.php';

echo "Updating existing user IDs to start from 1000 sequentially...\n";

try {
    // Disable foreign key checks temporarily
    $db->exec("SET FOREIGN_KEY_CHECKS = 0");
    
    // Get all users ordered by current user_id
    $stmt = $db->query("SELECT user_id FROM users ORDER BY user_id");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get the maximum user_id to determine starting point
    $stmt = $db->query("SELECT MAX(user_id) as max_id FROM users");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $max_id = $result['max_id'] ?? 0;
    
    // Start from 1000 or max_id + 1, whichever is higher
    $new_id = max(1000, $max_id + 1);
    
    $id_mapping = [];
    
    // Create mapping of old IDs to new IDs (only for IDs below 1000)
    foreach ($users as $user) {
        if ($user['user_id'] < 1000) {
            $id_mapping[$user['user_id']] = $new_id;
            $new_id++;
        }
    }
    
    // Update all related tables with new IDs
    foreach ($id_mapping as $old_id => $new_id) {
        echo "Updating user_id from $old_id to $new_id...\n";
        
        // Update users table
        $stmt = $db->prepare("UPDATE users SET user_id = ? WHERE user_id = ?");
        $stmt->execute([$new_id, $old_id]);
        
        // Update students table
        $stmt = $db->prepare("UPDATE students SET user_id = ? WHERE user_id = ?");
        $stmt->execute([$new_id, $old_id]);
        
        // Update parents table
        $stmt = $db->prepare("UPDATE parents SET user_id = ? WHERE user_id = ?");
        $stmt->execute([$new_id, $old_id]);
        
        // Update teachers table
        $stmt = $db->prepare("UPDATE teachers SET user_id = ? WHERE user_id = ?");
        $stmt->execute([$new_id, $old_id]);
        
        // Update audit_logs table (if exists)
        try {
            $stmt = $db->prepare("UPDATE audit_logs SET user_id = ? WHERE user_id = ?");
            $stmt->execute([$new_id, $old_id]);
        } catch (PDOException $e) {
            // Table doesn't exist, skip
        }
        
        // Update payments table
        try {
            $stmt = $db->prepare("UPDATE payments SET user_id = ? WHERE user_id = ?");
            $stmt->execute([$new_id, $old_id]);
        } catch (PDOException $e) {
            // Table doesn't exist, skip
        }
    }
    
    // Update auto_increment to start from the next ID
    $db->exec("ALTER TABLE users AUTO_INCREMENT = $new_id");
    
    // Re-enable foreign key checks
    $db->exec("SET FOREIGN_KEY_CHECKS = 1");
    
    echo "\nTotal users updated: " . count($users) . "\n";
    echo "New auto_increment value: $new_id\n";
    echo "Migration completed successfully!\n";
    
} catch (PDOException $e) {
    echo "Error updating user IDs: " . $e->getMessage() . "\n";
    // Re-enable foreign key checks on error
    $db->exec("SET FOREIGN_KEY_CHECKS = 1");
    exit(1);
}
?>
