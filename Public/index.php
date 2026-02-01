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
    <title>Food Recipe Database</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 20px;
        }
        .recipe-card {
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
        }
        .recipe-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .recipe-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        .navbar-brand {
            font-weight: bold;
            color: #dc3545 !important;
        }
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            color: white;
            padding: 80px 0;
            margin-bottom: 40px;
            border-radius: 10px;
        }
        .badge-cuisine {
            background-color: #6f42c1;
        }
        .badge-category {
            background-color: #20c997;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container">
        <div class="hero-section text-center">
            <h1 class="display-4">🍽️ Food Recipe Database</h1>
            <p class="lead">Discover delicious recipes from around the world</p>
            <a href="add_recipe.php" class="btn btn-danger btn-lg mt-3">
                <i class="fas fa-plus"></i> Add Your Recipe
            </a>
        </div>

        <?php if ($conn): ?>
        <?php
            $total_recipes = $conn->query("SELECT COUNT(*) as total FROM recipes")->fetch_assoc()['total'];
            $total_cuisines = $conn->query("SELECT COUNT(DISTINCT cuisine) as total FROM recipes")->fetch_assoc()['total'];
        ?>
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-center bg-light">
                    <div class="card-body">
                        <h3 class="text-danger"><?php echo $total_recipes; ?></h3>
                        <p class="text-muted">Recipes</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center bg-light">
                    <div class="card-body">
                        <h3 class="text-danger">8</h3>
                        <p class="text-muted">Categories</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center bg-light">
                    <div class="card-body">
                        <h3 class="text-danger"><?php echo $total_cuisines; ?></h3>
                        <p class="text-muted">Cuisines</p>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-search"></i> Find Recipes</h5>
                <form action="search.php" method="GET" class="row g-3">
                    <div class="col-md-8">
                        <input type="text" name="keyword" class="form-control" 
                               placeholder="Search by recipe name, ingredient, or cuisine...">
                    </div>
                    <div class="col-md-2">
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>
                            <option value="Appetizer">Appetizer</option>
                            <option value="Main Course">Main Course</option>
                            <option value="Snack">Snack</option>
                            <option value="Breakfast">Breakfast</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <h2 class="mb-4">Featured Recipes</h2>
        
        <?php if ($conn): ?>
            <?php
            $sql = "SELECT * FROM recipes ORDER BY created_at DESC LIMIT 8";
            $result = $conn->query($sql);
            
            if ($result && $result->num_rows > 0): ?>
                <div class="row">
                    <?php while($recipe = $result->fetch_assoc()): ?>
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                            <div class="card recipe-card">
                                <?php if (!empty($recipe['image_path'])): ?>
                                    <img src="<?php echo htmlspecialchars($recipe['image_path']); ?>" 
                                         class="card-img-top recipe-image" 
                                         alt="<?php echo htmlspecialchars($recipe['title']); ?>"
                                         onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/300x200?text=No+Image" 
                                         class="card-img-top recipe-image" 
                                         alt="No image available">
                                <?php endif; ?>
                                
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($recipe['title']); ?></h5>
                                    
                                    <div class="mb-2">
                                        <span class="badge badge-cuisine"><?php echo htmlspecialchars($recipe['cuisine']); ?></span>
                                        <span class="badge badge-category"><?php echo htmlspecialchars($recipe['category']); ?></span>
                                        <?php echo displayDifficulty($recipe['difficulty']); ?>
                                    </div>
                                    
                                    <p class="card-text text-muted small">
                                        <i class="fas fa-clock"></i> Prep: <?php echo $recipe['prep_time']; ?>min | 
                                        Cook: <?php echo $recipe['cook_time']; ?>min
                                    </p>
                                    
                                    <div class="d-grid gap-2">
                                        <a href="view_recipe.php?id=<?php echo $recipe['id']; ?>" 
                                           class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-eye"></i> View Recipe
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
                
                <div class="text-center mt-4">
                    <a href="search.php" class="btn btn-danger">
                        <i class="fas fa-list"></i> View All Recipes
                    </a>
                </div>
                
            <?php else: ?>
                <div class="alert alert-info">
                    <h5>No recipes found</h5>
                    <p>Get started by adding your first recipe!</p>
                    <a href="add_recipe.php" class="btn btn-danger">Add First Recipe</a>
                </div>
            <?php endif; ?>
            
            <?php $conn->close(); ?>
            
        <?php else: ?>
            <div class="alert alert-danger">
                <h4>⚠️ Database Connection Error</h4>
                <p>The database is not set up yet. Please run the setup first.</p>
                <a href="../setup.php" class="btn btn-warning">Run Database Setup</a>
            </div>
        <?php endif; ?>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>