<?php
require_once __DIR__ . '/../config/db.php';

$conn = getDBConnection();

if (!$conn) {
    die("Database connection failed");
}

$id = filterInput($_GET['id'] ?? 0);
$errors = [];
$success = false;

$stmt = $conn->prepare("SELECT * FROM recipes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$recipe = $result->fetch_assoc();

if (!$recipe) {
    die("Recipe not found");
}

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
    $current_image = filterInput($_POST['current_image'] ?? '');
    
    $image_path = $current_image;
    
    if (empty($title)) {
        $errors[] = "Title is required";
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
              
                if (!empty($current_image) && file_exists($current_image) && !str_contains($current_image, 'placeholder')) {
                    unlink($current_image);
                }
                $image_path = $target_path;
            } else {
                $errors[] = "Failed to upload image";
            }
        } else {
            $errors = array_merge($errors, $image_errors);
        }
    }
    
    if (isset($_POST['remove_image']) && $_POST['remove_image'] == '1') {
        if (!empty($current_image) && file_exists($current_image) && !str_contains($current_image, 'placeholder')) {
            unlink($current_image);
        }
        $image_path = '';
    }
    
    if (empty($errors)) {
        $ingredients_array = array_map('trim', explode(',', $ingredients));
        $ingredients_json = json_encode($ingredients_array);
        
        $stmt = $conn->prepare("UPDATE recipes SET title=?, description=?, ingredients=?, instructions=?, prep_time=?, cook_time=?, difficulty=?, cuisine=?, category=?, image_path=? WHERE id=?");
        $stmt->bind_param("ssssiissssi", $title, $description, $ingredients_json, $instructions, $prep_time, $cook_time, $difficulty, $cuisine, $category, $image_path, $id);
        
        if ($stmt->execute()) {
            $success = true;
            $recipe['title'] = $title;
            $recipe['description'] = $description;
            $recipe['ingredients'] = $ingredients_json;
            $recipe['instructions'] = $instructions;
            $recipe['prep_time'] = $prep_time;
            $recipe['cook_time'] = $cook_time;
            $recipe['difficulty'] = $difficulty;
            $recipe['cuisine'] = $cuisine;
            $recipe['category'] = $category;
            $recipe['image_path'] = $image_path;
        } else {
            $errors[] = "Update failed: " . $conn->error;
        }
        $stmt->close();
    }
}

$ingredients_list = '';
if (!empty($recipe['ingredients'])) {
    $ingredients_array = json_decode($recipe['ingredients'], true);
    if (is_array($ingredients_array)) {
        $ingredients_list = implode(', ', $ingredients_array);
    }
}

