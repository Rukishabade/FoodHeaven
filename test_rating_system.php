<?php
include 'components/connect.php';

echo "<h2>Testing Rating System</h2>";

// First, let's run the update script to populate average ratings
echo "<h3>Step 1: Updating average ratings...</h3>";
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
echo "Average ratings updated!<br><br>";

// Check the results
echo "<h3>Step 2: Current state after update:</h3>";
$check_results = $conn->prepare("
    SELECT p.id, p.name, p.average_rating, COUNT(r.id) as review_count, AVG(r.rating) as calculated_avg
    FROM products p
    LEFT JOIN reviews r ON p.id = r.product_id
    GROUP BY p.id
    HAVING review_count > 0
    ORDER BY p.average_rating DESC
");
$check_results->execute();

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>Product ID</th><th>Product Name</th><th>Stored Avg Rating</th><th>Calculated Avg Rating</th><th>Review Count</th><th>Status</th></tr>";

while($row = $check_results->fetch(PDO::FETCH_ASSOC)) {
    $status = ($row['average_rating'] == $row['calculated_avg']) ? "✅ OK" : "❌ MISMATCH";
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . number_format($row['average_rating'], 1) . "</td>";
    echo "<td>" . number_format($row['calculated_avg'], 1) . "</td>";
    echo "<td>" . $row['review_count'] . "</td>";
    echo "<td>" . $status . "</td>";
    echo "</tr>";
}

echo "</table>";

// Test the home page query
echo "<h3>Step 3: Testing home page query:</h3>";
$test_query = $conn->prepare("SELECT products.*, (SELECT COUNT(*) FROM reviews WHERE product_id = products.id) as review_count FROM products WHERE average_rating > 0 AND (SELECT COUNT(*) FROM reviews WHERE product_id = products.id) > 0 ORDER BY average_rating DESC, review_count DESC LIMIT 5");
$test_query->execute();

echo "Products that would show on home page:<br>";
while($row = $test_query->fetch(PDO::FETCH_ASSOC)) {
    echo "- " . $row['name'] . " (Rating: " . number_format($row['average_rating'], 1) . ", Reviews: " . $row['review_count'] . ")<br>";
}

echo "<br><strong>If you see products listed above, the rating system is working correctly!</strong>";
?> 