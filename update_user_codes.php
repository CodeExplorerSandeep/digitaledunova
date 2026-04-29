<?php
require_once 'includes/db.php';

echo "Updating existing user_code values to start from 1000...\n";

try {
    // Get all users ordered by user_id
    $stmt = $db->query("SELECT user_id, user_code FROM users WHERE user_code IS NOT NULL AND user_code != '' ORDER BY user_id");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $new_code = 1000;
    
    foreach ($users as $user) {
        $update = $db->prepare("UPDATE users SET user_code = ? WHERE user_id = ?");
        $update->execute([(string)$new_code, $user['user_id']]);
        echo "User ID {$user['user_id']}: {$user['user_code']} -> $new_code\n";
        $new_code++;
    }
    
    echo "\nTotal users updated: " . count($users) . "\n";
    echo "Migration completed successfully!\n";
    
} catch (PDOException $e) {
    echo "Error updating user_codes: " . $e->getMessage() . "\n";
    exit(1);
}
?>
