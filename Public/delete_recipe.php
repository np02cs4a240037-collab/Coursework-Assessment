<?php
require_once __DIR__ . '/../config/db.php';

$conn = getDBConnection();

if (!$conn) {
    die("Database connection failed");
}

$id = filterInput($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $conn->prepare("SELECT image_path FROM recipes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $recipe = $result->fetch_assoc();
    
    $stmt = $conn->prepare("DELETE FROM recipes WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        if (!empty($recipe['image_path']) && file_exists($recipe['image_path']) && !str_contains($recipe['image_path'], 'placeholder')) {
            unlink($recipe['image_path']);
        }
        
        header("Location: index.php?deleted=1");
        exit();
    } else {
        $error = "Failed to delete recipe: " . $conn->error;
    }
    $stmt->close();
} else {
    $stmt = $conn->prepare("SELECT title, image_path FROM recipes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $recipe = $result->fetch_assoc();
    $stmt->close();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Recipe</title>
    <?php include '../includes/header.php'; ?>
</head>
<body>
    <?php include '../includes/header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Confirm Delete</h4>
                </div>
                <div class="card-body text-center">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if (isset($recipe)): ?>
                        <div class="mb-4">
                            <?php if (!empty($recipe['image_path'])): ?>
                                <img src="<?php echo escapeOutput($recipe['image_path']); ?>" 
                                     class="img-fluid rounded mb-3" 
                                     alt="<?php echo escapeOutput($recipe['title']); ?>"
                                     style="max-height: 200px; object-fit: cover;"
                                     onerror="this.style.display='none'">
                            <?php endif; ?>
                            
                            <h5 class="mb-3">Are you sure you want to delete:</h5>
                            <h4 class="text-danger mb-4">"<?php echo escapeOutput($recipe['title']); ?>"</h4>
                            <p class="text-muted mb-4"><i class="fas fa-info-circle"></i> This action cannot be undone. All recipe data will be permanently deleted.</p>
                        </div>
                        
                        <div class="d-grid gap-3">
                            <form method="POST" class="d-inline">
                                <button type="submit" class="btn btn-danger btn-lg w-100">
                                    <i class="fas fa-trash"></i> Yes, Delete Recipe Permanently
                                </button>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <h5>Recipe not found</h5>
                            <p>The recipe you're trying to delete doesn't exist.</p>
                        </div>
                    <?php endif; ?>
                    
                    <a href="index.php" class="btn btn-secondary btn-lg mt-3 w-100">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
<?php
$conn->close();
?>