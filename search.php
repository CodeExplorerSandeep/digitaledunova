<?php
require_once 'includes/db.php';

header('Content-Type: application/json');

$query = $_GET['q'] ?? '';
$results = [];

if (strlen($query) < 2) {
    echo json_encode($results);
    exit();
}

try {
    // Search courses
    $courseStmt = $db->prepare("SELECT course_id as id, title, description, 'course' as type 
                                 FROM courses 
                                 WHERE (title LIKE ? OR description LIKE ?) 
                                 AND status = 'active' 
                                 LIMIT 5");
    $searchTerm = "%$query%";
    $courseStmt->execute([$searchTerm, $searchTerm]);
    $courses = $courseStmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($courses as $course) {
        $results[] = $course;
    }
    
    // Search batches
    $batchStmt = $db->prepare("SELECT b.batch_id as id, b.batch_code as title, c.title as description, 'batch' as type 
                               FROM batches b 
                               JOIN courses c ON b.course_id = c.course_id 
                               WHERE (b.batch_code LIKE ? OR c.title LIKE ?) 
                               AND b.status = 'active' 
                               LIMIT 5");
    $batchStmt->execute([$searchTerm, $searchTerm]);
    $batches = $batchStmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($batches as $batch) {
        $results[] = $batch;
    }
    
    // Search materials (only if user is logged in)
    if (isset($_SESSION['user_id'])) {
        $materialStmt = $db->prepare("SELECT m.material_id as id, m.title, m.description, 'material' as type 
                                      FROM materials m 
                                      WHERE (m.title LIKE ? OR m.description LIKE ?) 
                                      LIMIT 5");
        $materialStmt->execute([$searchTerm, $searchTerm]);
        $materials = $materialStmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($materials as $material) {
            $results[] = $material;
        }
    }
    
} catch (PDOException $e) {
    error_log("Search error: " . $e->getMessage());
}

echo json_encode($results);
?>
