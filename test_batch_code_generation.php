<?php
require_once 'includes/db.php';
require_once 'includes/batch_helper.php';

echo "Testing Batch Code Generation Logic\n";
echo "====================================\n\n";

// Test data
$test_cases = [
    ['CNR', 'ALL', 'EM'],
    ['CNR', 'ALL', 'EM'],
    ['C01', 'PCM', 'HM'],
    ['C01', 'PCM', 'HM'],
    ['C01', 'PCM', 'EM'],
    ['C01', 'PCM', 'EM'],
    ['C12', 'PCB', 'BM'],
    ['C12', 'PCB', 'BM'],
];

echo "Test Results:\n";
echo "------------\n";

foreach ($test_cases as $index => $test) {
    list($class_code, $subject_code, $medium) = $test;
    
    $batch_code = generateBatchCode($class_code, $subject_code, $medium);
    $is_unique = isBatchCodeUnique($batch_code);
    
    echo "Test " . ($index + 1) . ": Class=$class_code, Subject=$subject_code, Medium=$medium\n";
    echo "  Generated Code: $batch_code\n";
    echo "  Is Unique: " . ($is_unique ? 'Yes' : 'No') . "\n";
    echo "  Format Check: " . (preg_match('/^BT[A-Z]{3}[A-Z]{3}[A-Z]{2}\d{2}$/', $batch_code) ? 'Valid' : 'Invalid') . "\n";
    echo "\n";
}

// Check existing batch codes in database
echo "\nExisting Batch Codes in Database:\n";
echo "-----------------------------------\n";
$stmt = $db->query("SELECT batch_code, subject_code, medium, created_at FROM batches ORDER BY created_at DESC LIMIT 10");
$existing_batches = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!empty($existing_batches)) {
    foreach ($existing_batches as $batch) {
        echo "  Code: {$batch['batch_code']}, Subject: {$batch['subject_code']}, Medium: {$batch['medium']}\n";
    }
} else {
    echo "  No batches found in database.\n";
}

// Test preview function
echo "\n\nTesting Batch Code Preview Function:\n";
echo "-------------------------------------\n";
$preview_test_cases = [
    ['CNR', 'ALL', 'EM'],
    ['C01', 'PCM', 'HM'],
    ['C12', 'PCB', 'BM'],
];

foreach ($preview_test_cases as $test) {
    list($class_code, $subject_code, $medium) = $test;
    $preview = previewBatchCode($class_code, $subject_code, $medium);
    echo "  Class=$class_code, Subject=$subject_code, Medium=$medium => Preview: $preview\n";
}

echo "\n\nTest completed successfully!\n";
echo "====================================\n";
?>
