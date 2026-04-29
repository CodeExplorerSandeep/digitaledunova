<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php';
require_once 'includes/header.php';

$search_query = isset($_GET['q']) ? trim($_GET['q']) : '';
$search_query = htmlspecialchars($search_query);

$page_title = 'Search - ' . $search_query;
$header_title = 'Search Results';

$results = [];

if (!empty($search_query)) {
    try {
        $searchTerm = "%$search_query%";
        
        // Search courses
        if (isset($_SESSION['role']) && $db) {
            $courseStmt = $db->prepare("SELECT course_id as id, title, description, 'course' as type 
                                         FROM courses 
                                         WHERE (title LIKE ? OR description LIKE ?) 
                                         AND status = 'active' 
                                         LIMIT 10");
            $courseStmt->execute([$searchTerm, $searchTerm]);
            $courses = $courseStmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($courses as $course) {
                $course['url'] = '/digitaledunova/' . $_SESSION['role'] . '/courses.php';
                $results[] = $course;
            }
        }
        
        // Search batches
        if ($db) {
            $batchStmt = $db->prepare("SELECT b.batch_id as id, b.batch_code as title, c.title as description, 'batch' as type 
                                       FROM batches b 
                                       JOIN courses c ON b.course_id = c.course_id 
                                       WHERE (b.batch_code LIKE ? OR c.title LIKE ?) 
                                       AND b.status = 'active' 
                                       LIMIT 10");
            $batchStmt->execute([$searchTerm, $searchTerm]);
            $batches = $batchStmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($batches as $batch) {
                $batch['url'] = isset($_SESSION['role']) ? '/digitaledunova/' . $_SESSION['role'] . '/batches.php' : '/digitaledunova/index.php';
                $results[] = $batch;
            }
        }
        
        // Search materials (only if user is logged in)
        if (isset($_SESSION['user_id']) && isset($_SESSION['role']) && $db) {
            $materialStmt = $db->prepare("SELECT m.material_id as id, m.title, m.description, 'material' as type 
                                          FROM materials m 
                                          WHERE (m.title LIKE ? OR m.description LIKE ?) 
                                          LIMIT 10");
            $materialStmt->execute([$searchTerm, $searchTerm]);
            $materials = $materialStmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($materials as $material) {
                $material['url'] = '/digitaledunova/' . $_SESSION['role'] . '/materials.php';
                $results[] = $material;
            }
        }
        
    } catch (PDOException $e) {
        error_log("Search error: " . $e->getMessage());
    }
}
?>

<div class="content">
    <div class="card">
        <div class="card-header">
            <h2>Search Results</h2>
            <?php if (!empty($search_query)): ?>
                <p class="text-muted">Showing results for: "<strong><?php echo $search_query; ?></strong>"</p>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <?php if (empty($search_query)): ?>
                <p class="text-muted">Please enter a search term.</p>
                <a href="/digitaledunova/index.php" class="btn">Go to Home</a>
            <?php elseif (empty($results)): ?>
                <div class="no-results">
                    <i class="fas fa-search" style="font-size: 48px; color: var(--text-secondary); margin-bottom: 20px;"></i>
                    <p class="text-muted">No results found for "<?php echo $search_query; ?>"</p>
                    <p class="text-muted">Try different keywords or check your spelling.</p>
                    <br>
                    <a href="/digitaledunova/index.php" class="btn">Go to Home</a>
                </div>
            <?php else: ?>
                <div class="search-results">
                    <?php foreach ($results as $result): ?>
                        <div class="search-result-item">
                            <div class="result-type">
                                <span class="badge badge-<?php echo $result['type']; ?>">
                                    <?php echo ucfirst($result['type']); ?>
                                </span>
                            </div>
                            <h3 class="result-title">
                                <a href="<?php echo $result['url']; ?>">
                                    <?php echo htmlspecialchars($result['title']); ?>
                                </a>
                            </h3>
                            <p class="result-description">
                                <?php echo htmlspecialchars($result['description']); ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.no-results {
    text-align: center;
    padding: 40px 20px;
}

.search-results {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.search-result-item {
    padding: 20px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.2s ease;
}

body.light-mode .search-result-item {
    background: rgba(0, 0, 0, 0.02);
    border: 1px solid rgba(0, 0, 0, 0.1);
}

.search-result-item:hover {
    background: rgba(255, 255, 255, 0.1);
    transform: translateY(-2px);
}

body.light-mode .search-result-item:hover {
    background: rgba(0, 0, 0, 0.05);
}

.result-type {
    margin-bottom: 10px;
}

.badge-course {
    background: rgba(255, 23, 68, 0.2);
    color: var(--primary-red);
}

.badge-batch {
    background: rgba(30, 136, 229, 0.2);
    color: var(--soft-blue);
}

.badge-material {
    background: rgba(0, 229, 118, 0.2);
    color: var(--success-color);
}

.result-title {
    margin: 0 0 10px 0;
    font-size: 18px;
}

.result-title a {
    color: var(--text-primary);
    text-decoration: none;
    transition: color 0.2s ease;
}

.result-title a:hover {
    color: var(--primary-red);
}

.result-description {
    color: var(--text-secondary);
    margin: 0;
    font-size: 14px;
}
</style>

<?php require_once 'includes/footer.php'; ?>
