<?php
include 'components/connect.php';

try {
    // Check if column exists
    $check_column = $conn->prepare("
        SELECT COLUMN_NAME 
        FROM INFORMATION_SCHEMA.COLUMNS 
        WHERE TABLE_NAME = 'products' 
        AND COLUMN_NAME = 'average_rating'
        AND TABLE_SCHEMA = 'food_db'
    ");
    $check_column->execute();
    
    if($check_column->rowCount() == 0) {
        // Column doesn't exist, add it
        $add_column = $conn->prepare("
            ALTER TABLE products 
            ADD COLUMN average_rating DECIMAL(3,2) DEFAULT 0
        ");
        $add_column->execute();
        echo "<div style='background: #d4edda; color: #155724; padding: 1rem; border-radius: 0.5rem; margin: 1rem;'>
            ✅ <strong>Success!</strong> The 'average_rating' column has been added to the products table.
        </div>";
        
        // Now update all ratings
        $update_ratings = $conn->prepare("
            UPDATE products 
            SET average_rating = COALESCE(
                (SELECT AVG(rating) FROM reviews WHERE product_id = products.id), 
                0
            )
        ");
        $update_ratings->execute();
        echo "<div style='background: #cfe2ff; color: #084298; padding: 1rem; border-radius: 0.5rem; margin: 1rem;'>
            ℹ️ Average ratings have been populated from existing reviews.
        </div>";
    } else {
        echo "<div style='background: #e2e3e5; color: #383d41; padding: 1rem; border-radius: 0.5rem; margin: 1rem;'>
            ℹ️ The 'average_rating' column already exists in the products table.
        </div>";
    }
    
    echo "<div style='background: #d1ecf1; color: #0c5460; padding: 1rem; border-radius: 0.5rem; margin: 1rem;'>
        <strong>Database Migration Complete!</strong><br>
        You can now delete this file: migrate_add_average_rating.php
    </div>";
    
} catch(PDOException $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 0.5rem; margin: 1rem;'>
        <strong>❌ Error:</strong> " . $e->getMessage() . "
    </div>";
}
?>