function validateImage($file) {
    $errors = [];
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $max_size = 2 * 1024 * 1024;
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'File upload error';
    }
    
    if (!in_array($file['type'], $allowed_types)) {
        $errors[] = 'Only JPG, PNG, GIF, and WebP images are allowed';
    }
    
    if ($file['size'] > $max_size) {
        $errors[] = 'Image size must be less than 2MB';
    }
    
    return $errors;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Recipe: <?php echo escapeOutput($recipe['title']); ?></title>
    <?php include '../includes/header.php'; ?>
    <style>
        .image-preview {
            max-width: 300px;
            max-height: 200px;
            object-fit: cover;
            border-radius: 5px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container">
        <nav class="mb-4">
            <a href="view_recipe.php?id=<?php echo $id; ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Recipe
            </a>
            <a href="index.php" class="btn btn-outline-primary">
                <i class="fas fa-home"></i> Home
            </a>
        </nav>
        
        <h1 class="mb-4">Edit Recipe: <?php echo escapeOutput($recipe['title']); ?></h1>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show">
                ✅ Recipe updated successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
            <input type="hidden" name="current_image" value="<?php echo escapeOutput($recipe['image_path']); ?>">
            
            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Recipe Title *</label>
                                <input type="text" name="title" class="form-control" 
                                       value="<?php echo escapeOutput($recipe['title']); ?>" required>
                                <div class="invalid-feedback">Please enter a recipe title.</div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3"><?php echo escapeOutput($recipe['description']); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Ingredients (comma-separated) *</label>
                                <textarea name="ingredients" class="form-control" rows="4" 
                                          id="ingredient-search"
                                          required><?php echo escapeOutput($ingredients_list); ?></textarea>
                                <small class="text-muted">Separate with commas: Flour, Onion, Garlic, Ginger</small>
                                <div class="invalid-feedback">Please enter at least one ingredient.</div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Instructions *</label>
                                <textarea name="instructions" class="form-control" rows="6" required><?php echo escapeOutput($recipe['instructions']); ?></textarea>
                                <div class="invalid-feedback">Please enter cooking instructions.</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Recipe Image</h5>
                            
                            <?php if (!empty($recipe['image_path'])): ?>
                                <div class="mb-3 text-center">
                                    <img src="<?php echo escapeOutput($recipe['image_path']); ?>" 
                                         class="image-preview"
                                         alt="Current recipe image"
                                         onerror="this.style.display='none'">
                                </div>
                                
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="removeImage">
                                    <label class="form-check-label" for="removeImage">
                                        Remove current image
                                    </label>
                                </div>
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label class="form-label">Upload New Image</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                                <small class="text-muted">Max 2MB (JPG, PNG, GIF, WebP)</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Recipe Details</h5>
                            
                            <div class="mb-3">
                                <label class="form-label">Cuisine *</label>
                                <input type="text" name="cuisine" class="form-control" 
                                       value="<?php echo escapeOutput($recipe['cuisine']); ?>" required>
                                <div class="invalid-feedback">Please enter cuisine type.</div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Category *</label>
                                <select name="category" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <option value="Appetizer" <?php echo $recipe['category'] == 'Appetizer' ? 'selected' : ''; ?>>Appetizer</option>
                                    <option value="Main Course" <?php echo $recipe['category'] == 'Main Course' ? 'selected' : ''; ?>>Main Course</option>
                                    <option value="Snack" <?php echo $recipe['category'] == 'Snack' ? 'selected' : ''; ?>>Snack</option>
                                    <option value="Breakfast" <?php echo $recipe['category'] == 'Breakfast' ? 'selected' : ''; ?>>Breakfast</option>
                                    <option value="Dessert" <?php echo $recipe['category'] == 'Dessert' ? 'selected' : ''; ?>>Dessert</option>
                                    <option value="Beverage" <?php echo $recipe['category'] == 'Beverage' ? 'selected' : ''; ?>>Beverage</option>
                                </select>
                                <div class="invalid-feedback">Please select a category.</div>
                            </div>
                            
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label">Prep Time (min)</label>
                                    <input type="number" name="prep_time" class="form-control" 
                                           value="<?php echo escapeOutput($recipe['prep_time']); ?>" min="1" required>
                                </div>
                                
                                <div class="col-6 mb-3">
                                    <label class="form-label">Cook Time (min)</label>
                                    <input type="number" name="cook_time" class="form-control" 
                                           value="<?php echo escapeOutput($recipe['cook_time']); ?>" min="1" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Difficulty</label>
                                <select name="difficulty" class="form-select">
                                    <option value="Easy" <?php echo $recipe['difficulty'] == 'Easy' ? 'selected' : ''; ?>>Easy</option>
                                    <option value="Medium" <?php echo $recipe['difficulty'] == 'Medium' ? 'selected' : ''; ?>>Medium</option>
                                    <option value="Hard" <?php echo $recipe['difficulty'] == 'Hard' ? 'selected' : ''; ?>>Hard</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-save"></i> Update Recipe
                        </button>
                        <a href="view_recipe.php?id=<?php echo $id; ?>" class="btn btn-secondary">Cancel</a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
        
        const imageInput = document.querySelector('input[name="image"]');
        if (imageInput) {
            imageInput.addEventListener('change', function(e) {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        let previewContainer = document.querySelector('.image-preview-container');
                        if (!previewContainer) {
                            previewContainer = document.createElement('div');
                            previewContainer.className = 'image-preview-container text-center mb-3';
                            imageInput.parentNode.insertBefore(previewContainer, imageInput);
                        }
                        
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'image-preview';
                        img.style.maxWidth = '300px';
                        img.style.maxHeight = '200px';
                        img.style.objectFit = 'cover';
                        img.style.borderRadius = '5px';
                        
                        previewContainer.innerHTML = '';
                        previewContainer.appendChild(img);
                    }
                    reader.readAsDataURL(this.files[0]);
                }
            });
        }
    });
    </script>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
<?php
$conn->close();
?>