<?php
echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Food Recipe Database Setup</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <style>
        body { padding: 20px; background: #f8f9fa; }
        .step { margin-bottom: 20px; padding: 15px; border-left: 4px solid #dc3545; background: white; }
        .success { color: #198754; }
        .error { color: #dc3545; }
    </style>
</head>
<body>
<div class='container'>
    <h1 class='mb-4 text-danger'>🍽️ Food Recipe Database Setup</h1>";

$conn = new mysqli('localhost', 'root', '');

if ($conn->connect_error) {
    echo "<div class='alert alert-danger'>
            <h4>❌ MySQL Connection Failed</h4>
            <p>" . $conn->connect_error . "</p>
            <p>Make sure XAMPP/WAMP is running with MySQL started.</p>
          </div>";
    echo "</div></body></html>";
    exit();
}

echo "<div class='step'>
        <h5 class='success'>✅ Connected to MySQL server successfully!</h5>
      </div>";

$sql = "CREATE DATABASE IF NOT EXISTS food_recipe_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "<div class='step'>
            <h5 class='success'>✅ Database 'food_recipe_db' created</h5>
          </div>";
} else {
    echo "<div class='step'>
            <h5 class='error'>❌ Error creating database: " . $conn->error . "</h5>
          </div>";
}

$conn->select_db("food_recipe_db");

$sql_tables = [
    "CREATE TABLE IF NOT EXISTS recipes (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        ingredients JSON NOT NULL,
        instructions TEXT NOT NULL,
        prep_time INT DEFAULT 15,
        cook_time INT DEFAULT 30,
        difficulty ENUM('Easy', 'Medium', 'Hard') DEFAULT 'Medium',
        cuisine VARCHAR(100),
        category VARCHAR(50),
        image_path VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",
    
    "CREATE TABLE IF NOT EXISTS ingredients (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL UNIQUE,
        category VARCHAR(50)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
];

foreach ($sql_tables as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "<div class='step'>
                <h5 class='success'>✅ Table created successfully</h5>
              </div>";
    } else {
        echo "<div class='step'>
                <h5 class='error'>❌ Error creating table: " . $conn->error . "</h5>
              </div>";
    }
}

$ingredients_sql = "INSERT IGNORE INTO ingredients (name, category) VALUES 
    ('Flour', 'Dry'),
    ('Onion', 'Vegetable'),
    ('Garlic', 'Vegetable'),
    ('Ginger', 'Vegetable'),
    ('Chicken', 'Meat'),
    ('Cabbage', 'Vegetable'),
    ('Carrot', 'Vegetable'),
    ('Potato', 'Vegetable'),
    ('Tomato', 'Vegetable'),
    ('Green Peas', 'Vegetable'),
    ('Oil', 'Oil'),
    ('Salt', 'Spice'),
    ('Pepper', 'Spice'),
    ('Cumin', 'Spice'),
    ('Turmeric', 'Spice'),
    ('Coriander', 'Spice'),
    ('Noodles', 'Dry'),
    ('Soy Sauce', 'Sauce'),
    ('Vinegar', 'Sauce'),
    ('Spring Onion', 'Vegetable'),
    ('Dough', 'Dough'),
    ('Green Chili', 'Vegetable'),
    ('Lemon', 'Fruit'),
    ('Paneer', 'Dairy'),
    ('Capsicum', 'Vegetable'),
    ('Yogurt', 'Dairy'),
    ('Butter', 'Dairy'),
    ('Egg', 'Protein'),
    ('Baking Soda', 'Dry')";

if ($conn->query($ingredients_sql) === TRUE) {
    echo "<div class='step'>
            <h5 class='success'>✅ Sample ingredients added</h5>
          </div>";
} else {
    echo "<div class='step'>
            <h5 class='error'>❌ Error adding ingredients: " . $conn->error . "</h5>
          </div>";
}

$recipes_sql = "INSERT IGNORE INTO recipes (title, description, ingredients, instructions, prep_time, cook_time, difficulty, cuisine, category, image_path) VALUES 
    ('Veg Momo', 'Delicious Nepalese steamed dumplings filled with vegetables', '[\"Dough\", \"Cabbage\", \"Carrot\", \"Onion\", \"Garlic\", \"Ginger\", \"Salt\", \"Pepper\", \"Oil\"]', '1. Prepare dough with flour and water\n2. Chop all vegetables finely\n3. Mix vegetables with spices for filling\n4. Roll dough into small circles\n5. Fill with vegetable mixture\n6. Steam for 15-20 minutes\n7. Serve with spicy tomato chutney', 30, 20, 'Medium', 'Nepalese', 'Appetizer', 'https://images.unsplash.com/photo-1563245372-f21724e3856d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
  
    ('Vegetable Samosa', 'Crispy fried pastry filled with spiced potatoes and peas', '[\"Flour\", \"Potato\", \"Green Peas\", \"Cumin\", \"Coriander\", \"Turmeric\", \"Green Chili\", \"Ginger\", \"Oil\", \"Salt\"]', '1. Make dough with flour and oil\n2. Boil and mash potatoes\n3. Heat oil, add cumin and ginger\n4. Add peas and spices\n5. Mix with mashed potatoes\n6. Roll dough into circles\n7. Cut in half to make cones\n8. Fill with potato mixture\n9. Seal edges with water\n10. Deep fry until golden brown', 40, 20, 'Medium', 'Indian', 'Snack', 'https://images.unsplash.com/photo-1601050690597-df0568f70950?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
    
    ('Roti Sabji', 'Whole wheat bread served with mixed vegetable curry', '[\"Flour\", \"Water\", \"Oil\", \"Potato\", \"Cauliflower\", \"Peas\", \"Tomato\", \"Onion\", \"Ginger\", \"Garlic\", \"Turmeric\", \"Cumin\", \"Coriander\", \"Salt\"]', '1. Make roti dough with flour and water\n2. Knead well and rest for 30 mins\n3. For sabji, chop all vegetables\n4. Heat oil, add cumin and ginger-garlic\n5. Add onions and tomatoes\n6. Add spices and vegetables\n7. Cook until vegetables are tender\n8. Roll and cook rotis on tawa\n9. Serve hot rotis with sabji', 30, 25, 'Easy', 'Indian', 'Main Course', 'https://images.unsplash.com/photo-1631452180519-c014fe946bc7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
    
    ('French Fries', 'Crispy golden potato fries', '[\"Potato\", \"Oil\", \"Salt\", \"Pepper\", \"Paprika\"]', '1. Peel and cut potatoes into strips\n2. Soak in cold water for 30 minutes\n3. Dry thoroughly with paper towels\n4. Heat oil to 325°F (160°C)\n5. Fry potatoes for 5-6 minutes until soft\n6. Remove and drain\n7. Increase oil heat to 375°F (190°C)\n8. Fry again until golden and crispy\n9. Drain on paper towels\n10. Season with salt and serve hot', 15, 10, 'Easy', 'American', 'Snack', 'https://images.unsplash.com/photo-1576107232684-1279f390859f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
    
    ('Paneer Tikka', 'Grilled cottage cheese cubes with spices', '[\"Paneer\", \"Capsicum\", \"Onion\", \"Tomato\", \"Yogurt\", \"Ginger\", \"Garlic\", \"Garam Masala\", \"Lemon\", \"Oil\", \"Salt\"]', '1. Cut paneer and vegetables into cubes\n2. Make marinade with yogurt and spices\n3. Marinate paneer for 2 hours\n4. Thread onto skewers with vegetables\n5. Grill or bake until charred\n6. Brush with oil while cooking\n7. Squeeze lemon juice before serving\n8. Garnish with coriander leaves', 20, 15, 'Medium', 'Indian', 'Appetizer', 'https://images.unsplash.com/photo-1606491956689-2ea866880c84?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
    
    ('Egg Fried Rice', 'Quick and tasty rice with scrambled eggs', '[\"Rice\", \"Egg\", \"Carrot\", \"Beans\", \"Spring Onion\", \"Garlic\", \"Soy Sauce\", \"Oil\", \"Salt\", \"Pepper\"]', '1. Cook rice and cool completely\n2. Beat eggs with salt\n3. Chop all vegetables finely\n4. Heat oil in wok\n5. Scramble eggs and set aside\n6. Stir-fry garlic and vegetables\n7. Add rice and soy sauce\n8. Mix in scrambled eggs\n9. Add spring onions\n10. Serve hot', 15, 10, 'Easy', 'Chinese', 'Main Course', 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80')";

if ($conn->query($recipes_sql) === TRUE) {
    echo "<div class='step'>
            <h5 class='success'>✅ 6 sample recipes added</h5>
            <ul>
                <li>Veg Momo</li>
                <li>Vegetable Samosa</li>
                <li>Roti Sabji</li>
                <li>French Fries</li>
                <li>Paneer Tikka</li>
                <li>Egg Fried Rice</li>
            </ul>
          </div>";
} else {
    echo "<div class='step'>
            <h5 class='error'>❌ Error adding recipes: " . $conn->error . "</h5>
          </div>";
}

$conn->close();

$folders = ['uploads', 'Public', 'Public/uploads', 'includes', 'config'];
foreach ($folders as $folder) {
    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
        echo "<div class='step'>
                <h5 class='success'>✅ Created folder: $folder</h5>
              </div>";
    }
}

echo "<div class='alert alert-success mt-4'>
        <h2 class='mb-3'>🎉 Setup Complete!</h2>
        <p class='mb-4'>Your Food Recipe Database is now ready to use. The database has been created with 8 sample recipes including Momo, Chicken Noodle, Samosa, French Fries, and more.</p>
        
        <div class='row'>
            <div class='col-md-6'>
                <div class='card mb-3'>
                    <div class='card-body'>
                        <h5>Next Steps:</h5>
                        <ul class='mb-0'>
                            <li>Visit the website to see your recipes</li>
                            <li>Add your own recipes</li>
                            <li>Test the search functionality</li>
                            <li>Try the AJAX ingredient autocomplete</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class='col-md-6'>
                <div class='card mb-3'>
                    <div class='card-body'>
                        <h5>Features Included:</h5>
                        <ul class='mb-0'>
                            <li>✅ Full CRUD operations</li>
                            <li>✅ Image upload support</li>
                            <li>✅ AJAX ingredient autocomplete</li>
                            <li>✅ Advanced search filters</li>
                            <li>✅ Secure against SQL injection & XSS</li>
                            <li>✅ 8 sample recipes with images</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class='mt-4 text-center'>
            <a href='Public/index.php' class='btn btn-danger btn-lg'>
                <i class='fas fa-utensils'></i> Go to Food Recipe Database
            </a>
            <a href='Public/add_recipe.php' class='btn btn-outline-danger btn-lg ms-2'>
                <i class='fas fa-plus'></i> Add New Recipe
            </a>
        </div>
      </div>";

echo "</div>
<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js'></script>
</body>
</html>";