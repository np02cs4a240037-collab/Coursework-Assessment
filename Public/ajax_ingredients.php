<?php
require_once '../config/db.php';

header('Content-Type: application/json');

$conn = getDBConnection();

if (isset($_GET['q'])) {
    $search_term = '%' . filterInput($_GET['q']) . '%';
    
    $stmt = $conn->prepare("SELECT name FROM ingredients WHERE name LIKE ? ORDER BY name LIMIT 10");
    $stmt->bind_param("s", $search_term);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $suggestions = [];
    while ($row = $result->fetch_assoc()) {
        $suggestions[] = $row['name'];
    }
    
    $stmt2 = $conn->prepare("SELECT ingredients FROM recipes");
    $stmt2->execute();
    $result2 = $stmt2->get_result();
    
    $all_ingredients = [];
    while ($row = $result2->fetch_assoc()) {
        $recipe_ingredients = json_decode($row['ingredients'], true);
        if (is_array($recipe_ingredients)) {
            $all_ingredients = array_merge($all_ingredients, $recipe_ingredients);
        }
    }
    
    $all_ingredients = array_unique($all_ingredients);
    foreach ($all_ingredients as $ingredient) {
        if (stripos($ingredient, $_GET['q']) !== false && !in_array($ingredient, $suggestions)) {
            $suggestions[] = $ingredient;
        }
        if (count($suggestions) >= 15) break;
    }
    
    echo json_encode(array_values(array_unique($suggestions)));
} else {
    echo json_encode([]);
}

$conn->close();
?>