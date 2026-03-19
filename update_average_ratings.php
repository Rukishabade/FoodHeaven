<?php
include 'components/connect.php';

// Update average ratings for all products
$update_query = $conn->prepare("
    UPDATE products 
    SET average_rating = COALESCE(
        (SELECT AVG(rating) 
         FROM reviews 
         WHERE product_id = products.id), 
        0
    )
");

$update_query->execute();

echo "Average ratings updated successfully!";

// Show current average ratings
$show_ratings = $conn->prepare("
    SELECT p.id, p.name, p.average_rating, COUNT(r.id) as review_count
    FROM products p
    LEFT JOIN reviews r ON p.id = r.product_id
    WHERE p.average_rating > 0
    GROUP BY p.id
    ORDER BY p.average_rating DESC
");

$show_ratings->execute();

echo "<h2>Current Average Ratings:</h2>";
echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>Product ID</th><th>Product Name</th><th>Average Rating</th><th>Review Count</th></tr>";

while($row = $show_ratings->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . number_format($row['average_rating'], 1) . "</td>";
    echo "<td>" . $row['review_count'] . "</td>";
    echo "</tr>";
}

echo "</table>";
?> 