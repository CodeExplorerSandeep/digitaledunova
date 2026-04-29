<?php
require_once 'includes/db.php';

echo "Adding username column to users table...\n";

try {
    // Add username column
    $sql = "ALTER TABLE users ADD COLUMN username VARCHAR(50) UNIQUE AFTER email";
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

echo "Generating usernames for existing users...\n";

try {
    // Get all users without usernames
    $stmt = $db->query("SELECT user_id, fname, lname FROM users WHERE username IS NULL OR username = ''");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($users as $user) {
        $username = null;
        $attempts = 0;
        $max_attempts = 100;
        $base_name = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $user['fname'] . $user['lname']));
        
        if (empty($base_name)) {
            $base_name = 'user';
        }
        
        // Generate unique username
        while ($username === null && $attempts < $max_attempts) {
            if ($attempts == 0) {
                $username = $base_name;
            } else {
                $username = $base_name . $attempts;
            }
            
            // Check if it's unique
            $check = $db->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
            $check->execute([$username]);
            if ($check->fetchColumn() > 0) {
                $username = null; // Not unique, try again
            }
            $attempts++;
        }
        
        if ($username) {
            $update = $db->prepare("UPDATE users SET username = ? WHERE user_id = ?");
            $update->execute([$username, $user['user_id']]);
            echo "User ID {$user['user_id']}: Username '$username' assigned.\n";
        } else {
            echo "User ID {$user['user_id']}: Failed to generate unique username after $max_attempts attempts.\n";
        }
    }
    
    echo "\nTotal users updated: " . count($users) . "\n";
    echo "Migration completed successfully!\n";
    
} catch (PDOException $e) {
    echo "Error generating usernames: " . $e->getMessage() . "\n";
    exit(1);
}
?>
