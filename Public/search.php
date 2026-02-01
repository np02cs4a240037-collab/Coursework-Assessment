<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$conn = getDBConnection();

$keyword = filterInput($_GET['keyword'] ?? '');
$category = filterInput($_GET['category'] ?? '');
$cuisine = filterInput($_GET['cuisine'] ?? '');
$difficulty = filterInput($_GET['difficulty'] ?? '');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Recipes - Food Recipe Database</title>
    <?php include '../includes/header.php'; ?>
    <style>
        .filter-card {
            position: sticky;
            top: 20px;
        }
        .search-highlight {
            background-color: #fff3cd;
            padding: 2px 4px;
            border-radius: 3px;
        }
        .no-results {
            padding: 60px 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container">
        <nav class="mb-4">
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </nav>
        
        <h1 class="mb-4">🔍 Search Recipes</h1>
        
        <div class="row">
            <div class="col-lg-3">
                <div class="card filter-card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-filter"></i> Filters</h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" id="searchForm">
                            <div class="mb-3">
                                <label class="form-label">Keyword</label>
                                <input type="text" name="keyword" class="form-control" 
                                       value="<?php echo htmlspecialchars($keyword); ?>"
                                       placeholder="Search recipes...">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-select">
                                    <option value="">All Categories</option>
                                    <?php if ($conn): ?>
                                        <?php $categories = getAllCategories($conn); ?>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo htmlspecialchars($cat); ?>" 
                                                <?php echo ($category == $cat) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($cat); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Cuisine</label>
                                <select name="cuisine" class="form-select">
                                    <option value="">All Cuisines</option>
                                    <?php if ($conn): ?>
                                        <?php $cuisines = getAllCuisines($conn); ?>
                                        <?php foreach ($cuisines as $cus): ?>
                                            <option value="<?php echo htmlspecialchars($cus); ?>" 
                                                <?php echo ($cuisine == $cus) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($cus); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Difficulty</label>
                                <select name="difficulty" class="form-select">
                                    <option value="">All Levels</option>
                                    <option value="Easy" <?php echo ($difficulty == 'Easy') ? 'selected' : ''; ?>>Easy</option>
                                    <option value="Medium" <?php echo ($difficulty == 'Medium') ? 'selected' : ''; ?>>Medium</option>
                                    <option value="Hard" <?php echo ($difficulty == 'Hard') ? 'selected' : ''; ?>>Hard</option>
                                </select>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-search"></i> Apply Filters
                                </button>
                                <a href="search.php" class="btn btn-outline-secondary">Clear All</a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <?php if ($conn && ($keyword || $category || $cuisine || $difficulty)): ?>
                <div class="card">
                    <div class="card-body">
                        <h6>Active Filters:</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <?php if ($keyword): ?>
                                <span class="badge bg-primary">Keyword: <?php echo htmlspecialchars($keyword); ?></span>
                            <?php endif; ?>
                            <?php if ($category): ?>
                                <span class="badge bg-success">Category: <?php echo htmlspecialchars($category); ?></span>
                            <?php endif; ?>
                            <?php if ($cuisine): ?>
                                <span class="badge bg-info">Cuisine: <?php echo htmlspecialchars($cuisine); ?></span>
                            <?php endif; ?>
                            <?php if ($difficulty): ?>
                                <span class="badge bg-warning">Difficulty: <?php echo htmlspecialchars($difficulty); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="col-lg-9">
                <?php if ($conn): ?>
                    <?php
                    $where_clauses = [];
                    $params = [];
                    $types = '';
                    
                    if ($keyword) {
                        $where_clauses[] = "(title LIKE ? OR description LIKE ? OR cuisine LIKE ? OR category LIKE ?)";
                        $search_term = "%$keyword%";
                        $params = array_merge($params, [$search_term, $search_term, $search_term, $search_term]);
                        $types .= 'ssss';
                    }
                    
                    if ($category) {
                        $where_clauses[] = "category = ?";
                        $params[] = $category;
                        $types .= 's';
                    }
                    
                    if ($cuisine) {
                        $where_clauses[] = "cuisine = ?";
                        $params[] = $cuisine;
                        $types .= 's';
                    }
                    
                    if ($difficulty) {
                        $where_clauses[] = "difficulty = ?";
                        $params[] = $difficulty;
                        $types .= 's';
                    }
                    
                    $where_sql = $where_clauses ? 'WHERE ' . implode(' AND ', $where_clauses) : '';
                    $sql = "SELECT * FROM recipes $where_sql ORDER BY title";
                    
                    $stmt = $conn->prepare($sql);
                    if ($params) {
                        $stmt->bind_param($types, ...$params);
                    }
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows > 0): 
                        $total_results = $result->num_rows;
                    ?>
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="mb-0">
                                    <i class="fas fa-list"></i> Found <?php echo $total_results; ?> recipe<?php echo $total_results > 1 ? 's' : ''; ?>
                                </h5>
                            </div>
                        </div>
                        
                        <div class="row">
                            <?php while($recipe = $result->fetch_assoc()): ?>
                                <div class="col-md-6 col-lg-4 mb-4">
                                    <?php echo displayRecipeCard($recipe); ?>
                                </div>
                            <?php endwhile; ?>
                        </div>
                        
                        <div class="mt-4 text-center">
                            <p class="text-muted">End of results</p>
                            <a href="add_recipe.php" class="btn btn-danger">
                                <i class="fas fa-plus"></i> Add New Recipe
                            </a>
                        </div>
                        
                    <?php else: ?>
                        <div class="no-results">
                            <i class="fas fa-search fa-4x text-muted mb-3"></i>
                            <h3>No recipes found</h3>
                            <p class="text-muted mb-4">
                                <?php if ($keyword || $category || $cuisine || $difficulty): ?>
                                    Try adjusting your search filters
                                <?php else: ?>
                                    No recipes in the database yet
                                <?php endif; ?>
                            </p>
                            <a href="add_recipe.php" class="btn btn-danger">
                                <i class="fas fa-plus"></i> Add First Recipe
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <?php $stmt->close(); ?>
                    
                <?php else: ?>
                    <div class="alert alert-danger">
                        <h5>Database Connection Error</h5>
                        <p>Unable to connect to the database.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('searchForm');
        const selects = form.querySelectorAll('select');
        
        selects.forEach(select => {
            select.addEventListener('change', function() {
                form.submit();
            });
        });
        
        const keywordInput = form.querySelector('input[name="keyword"]');
        let timeout;
        keywordInput.addEventListener('input', function() {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                if (this.value.length >= 2 || this.value.length === 0) {
                    form.submit();
                }
            }, 500);
        });
    });
    </script>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
<?php
if ($conn) $conn->close();
?>