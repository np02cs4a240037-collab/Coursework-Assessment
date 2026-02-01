<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$conn = getDBConnection();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Food Recipe</title>
    <?php include '../includes/header.php'; ?>
</head>
<body>
    <?php 
    $page_title = "Add New Recipe";
    include '../includes/header.php'; 
    ?>

    <div class="container">
        <nav class="mb-4">
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Recipes
            </a>
        </nav>

        <?php if (!$conn): ?>
            <div class="alert alert-danger">Database not connected. Run setup first.</div>
        <?php exit(); endif; ?>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = filterInput($_POST['title'] ?? '');
            $description = filterInput($_POST['description'] ?? '');
            $ingredients = filterInput($_POST['ingredients'] ?? '');
            $instructions = filterInput($_POST['instructions'] ?? '');
            $prep_time = filterInput($_POST['prep_time'] ?? 15);
            $cook_time = filterInput($_POST['cook_time'] ?? 30);
            $difficulty = filterInput($_POST['difficulty'] ?? 'Medium');
            $cuisine = filterInput($_POST['cuisine'] ?? '');
            $category = filterInput($_POST['category'] ?? '');
            
            $image_path = '';
            $errors = [];
            
            if (empty($title)) {
                $errors[] = "Recipe title is required";
            }
            if (empty($ingredients)) {
                $errors[] = "Ingredients are required";
            }
            if (empty($instructions)) {
                $errors[] = "Instructions are required";
            }
            
            if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
                $image_errors = validateImage($_FILES['image']);
                if (empty($image_errors)) {
                    $upload_dir = 'uploads/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    
                    $file_ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    $file_name = 'recipe_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
                    $target_path = $upload_dir . $file_name;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                        $image_path = $target_path;
                    } else {
                        $errors[] = "Failed to upload image";
                    }
                } else {
                    $errors = array_merge($errors, $image_errors);
                }
            }
            
            if (empty($errors)) {
                $ingredients_array = array_map('trim', explode(',', $ingredients));
                $ingredients_json = json_encode($ingredients_array);
                
                $stmt = $conn->prepare("INSERT INTO recipes (title, description, ingredients, instructions, prep_time, cook_time, difficulty, cuisine, category, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssiissss", $title, $description, $ingredients_json, $instructions, $prep_time, $cook_time, $difficulty, $cuisine, $category, $image_path);
                
                if ($stmt->execute()) {
                    $recipe_id = $stmt->insert_id;
                    echo '<div class="alert alert-success alert-dismissible fade show">
                            ✅ Recipe added successfully! 
                            <a href="view_recipe.php?id=' . $recipe_id . '" class="alert-link">View recipe</a>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                          </div>';
                    
                    $title = $description = $ingredients = $instructions = $cuisine = $category = '';
                    $prep_time = 15;
                    $cook_time = 30;
                    $difficulty = 'Medium';
                } else {
                    echo '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
                }
                $stmt->close();
            } else {
                echo '<div class="alert alert-danger"><ul class="mb-0">';
                foreach ($errors as $error) {
                    echo '<li>' . $error . '</li>';
                }
                echo '</ul></div>';
            }
        }
        ?>

        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h4 class="mb-0"><i class="fas fa-plus-circle"></i> Add New Food Recipe</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Recipe Title *</label>
                                        <input type="text" name="title" class="form-control" 
                                               value="<?php echo isset($title) ? escapeOutput($title) : ''; ?>" 
                                               required>
                                        <div class="invalid-feedback">Please enter a recipe title.</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea name="description" class="form-control" rows="3"><?php echo isset($description) ? escapeOutput($description) : ''; ?></textarea>
                                        <small class="text-muted">Brief description of your recipe</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Ingredients (comma-separated) *</label>
                                        <textarea name="ingredients" class="form-control" rows="4" 
                                                  id="ingredient-search"
                                                  placeholder="e.g., Flour, Onion, Garlic, Ginger, Chicken, Salt, Pepper" 
                                                  required><?php echo isset($ingredients) ? escapeOutput($ingredients) : ''; ?></textarea>
                                        <small class="text-muted">Separate ingredients with commas</small>
                                        <div class="invalid-feedback">Please enter at least one ingredient.</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Instructions *</label>
                                        <textarea name="instructions" class="form-control" rows="6" required><?php echo isset($instructions) ? escapeOutput($instructions) : ''; ?></textarea>
                                        <small class="text-muted">Step-by-step cooking instructions</small>
                                        <div class="invalid-feedback">Please enter cooking instructions.</div>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Recipe Image</label>
                                        <input type="file" name="image" class="form-control" accept="image/*">
                                        <small class="text-muted">Max 2MB (JPG, PNG, GIF, WebP)</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Cuisine *</label>
                                        <input type="text" name="cuisine" class="form-control" 
                                               value="<?php echo isset($cuisine) ? escapeOutput($cuisine) : ''; ?>" 
                                               required>
                                        <div class="invalid-feedback">Please enter cuisine type.</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Category *</label>
                                        <select name="category" class="form-select" required>
                                            <option value="">Select Category</option>
                                            <option value="Appetizer" <?php echo (isset($category) && $category == 'Appetizer') ? 'selected' : ''; ?>>Appetizer</option>
                                            <option value="Main Course" <?php echo (isset($category) && $category == 'Main Course') ? 'selected' : ''; ?>>Main Course</option>
                                            <option value="Snack" <?php echo (isset($category) && $category == 'Snack') ? 'selected' : ''; ?>>Snack</option>
                                            <option value="Breakfast" <?php echo (isset($category) && $category == 'Breakfast') ? 'selected' : ''; ?>>Breakfast</option>
                                            <option value="Dessert" <?php echo (isset($category) && $category == 'Dessert') ? 'selected' : ''; ?>>Dessert</option>
                                            <option value="Beverage" <?php echo (isset($category) && $category == 'Beverage') ? 'selected' : ''; ?>>Beverage</option>
                                        </select>
                                        <div class="invalid-feedback">Please select a category.</div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-6 mb-3">
                                            <label class="form-label">Prep Time (min)</label>
                                            <input type="number" name="prep_time" class="form-control" 
                                                   value="<?php echo isset($prep_time) ? escapeOutput($prep_time) : 15; ?>" 
                                                   min="1" required>
                                        </div>
                                        
                                        <div class="col-6 mb-3">
                                            <label class="form-label">Cook Time (min)</label>
                                            <input type="number" name="cook_time" class="form-control" 
                                                   value="<?php echo isset($cook_time) ? escapeOutput($cook_time) : 30; ?>" 
                                                   min="1" required>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Difficulty</label>
                                        <select name="difficulty" class="form-select">
                                            <option value="Easy" <?php echo (isset($difficulty) && $difficulty == 'Easy') ? 'selected' : ''; ?>>Easy</option>
                                            <option value="Medium" <?php echo (isset($difficulty) && $difficulty == 'Medium') ? 'selected' : ''; ?>>Medium</option>
                                            <option value="Hard" <?php echo (isset($difficulty) && $difficulty == 'Hard') ? 'selected' : ''; ?>>Hard</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-danger btn-lg">
                                    <i class="fas fa-save"></i> Save Recipe
                                </button>
                                <a href="index.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-lightbulb"></i> Tips for Great Recipes</h5>
                    </div>
                    <div class="card-body">
                        <ul class="mb-0">
                            <li>Be specific with ingredient quantities when possible</li>
                            <li>List ingredients in the order they're used</li>
                            <li>Number your instructions for clarity</li>
                            <li>Include cooking times and temperatures</li>
                            <li>Mention any special equipment needed</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    (function () {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()
    
    document.addEventListener('DOMContentLoaded', function() {
        initAutocomplete('ingredient-search', 'ajax_ingredients.php');
    });
    </script>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
<?php
if ($conn) $conn->close();
?>