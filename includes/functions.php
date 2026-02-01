<?php

function getAllIngredients($conn) {
    $ingredients = [];
    
    $sql = "SELECT name FROM ingredients ORDER BY name";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        $ingredients[] = $row['name'];
    }
    
    $sql2 = "SELECT ingredients FROM recipes";
    $result2 = $conn->query($sql2);
    while ($row = $result2->fetch_assoc()) {
        $recipe_ingredients = json_decode($row['ingredients'], true);
        if (is_array($recipe_ingredients)) {
            $ingredients = array_merge($ingredients, $recipe_ingredients);
        }
    }
    
    return array_unique($ingredients);
}

function displayIngredients($ingredients_json) {
    $ingredients = json_decode($ingredients_json, true);
    if (!is_array($ingredients)) return '<p class="text-muted">No ingredients listed</p>';
    
    $html = '<ul class="list-unstyled ingredients-list mb-0">';
    foreach ($ingredients as $ingredient) {
        $html .= '<li><i class="fas fa-check text-success me-2"></i>' . htmlspecialchars(trim($ingredient)) . '</li>';
    }
    $html .= '</ul>';
    
    return $html;
}
function displayDifficulty($difficulty) {
    $colors = [
        'Easy' => 'success',
        'Medium' => 'warning',
        'Hard' => 'danger'
    ];
    
    $color = $colors[$difficulty] ?? 'secondary';
    
    return '<span class="badge bg-' . $color . '">' . htmlspecialchars($difficulty) . '</span>';
}

function displayRecipeCard($recipe) {
    $html = '<div class="card recipe-card h-100">';
    
    if (!empty($recipe['image_path'])) {
        $html .= '<img src="' . htmlspecialchars($recipe['image_path']) . '" 
                     class="card-img-top recipe-image" 
                     alt="' . htmlspecialchars($recipe['title']) . '"
                     onerror="this.src=\'https://via.placeholder.com/300x200?text=No+Image\'">';
    } else {
        $html .= '<img src="https://via.placeholder.com/300x200?text=No+Image" 
                     class="card-img-top recipe-image" 
                     alt="No image available">';
    }
    
    $html .= '<div class="card-body">';
    $html .= '<h5 class="card-title">' . htmlspecialchars($recipe['title']) . '</h5>';
    $html .= '<div class="mb-2">';
    $html .= '<span class="badge bg-primary">' . htmlspecialchars($recipe['cuisine']) . '</span> ';
    $html .= '<span class="badge bg-success">' . htmlspecialchars($recipe['category']) . '</span> ';
    $html .= displayDifficulty($recipe['difficulty']);
    $html .= '</div>';
    $html .= '<p class="card-text text-muted small">';
    $html .= '<i class="fas fa-clock"></i> Prep: ' . $recipe['prep_time'] . 'min | ';
    $html .= 'Cook: ' . $recipe['cook_time'] . 'min';
    $html .= '</p>';
    
    if (!empty($recipe['description'])) {
        $html .= '<p class="card-text small">' . substr(htmlspecialchars($recipe['description']), 0, 100) . '...</p>';
    }
    
    $html .= '<div class="mt-3">';
    $html .= '<a href="view_recipe.php?id=' . $recipe['id'] . '" class="btn btn-sm btn-outline-danger">';
    $html .= '<i class="fas fa-eye"></i> View';
    $html .= '</a>';
    $html .= '</div>';
    
    $html .= '</div>';
    $html .= '</div>';
    
    return $html;
}

function validateImage($file) {
    $errors = [];
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $max_size = 2 * 1024 * 1024; // 2MB
    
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

function getAllCategories($conn) {
    $categories = [];
    $sql = "SELECT DISTINCT category FROM recipes WHERE category IS NOT NULL ORDER BY category";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row['category'];
    }
    return $categories;
}

function getAllCuisines($conn) {
    $cuisines = [];
    $sql = "SELECT DISTINCT cuisine FROM recipes WHERE cuisine IS NOT NULL ORDER BY cuisine";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        $cuisines[] = $row['cuisine'];
    }
    return $cuisines;
}
?>