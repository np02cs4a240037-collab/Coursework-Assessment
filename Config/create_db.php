<?php
echo "<h1>Setting up Food Recipe Database...</h1>";

$conn = new mysqli('localhost', 'root', '');

if ($conn->connect_error) {
    die("<div style='color:red;'>❌ MySQL Connection Failed: " . $conn->connect_error . "</div>");
}

echo "<div style='color:green;'>✅ Connected to MySQL server</div>";

$sql = "CREATE DATABASE IF NOT EXISTS food_recipe_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "<div style='color:green;'>✅ Database 'food_recipe_db' created</div>";
} else {
    echo "<div style='color:red;'>❌ Error: " . $conn->error . "</div>";
}

$conn->select_db("food_recipe_db");


$sql1 = "CREATE TABLE IF NOT EXISTS recipes (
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
)";

if ($conn->query($sql1) === TRUE) {
    echo "<div style='color:green;'>✅ 'recipes' table created</div>";
} else {
    echo "<div style='color:red;'>❌ Error: " . $conn->error . "</div>";
}

$sql2 = "CREATE TABLE IF NOT EXISTS ingredients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    category VARCHAR(50)
)";

if ($conn->query($sql2) === TRUE) {
    echo "<div style='color:green;'>✅ 'ingredients' table created</div>";
} else {
    echo "<div style='color:red;'>❌ Error: " . $conn->error . "</div>";
}


$ingredients = "INSERT IGNORE INTO ingredients (name, category) VALUES 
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

if ($conn->query($ingredients) === TRUE) {
    echo "<div style='color:green;'>✅ Sample ingredients added</div>";
}

$recipes = "INSERT IGNORE INTO recipes (title, description, ingredients, instructions, prep_time, cook_time, difficulty, cuisine, category, image_path) VALUES 
    ('Veg Momo', 'Delicious Nepalese steamed dumplings filled with vegetables', '[\"Dough\", \"Cabbage\", \"Carrot\", \"Onion\", \"Garlic\", \"Ginger\", \"Salt\", \"Pepper\", \"Oil\"]', '1. Prepare dough with flour and water\n2. Chop all vegetables finely\n3. Mix vegetables with spices for filling\n4. Roll dough into small circles\n5. Fill with vegetable mixture\n6. Steam for 15-20 minutes\n7. Serve with spicy tomato chutney', 30, 20, 'Medium', 'Nepalese', 'Appetizer', 'uploads/momo.jpg'),
    
    ('Vegetable Samosa', 'Crispy fried pastry filled with spiced potatoes and peas', '[\"Flour\", \"Potato\", \"Green Peas\", \"Cumin\", \"Coriander\", \"Turmeric\", \"Green Chili\", \"Ginger\", \"Oil\", \"Salt\"]', '1. Make dough with flour and oil\n2. Boil and mash potatoes\n3. Heat oil, add cumin and ginger\n4. Add peas and spices\n5. Mix with mashed potatoes\n6. Roll dough into circles\n7. Cut in half to make cones\n8. Fill with potato mixture\n9. Seal edges with water\n10. Deep fry until golden brown', 40, 20, 'Medium', 'Indian', 'Snack', 'uploads/samosa.jpg'),
    
    ('Roti Sabji', 'Whole wheat bread served with mixed vegetable curry', '[\"Flour\", \"Water\", \"Oil\", \"Potato\", \"Cauliflower\", \"Peas\", \"Tomato\", \"Onion\", \"Ginger\", \"Garlic\", \"Turmeric\", \"Cumin\", \"Coriander\", \"Salt\"]', '1. Make roti dough with flour and water\n2. Knead well and rest for 30 mins\n3. For sabji, chop all vegetables\n4. Heat oil, add cumin and ginger-garlic\n5. Add onions and tomatoes\n6. Add spices and vegetables\n7. Cook until vegetables are tender\n8. Roll and cook rotis on tawa\n9. Serve hot rotis with sabji', 30, 25, 'Easy', 'Indian', 'Main Course', 'uploads/roti_sabji.jpg'),
    
    ('French Fries', 'Crispy golden potato fries', '[\"Potato\", \"Oil\", \"Salt\", \"Pepper\", \"Paprika\"]', '1. Peel and cut potatoes into strips\n2. Soak in cold water for 30 minutes\n3. Dry thoroughly with paper towels\n4. Heat oil to 325°F (160°C)\n5. Fry potatoes for 5-6 minutes until soft\n6. Remove and drain\n7. Increase oil heat to 375°F (190°C)\n8. Fry again until golden and crispy\n9. Drain on paper towels\n10. Season with salt and serve hot', 15, 10, 'Easy', 'American', 'Snack', 'uploads/french_fries.jpg'),
    
   
    ('Paneer Tikka', 'Grilled cottage cheese cubes with spices', '[\"Paneer\", \"Capsicum\", \"Onion\", \"Tomato\", \"Yogurt\", \"Ginger\", \"Garlic\", \"Garam Masala\", \"Lemon\", \"Oil\", \"Salt\"]', '1. Cut paneer and vegetables into cubes\n2. Make marinade with yogurt and spices\n3. Marinate paneer for 2 hours\n4. Thread onto skewers with vegetables\n5. Grill or bake until charred\n6. Brush with oil while cooking\n7. Squeeze lemon juice before serving\n8. Garnish with coriander leaves', 20, 15, 'Medium', 'Indian', 'Appetizer', 'uploads/paneer_tikka.jpg'),
    
    ('Egg Fried Rice', 'Quick and tasty rice with scrambled eggs', '[\"Rice\", \"Egg\", \"Carrot\", \"Beans\", \"Spring Onion\", \"Garlic\", \"Soy Sauce\", \"Oil\", \"Salt\", \"Pepper\"]', '1. Cook rice and cool completely\n2. Beat eggs with salt\n3. Chop all vegetables finely\n4. Heat oil in wok\n5. Scramble eggs and set aside\n6. Stir-fry garlic and vegetables\n7. Add rice and soy sauce\n8. Mix in scrambled eggs\n9. Add spring onions\n10. Serve hot', 15, 10, 'Easy', 'Chinese', 'Main Course', 'uploads/egg_fried_rice.jpg')";
if ($conn->query($recipes) === TRUE) {
    echo "<div style='color:green;'>✅ 8 sample recipes added</div>";
}

$conn->close();

echo "<h2 style='color:green;'>🎉 Food Recipe Database setup complete!</h2>";
echo "<p><a href='../Public/index.php' style='padding:10px 20px; background:#28a745; color:white; text-decoration:none; border-radius:5px;'>Go to Food Recipe Database</a></p>";

if (!is_dir('../Public/uploads')) {
    mkdir('../Public/uploads', 0777, true);
    echo "<div style='color:green;'>✅ Uploads folder created</div>";
}
?>