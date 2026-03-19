<?php
include 'components/connect.php';

echo "<h2>Current Database State:</h2>";

// Check products table structure
echo "<h3>Products Table Structure:</h3>";
$check_structure = $conn->prepare("DESCRIBE products");
$check_structure->execute();
while($row = $check_structure->fetch(PDO::FETCH_ASSOC)) {
    echo $row['Field'] . " - " . $row['Type'] . "<br>";
}

// Check if there are any reviews
echo "<h3>Reviews Count:</h3>";
$review_count = $conn->prepare("SELECT COUNT(*) as count FROM reviews");
$review_count->execute();
$count = $review_count->fetch(PDO::FETCH_ASSOC);
echo "Total reviews: " . $count['count'] . "<br>";

// Check products with reviews
echo "<h3>Products with Reviews:</h3>";
$products_with_reviews = $conn->prepare("
    SELECT p.id, p.name, p.average_rating, COUNT(r.id) as review_count, AVG(r.rating) as calculated_avg
    FROM products p
    LEFT JOIN reviews r ON p.id = r.product_id
    WHERE r.id IS NOT NULL
    GROUP BY p.id
");
$products_with_reviews->execute();

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>Product ID</th><th>Product Name</th><th>Stored Avg Rating</th><th>Calculated Avg Rating</th><th>Review Count</th></tr>";

while($row = $products_with_reviews->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . ($row['average_rating'] ? number_format($row['average_rating'], 1) : 'NULL') . "</td>";
    echo "<td>" . number_format($row['calculated_avg'], 1) . "</td>";
    echo "<td>" . $row['review_count'] . "</td>";
    echo "</tr>";
}

echo "</table>";

// Check all products
echo "<h3>All Products:</h3>";
$all_products = $conn->prepare("SELECT id, name, average_rating FROM products");
$all_products->execute();

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>Product ID</th><th>Product Name</th><th>Average Rating</th></tr>";

while($row = $all_products->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . ($row['average_rating'] ? number_format($row['average_rating'], 1) : 'NULL') . "</td>";
    echo "</tr>";
}

echo "</table>";
?> 