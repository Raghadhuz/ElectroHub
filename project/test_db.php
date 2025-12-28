<?php
require_once "Database.php";
try {
    $db = Database::getInstance()->getConnection();
    echo "Database connection successful!<br>";
    
    // Test query
    $stmt = $db->query("SELECT COUNT(*) as count FROM products");
    $result = $stmt->fetch();
    echo "Products in database: " . $result['count'] . "<br>";
    
    // List categories
    $stmt = $db->query("SELECT * FROM categories");
    $categories = $stmt->fetchAll();
    echo "Categories: " . count($categories) . "<br>";
    foreach ($categories as $cat) {
        echo " - " . $cat['name'] . " (ID: " . $cat['id'] . ")<br>";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}