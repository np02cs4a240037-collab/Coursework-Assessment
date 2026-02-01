<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$conn = getDBConnection();

if (!$conn) {
    die("Database connection failed");
}

$id = filterInput($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM recipes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$recipe = $result->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $recipe ? escapeOutput($recipe['title']) : 'Recipe Not Found'; ?></title>
    <?php include '../includes/header.php'; ?>
    <style>
        .recipe-header { 
            background: white; 
            padding: 30px; 
            border-radius: 10px; 
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .ingredients-list { 
            list-style: none; 
            padding-left: 0; 
        }
        .ingredients-list li { 
            padding: 10px 0; 
            border-bottom: 1px solid #eee; 
            display: flex;
            align-items: center;
        }
        .ingredients-list li:last-child {
            border-bottom: none;
        }
        .instructions {
            white-space: pre-line;
            line-height: 1.8;
            font-size: 1.1rem;
        }
        .time-badge {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 8px 15px;
            border-radius: 20px;
            display: inline-block;
            margin-right: 10px;
        }
        .recipe-image-large {
            max-height: 400px;
            object-fit: cover;
            border-radius: 10px;
            width: 100%;
        }
        .action-buttons .btn {
            min-width: 120px;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container">
        <nav class="mb-4">
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Recipes
            </a>
        </nav>

        <?php if ($recipe): ?>
            <div class="recipe-header">
                <div class="row">
                    <?php if (!empty($recipe['image_path'])): ?>
                    <div class="col-md-5 mb-4 mb-md-0">
                        <img src="<?php echo escapeOutput($recipe['image_path']); ?>" 
                             class="recipe-image-large" 
                             alt="<?php echo escapeOutput($recipe['title']); ?>"
                             onerror="this.src='https://via.placeholder.com/600x400?text=No+Image'">
                    </div>
                    <?php endif; ?>
                    
                    <div class="col-md-<?php echo !empty($recipe['image_path']) ? '7' : '12'; ?>">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h1 class="display-5 mb-2"><?php echo escapeOutput($recipe['title']); ?></h1>
                                
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    <span class="badge bg-primary fs-6"><?php echo escapeOutput($recipe['cuisine']); ?></span>
                                    <span class="badge bg-success fs-6"><?php echo escapeOutput($recipe['category']); ?></span>
                                    <?php echo displayDifficulty($recipe['difficulty']); ?>
                                </div>
                            </div>
                            
                            <div class="action-buttons">
                                <a href="edit_recipe.php?id=<?php echo $recipe['id']; ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="delete_recipe.php?id=<?php echo $recipe['id']; ?>" 
                                   class="btn btn-outline-danger btn-sm"
                                   onclick="return confirm('Are you sure you want to delete this recipe?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </div>
                        </div>
                        
                        <div class="d-flex flex-wrap gap-3 mb-4">
                            <div class="time-badge">
                                <i class="fas fa-clock text-primary"></i>
                                <strong>Prep:</strong> <?php echo $recipe['prep_time']; ?> min
                            </div>
                            <div class="time-badge">
                                <i class="fas fa-fire text-danger"></i>
                                <strong>Cook:</strong> <?php echo $recipe['cook_time']; ?> min
                            </div>
                            <div class="time-badge">
                                <i class="fas fa-stopwatch text-success"></i>
                                <strong>Total:</strong> <?php echo $recipe['prep_time'] + $recipe['cook_time']; ?> min
                            </div>
                        </div>
                        
                        <?php if (!empty($recipe['description'])): ?>
                            <div class="mb-4">
                                <h5 class="text-muted">About this recipe</h5>
                                <p class="lead"><?php echo escapeOutput($recipe['description']); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="text-muted">
                            <small>
                                <i class="fas fa-calendar"></i> Added on <?php echo date('F j, Y', strtotime($recipe['created_at'])); ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-shopping-basket"></i> Ingredients</h5>
                        </div>
                        <div class="card-body">
                            <?php echo displayIngredients($recipe['ingredients']); ?>
                            
                            <div class="mt-4">
                                <h6 class="text-muted">Recipe Tags</h6>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge bg-info"><?php echo escapeOutput($recipe['cuisine']); ?></span>
                                    <span class="badge bg-secondary"><?php echo escapeOutput($recipe['category']); ?></span>
                                    <span class="badge bg-warning"><?php echo escapeOutput($recipe['difficulty']); ?></span>
                                    <?php if ($recipe['prep_time'] < 20): ?>
                                        <span class="badge bg-primary">Quick Prep</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0"><i class="fas fa-list-ol"></i> Cooking Instructions</h5>
                        </div>
                        <div class="card-body">
                            <div class="instructions">
                                <?php echo nl2br(escapeOutput($recipe['instructions'])); ?>
                            </div>
                            
                            <div class="mt-4 p-3 bg-light rounded">
                                <h6><i class="fas fa-lightbulb text-warning"></i> Pro Tips</h6>
                                <ul class="mb-0">
                                    <li>Always taste and adjust seasoning at the end</li>
                                    <li>Use fresh ingredients for best results</li>
                                    <li>Prep all ingredients before starting to cook</li>
                                    <li>Let food rest before serving when appropriate</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card mt-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Nutritional Information (Approximate)</h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-3">
                                    <h5 class="text-danger">250</h5>
                                    <small>Calories</small>
                                </div>
                                <div class="col-3">
                                    <h5 class="text-danger">15g</h5>
                                    <small>Protein</small>
                                </div>
                                <div class="col-3">
                                    <h5 class="text-danger">30g</h5>
                                    <small>Carbs</small>
                                </div>
                                <div class="col-3">
                                    <h5 class="text-danger">8g</h5>
                                    <small>Fat</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php
            $related_sql = "SELECT * FROM recipes WHERE cuisine = ? AND id != ? LIMIT 3";
            $related_stmt = $conn->prepare($related_sql);
            $related_stmt->bind_param("si", $recipe['cuisine'], $recipe['id']);
            $related_stmt->execute();
            $related_result = $related_stmt->get_result();
            
            if ($related_result->num_rows > 0):
            ?>
            <div class="mt-5">
                <h3 class="mb-4">More <?php echo escapeOutput($recipe['cuisine']); ?> Recipes</h3>
                <div class="row">
                    <?php while($related = $related_result->fetch_assoc()): ?>
                    <div class="col-md-4">
                        <div class="card">
                            <?php if (!empty($related['image_path'])): ?>
                                <img src="<?php echo htmlspecialchars($related['image_path']); ?>" 
                                     class="card-img-top" 
                                     alt="<?php echo htmlspecialchars($related['title']); ?>"
                                     style="height: 150px; object-fit: cover;">
                            <?php endif; ?>
                            <div class="card-body">
                                <h6><?php echo htmlspecialchars($related['title']); ?></h6>
                                <a href="view_recipe.php?id=<?php echo $related['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger">View Recipe</a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <?php 
            endif;
            $related_stmt->close();
            ?>
            
        <?php else: ?>
            <div class="alert alert-danger text-center py-5">
                <h4><i class="fas fa-exclamation-triangle"></i> Recipe not found!</h4>
                <p class="mb-4">The recipe you're looking for doesn't exist or has been removed.</p>
                <a href="index.php" class="btn btn-danger">Browse all recipes</a>
            </div>
        <?php endif; ?>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
<?php
if ($conn) $conn->close();
?>