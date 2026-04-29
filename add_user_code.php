<?php
require_once 'includes/db.php';

echo "Adding user_code column to users table...\n";

try {
    // Add user_code column (optional, unique)
    $sql = "ALTER TABLE users ADD COLUMN user_code VARCHAR(20) UNIQUE AFTER username";
    $db->exec($sql);
    echo "Column added successfully.\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Column already exists. Skipping...\n";
    } else {
        echo "Error adding column: " . $e->getMessage() . "\n";
        exit(1);
    }
}

echo "Generating default numeric user codes for existing users...\n";

try {
    // Get all users without user codes
    $stmt = $db->query("SELECT user_id FROM users WHERE user_code IS NULL OR user_code = '' ORDER BY user_id");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Start from 1000
    $current_code = 1000;
    
    foreach ($users as $user) {
        $code = null;
        $attempts = 0;
        $max_attempts = 100;
        
        // Generate unique numeric code
        while ($code === null && $attempts < $max_attempts) {
            $code = (string)$current_code;
            $current_code++;
            
            // Check if it's unique
            $check = $db->prepare("SELECT COUNT(*) FROM users WHERE user_code = ?");
            $check->execute([$code]);
            if ($check->fetchColumn() > 0) {
                $code = null; // Not unique, try again
            }
            $attempts++;
        }
        
        if ($code) {
            $update = $db->prepare("UPDATE users SET user_code = ? WHERE user_id = ?");
            $update->execute([$code, $user['user_id']]);
            echo "User ID {$user['user_id']}: User code '$code' assigned.\n";
        } else {
            echo "User ID {$user['user_id']}: Failed to generate unique user code after $max_attempts attempts.\n";
        }
    }
    
    echo "\nTotal users updated: " . count($users) . "\n";
    echo "Migration completed successfully!\n";
    
} catch (PDOException $e) {
    echo "Error generating user codes: " . $e->getMessage() . "\n";
    exit(1);
}
?>
