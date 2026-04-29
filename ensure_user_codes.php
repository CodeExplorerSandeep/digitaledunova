<?php
require_once 'includes/db.php';

echo "Checking users without user_code...\n";

try {
    // Get users without user_code
    $stmt = $db->query("SELECT user_id FROM users WHERE user_code IS NULL OR user_code = ''");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($users) > 0) {
        echo "Found " . count($users) . " users without user_code. Generating...\n";
        
        // Get the max user_code
        $stmt = $db->query("SELECT MAX(CAST(user_code AS UNSIGNED)) as max_code FROM users WHERE user_code IS NOT NULL AND user_code REGEXP '^[0-9]+$'");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $next_code = ($result['max_code'] ?? 999) + 1;
        
        if ($next_code < 1000) {
            $next_code = 1000;
        }
        
        foreach ($users as $user) {
            $update = $db->prepare("UPDATE users SET user_code = ? WHERE user_id = ?");
            $update->execute([(string)$next_code, $user['user_id']]);
            echo "User ID {$user['user_id']}: Assigned user_code $next_code\n";
            $next_code++;
        }
    } else {
        echo "All users already have user_code values.\n";
    }
    
    echo "\nOperation completed successfully!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
