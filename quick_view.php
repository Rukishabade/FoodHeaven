<?php
include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

include 'components/add_cart.php';

// Get product ID
$pid = isset($_GET['pid']) ? $_GET['pid'] : 0;

// Handle review submission
if(isset($_POST['submit_review']) && $user_id != ''){
   $review = $_POST['review'];
   $review = filter_var($review, FILTER_SANITIZE_STRING);
   $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 5;
   $rating = max(1, min(5, $rating));
   
   // Check if user already reviewed
   $check_review = $conn->prepare("SELECT * FROM reviews WHERE user_id = ? AND product_id = ?");
   $check_review->execute([$user_id, $pid]);
   
   if($check_review->rowCount() > 0){
      // Update review
      $update_review = $conn->prepare("UPDATE reviews SET review = ?, rating = ? WHERE user_id = ? AND product_id = ?");
      $update_review->execute([$review, $rating, $user_id, $pid]);
      $message[] = 'Review updated successfully!';
   }else{
      // Insert new review
      $insert_review = $conn->prepare("INSERT INTO reviews (user_id, product_id, review, rating) VALUES (?, ?, ?, ?)");
      $insert_review->execute([$user_id, $pid, $review, $rating]);
      $message[] = 'Review added successfully!';
   }
   
   // Update average rating in products table
   $update_avg_rating = $conn->prepare("UPDATE products SET average_rating = COALESCE((SELECT AVG(rating) FROM reviews WHERE product_id = ?), 0) WHERE id = ?");
   $update_avg_rating->execute([$pid, $pid]);
}

// Handle review deletion
if(isset($_POST['delete_review']) && $user_id != ''){
   $delete_review = $conn->prepare("DELETE FROM reviews WHERE user_id = ? AND product_id = ?");
   $delete_review->execute([$user_id, $pid]);
   $message[] = 'Review deleted successfully!';
   
   // Update average rating in products table
   $update_avg_rating = $conn->prepare("UPDATE products SET average_rating = COALESCE((SELECT AVG(rating) FROM reviews WHERE product_id = ?), 0) WHERE id = ?");
   $update_avg_rating->execute([$pid, $pid]);
}

// Get product details
$select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
$select_products->execute([$pid]);
$fetch_products = $select_products->fetch(PDO::FETCH_ASSOC);

// Get average rating
$avg_rating = $conn->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM `reviews` WHERE product_id = ?");
$avg_rating->execute([$pid]);
$rating_data = $avg_rating->fetch(PDO::FETCH_ASSOC);
$average_rating = round($rating_data['avg_rating'] ?? 0, 1);
$total_reviews = $rating_data['total_reviews'] ?? 0;

// Check if user has reviewed
$user_review = null;
if($user_id != ''){
   $check_user_review = $conn->prepare("SELECT * FROM reviews WHERE user_id = ? AND product_id = ?");
   $check_user_review->execute([$user_id, $pid]);
   $user_review = $check_user_review->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Quick View | Home Plate</title>

   <!-- Tailwind CSS -->
   <script src="https://cdn.tailwindcss.com"></script>
   
   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   
   <!-- Google Fonts -->
   <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
   
   <!-- Animate.css -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
   
   <style>
      * {
         font-family: 'Poppins', sans-serif;
      }
      h1, h2, h3, h4 {
         font-family: 'Montserrat', sans-serif;
      }
      
      /* Custom animations */
      @keyframes slideIn {
         from {
            transform: translateY(20px);
            opacity: 0;
         }
         to {
            transform: translateY(0);
            opacity: 1;
         }
      }
      
      .quick-view-card {
         animation: slideIn 0.5s ease forwards;
      }
      
      /* Star rating styles */
      .star-rating {
         display: flex;
         flex-direction: row-reverse;
         justify-content: flex-end;
      }
      
      .star-rating input {
         display: none;
      }
      
      .star-rating label {
         cursor: pointer;
         font-size: 2rem;
         color: #ddd;
         transition: all 0.2s ease;
      }
      
      .star-rating label:hover,
      .star-rating label:hover ~ label,
      .star-rating input:checked ~ label {
         color: #fbbf24;
      }
      
      .star-rating label:hover i,
      .star-rating label:hover ~ label i,
      .star-rating input:checked ~ label i {
         font-weight: 900;
      }
      
      /* Review dropdown */
      .review-dropdown {
         animation: fadeIn 0.2s ease;
      }
      
      @keyframes fadeIn {
         from { opacity: 0; transform: translateY(-10px); }
         to { opacity: 1; transform: translateY(0); }
      }
      
      /* Image zoom */
      .product-image {
         transition: transform 0.3s ease;
      }
      
      .product-image:hover {
         transform: scale(1.05);
      }
   </style>
</head>
<body class="bg-gray-50">
   
<?php include 'components/user_header.php'; ?>

<!-- Page Header -->
<section class="relative bg-gradient-to-r from-orange-500 to-red-600 py-12 overflow-hidden">
   <div class="absolute inset-0 opacity-10">
      <div class="absolute top-0 left-0 w-64 h-64 bg-white rounded-full -translate-x-1/2 -translate-y-1/2 animate-pulse"></div>
      <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full translate-x-1/3 translate-y-1/3 animate-pulse delay-1000"></div>
   </div>
   
   <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <!-- Breadcrumb -->
      <div class="flex items-center justify-center space-x-2 text-sm mb-4 text-white/90">
         <a href="home.php" class="hover:text-white transition-colors">
            <i class="fas fa-home mr-1"></i>Home
         </a>
         <i class="fas fa-chevron-right text-xs"></i>
         <a href="menu.php" class="hover:text-white transition-colors">Menu</a>
         <i class="fas fa-chevron-right text-xs"></i>
         <span class="text-white font-semibold">Quick View</span>
      </div>
      
      <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-2 animate__animated animate__fadeInDown">
         Product <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-white">Details</span>
      </h1>
   </div>
</section>

<!-- Quick View Section -->
<section class="py-12 px-4">
   <div class="max-w-7xl mx-auto">
      
      <?php if($select_products->rowCount() > 0 && $fetch_products): ?>
      
      <!-- Main Product Card -->
      <div class="quick-view-card bg-white rounded-3xl shadow-2xl overflow-hidden mb-12">
         <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 p-8">
            
            <!-- Product Image -->
            <div class="relative group">
               <div class="aspect-w-1 aspect-h-1 rounded-2xl overflow-hidden bg-gray-100">
                  <img src="uploaded_img/<?= $fetch_products['image']; ?>" 
                       alt="<?= $fetch_products['name']; ?>" 
                       class="product-image w-full h-full object-cover">
               </div>
               
               <!-- Category Badge -->
               <a href="category.php?category=<?= $fetch_products['category']; ?>" 
                  class="absolute top-4 left-4 px-4 py-2 bg-white/90 backdrop-blur-sm text-orange-600 font-semibold rounded-full hover:bg-orange-500 hover:text-white transition-all">
                  <i class="fas fa-tag mr-2"></i><?= $fetch_products['category']; ?>
               </a>
               
               <!-- Rating Badge -->
               <div class="absolute top-4 right-4 px-4 py-2 bg-gradient-to-r from-orange-500 to-red-600 text-white font-semibold rounded-full">
                  <i class="fas fa-star mr-1"></i><?= $average_rating; ?> (<?= $total_reviews; ?>)
               </div>
            </div>
            
            <!-- Product Details -->
            <div class="space-y-6">
               <div>
                  <h2 class="text-3xl font-bold text-gray-900 mb-2"><?= $fetch_products['name']; ?></h2>
                  
                  <!-- Rating Display -->
                  <div class="flex items-center space-x-2">
                     <div class="flex text-yellow-400">
                        <?php for($i=1; $i<=5; $i++): ?>
                           <i class="fa<?= ($i <= $average_rating) ? 's' : 'r' ?> fa-star"></i>
                        <?php endfor; ?>
                     </div>
                     <span class="text-gray-600">(<?= $total_reviews; ?> reviews)</span>
                  </div>
               </div>
               
               <!-- Price -->
               <div class="flex items-baseline space-x-3">
                  <span class="text-4xl font-bold text-gray-900">Rs. <?= $fetch_products['price']; ?></span>
                  <span class="text-gray-500 line-through">Rs. <?= $fetch_products['price'] + 200; ?></span>
                  <span class="px-3 py-1 bg-green-100 text-green-600 text-sm font-semibold rounded-full">
                     Save 20%
                  </span>
               </div>
               
               <!-- Description Placeholder -->
               <p class="text-gray-600 leading-relaxed">
                  Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.
               </p>
               
               <!-- Add to Cart Form -->
               <form action="" method="post" class="space-y-4">
                  <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
                  <input type="hidden" name="name" value="<?= $fetch_products['name']; ?>">
                  <input type="hidden" name="price" value="<?= $fetch_products['price']; ?>">
                  <input type="hidden" name="image" value="<?= $fetch_products['image']; ?>">
                  
                  <!-- Quantity Selector -->
                  <div class="flex items-center space-x-4">
                     <label class="text-gray-700 font-semibold">Quantity:</label>
                     <div class="flex items-center border-2 border-gray-200 rounded-xl overflow-hidden">
                        <button type="button" class="qty-decrease px-4 py-2 bg-gray-100 hover:bg-gray-200 transition-colors">
                           <i class="fas fa-minus text-sm"></i>
                        </button>
                        <input type="number" name="qty" class="qty w-16 px-2 py-2 text-center border-x-2 border-gray-200 focus:outline-none" min="1" max="99" value="1">
                        <button type="button" class="qty-increase px-4 py-2 bg-gray-100 hover:bg-gray-200 transition-colors">
                           <i class="fas fa-plus text-sm"></i>
                        </button>
                     </div>
                  </div>
                  
                  <!-- Action Buttons -->
                  <div class="flex gap-4">
                     <button type="submit" name="add_to_cart" 
                             class="flex-1 px-6 py-4 bg-gradient-to-r from-orange-500 to-red-600 text-white font-bold text-lg rounded-xl hover:from-orange-600 hover:to-red-700 transition-all transform hover:scale-105 shadow-lg flex items-center justify-center group">
                        <i class="fas fa-shopping-cart mr-2 group-hover:scale-110 transition-transform"></i>
                        Add to Cart
                     </button>
                     
                     <a href="menu.php" 
                        class="px-6 py-4 bg-gray-200 text-gray-700 font-bold text-lg rounded-xl hover:bg-gray-300 transition-all flex items-center justify-center">
                        <i class="fas fa-arrow-left"></i>
                     </a>
                  </div>
               </form>
               
               <!-- Delivery Info -->
               <div class="grid grid-cols-3 gap-4 pt-4 border-t border-gray-200">
                  <div class="text-center">
                     <i class="fas fa-truck text-orange-500 text-xl mb-2"></i>
                     <p class="text-xs text-gray-600">Free Delivery</p>
                  </div>
                  <div class="text-center">
                     <i class="fas fa-undo-alt text-orange-500 text-xl mb-2"></i>
                     <p class="text-xs text-gray-600">Easy Returns</p>
                  </div>
                  <div class="text-center">
                     <i class="fas fa-shield-alt text-orange-500 text-xl mb-2"></i>
                     <p class="text-xs text-gray-600">Secure Payment</p>
                  </div>
               </div>
            </div>
         </div>
      </div>
      
      <!-- Reviews Section -->
      <div class="bg-white rounded-3xl shadow-xl overflow-hidden mb-12">
         <div class="bg-gradient-to-r from-orange-500 to-red-600 px-8 py-4">
            <h2 class="text-2xl font-bold text-white flex items-center">
               <i class="fas fa-star mr-3"></i>
               Customer Reviews (<?= $total_reviews; ?>)
            </h2>
         </div>
         
         <div class="p-8">
            <!-- Review Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
               <div class="text-center">
                  <div class="text-5xl font-bold text-gray-900 mb-2"><?= $average_rating; ?></div>
                  <div class="flex justify-center text-yellow-400 mb-2">
                     <?php for($i=1; $i<=5; $i++): ?>
                        <i class="fa<?= ($i <= round($average_rating)) ? 's' : 'r' ?> fa-star"></i>
                     <?php endfor; ?>
                  </div>
                  <p class="text-gray-600">Overall Rating</p>
               </div>
               
               <div class="md:col-span-2">
                  <?php
                  $rating_distribution = $conn->prepare("
                     SELECT rating, COUNT(*) as count 
                     FROM reviews 
                     WHERE product_id = ? 
                     GROUP BY rating 
                     ORDER BY rating DESC
                  ");
                  $rating_distribution->execute([$pid]);
                  $ratings = $rating_distribution->fetchAll(PDO::FETCH_ASSOC);
                  $rating_map = [];
                  foreach($ratings as $r) {
                     $rating_map[$r['rating']] = $r['count'];
                  }
                  
                  for($i=5; $i>=1; $i--):
                     $count = $rating_map[$i] ?? 0;
                     $percentage = $total_reviews > 0 ? ($count / $total_reviews) * 100 : 0;
                  ?>
                  <div class="flex items-center gap-3 mb-2">
                     <span class="text-sm font-semibold text-gray-600 w-8"><?= $i; ?> ★</span>
                     <div class="flex-1 h-3 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-yellow-400 rounded-full" style="width: <?= $percentage; ?>%"></div>
                     </div>
                     <span class="text-sm text-gray-600 w-12"><?= $count; ?></span>
                  </div>
                  <?php endfor; ?>
               </div>
            </div>
            
            <!-- Add Review Form (for logged in users) -->
            <?php if($user_id != ''): ?>
            <div class="mb-8 p-6 bg-orange-50 rounded-xl border border-orange-200">
               <h3 class="text-lg font-bold text-gray-900 mb-4">
                  <?= $user_review ? 'Edit Your Review' : 'Write a Review'; ?>
               </h3>
               
               <form method="post" class="space-y-4">
                  <div>
                     <label class="block text-sm font-semibold text-gray-700 mb-2">Your Rating</label>
                     <div class="star-rating">
                        <?php for($i=5; $i>=1; $i--): ?>
                           <input type="radio" id="star<?= $i; ?>" name="rating" value="<?= $i; ?>" 
                                  <?= ($user_review && $user_review['rating'] == $i) ? 'checked' : '' ?>>
                           <label for="star<?= $i; ?>">
                              <i class="fa<?= ($user_review && $user_review['rating'] >= $i) ? 's' : 'r' ?> fa-star"></i>
                           </label>
                        <?php endfor; ?>
                     </div>
                  </div>
                  
                  <div>
                     <label class="block text-sm font-semibold text-gray-700 mb-2">Your Review</label>
                     <textarea name="review" 
                               required 
                               rows="4"
                               placeholder="Share your thoughts about this product..."
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all outline-none"><?= $user_review ? htmlspecialchars($user_review['review']) : ''; ?></textarea>
                  </div>
                  
                  <div class="flex gap-3">
                     <button type="submit" name="submit_review" 
                             class="px-6 py-3 bg-gradient-to-r from-orange-500 to-red-600 text-white font-semibold rounded-xl hover:from-orange-600 hover:to-red-700 transition-all">
                        <i class="fas fa-paper-plane mr-2"></i>
                        <?= $user_review ? 'Update Review' : 'Submit Review'; ?>
                     </button>
                     
                     <?php if($user_review): ?>
                     <button type="submit" name="delete_review" 
                             onclick="return confirm('Delete your review?')"
                             class="px-6 py-3 bg-red-500 text-white font-semibold rounded-xl hover:bg-red-600 transition-all">
                        <i class="fas fa-trash-alt mr-2"></i>
                        Delete
                     </button>
                     <?php endif; ?>
                  </div>
               </form>
            </div>
            <?php else: ?>
            <div class="mb-8 p-6 bg-gray-50 rounded-xl text-center">
               <p class="text-gray-600">
                  <a href="login.php" class="text-orange-500 font-semibold hover:underline">Login</a> 
                  to write a review and share your experience.
               </p>
            </div>
            <?php endif; ?>
            
            <!-- Reviews List -->
            <div class="space-y-6">
               <?php
               $get_reviews = $conn->prepare("
                  SELECT reviews.*, users.name 
                  FROM reviews 
                  JOIN users ON reviews.user_id = users.id 
                  WHERE product_id = ? 
                  ORDER BY created_at DESC
               ");
               $get_reviews->execute([$pid]);
               
               if($get_reviews->rowCount() > 0):
                  while($review = $get_reviews->fetch(PDO::FETCH_ASSOC)):
               ?>
               <div class="review-box p-6 bg-gray-50 rounded-xl border border-gray-200">
                  <div class="flex items-start justify-between mb-3">
                     <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-gradient-to-r from-orange-400 to-red-500 rounded-full flex items-center justify-center">
                           <span class="text-white font-bold text-lg">
                              <?= strtoupper(substr($review['name'], 0, 1)); ?>
                           </span>
                        </div>
                        <div>
                           <h4 class="font-bold text-gray-900"><?= htmlspecialchars($review['name']); ?></h4>
                           <p class="text-xs text-gray-500"><?= date('M d, Y', strtotime($review['created_at'])); ?></p>
                        </div>
                     </div>
                     
                     <div class="flex items-center">
                        <div class="flex text-yellow-400 mr-3">
                           <?php for($i=1; $i<=5; $i++): ?>
                              <i class="fa<?= ($i <= $review['rating']) ? 's' : 'r' ?> fa-star"></i>
                           <?php endfor; ?>
                        </div>
                        
                        <?php if($user_id == $review['user_id']): ?>
                        <div class="relative">
                           <button type="button" onclick="toggleDropdown('dropdown_<?= $review['id']; ?>')" 
                                   class="w-8 h-8 flex items-center justify-center hover:bg-gray-200 rounded-full transition-colors">
                              <i class="fas fa-ellipsis-v text-gray-500"></i>
                           </button>
                           
                           <div id="dropdown_<?= $review['id']; ?>" 
                                class="review-dropdown hidden absolute right-0 mt-2 w-40 bg-white rounded-xl shadow-lg border border-gray-200 z-10">
                              <form method="post" class="p-2">
                                 <input type="hidden" name="edit_review" value="1">
                                 <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-orange-50 hover:text-orange-600 rounded-lg transition-colors">
                                    <i class="fas fa-edit mr-2"></i>Edit
                                 </button>
                              </form>
                              <form method="post" class="p-2">
                                 <button type="submit" name="delete_review" 
                                         onclick="return confirm('Delete this review?')"
                                         class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                    <i class="fas fa-trash-alt mr-2"></i>Delete
                                 </button>
                              </form>
                           </div>
                        </div>
                        <?php endif; ?>
                     </div>
                  </div>
                  
                  <p class="text-gray-700 leading-relaxed"><?= nl2br(htmlspecialchars($review['review'])); ?></p>
               </div>
               <?php 
                  endwhile;
               else:
               ?>
               <div class="text-center py-12">
                  <i class="fas fa-star text-6xl text-gray-300 mb-4"></i>
                  <p class="text-gray-500 text-lg">No reviews yet. Be the first to review!</p>
               </div>
               <?php endif; ?>
            </div>
         </div>
      </div>
      
      <!-- Related Products Section -->
      <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
         <div class="bg-gradient-to-r from-orange-500 to-red-600 px-8 py-4">
            <h2 class="text-2xl font-bold text-white flex items-center">
               <i class="fas fa-tags mr-3"></i>
               Related Products
            </h2>
         </div>
         
         <div class="p-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
               <?php
               $category = $fetch_products['category'];
               $related_stmt = $conn->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 4");
               $related_stmt->execute([$category, $pid]);
               
               if($related_stmt->rowCount() > 0):
                  foreach($related_stmt as $related):
               ?>
               <div class="bg-gray-50 rounded-xl overflow-hidden hover:shadow-lg transition-all group">
                  <div class="relative h-40 overflow-hidden">
                     <img src="uploaded_img/<?= $related['image']; ?>" 
                          alt="<?= $related['name']; ?>" 
                          class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                     <div class="absolute top-2 right-2">
                        <a href="quick_view.php?pid=<?= $related['id']; ?>" 
                           class="w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-gray-700 hover:bg-orange-500 hover:text-white transition-colors">
                           <i class="fas fa-eye text-sm"></i>
                        </a>
                     </div>
                  </div>
                  
                  <div class="p-4">
                     <h3 class="font-semibold text-gray-900 mb-2 truncate"><?= $related['name']; ?></h3>
                     <div class="flex justify-between items-center">
                        <span class="text-lg font-bold text-orange-600">Rs. <?= $related['price']; ?></span>
                        <form method="post">
                           <input type="hidden" name="pid" value="<?= $related['id']; ?>">
                           <input type="hidden" name="name" value="<?= $related['name']; ?>">
                           <input type="hidden" name="price" value="<?= $related['price']; ?>">
                           <input type="hidden" name="image" value="<?= $related['image']; ?>">
                           <button type="submit" name="add_to_cart" 
                                   class="w-8 h-8 bg-gradient-to-r from-orange-400 to-red-500 rounded-full flex items-center justify-center text-white hover:scale-110 transition-transform">
                              <i class="fas fa-shopping-cart text-sm"></i>
                           </button>
                        </form>
                     </div>
                  </div>
               </div>
               <?php 
                  endforeach;
               else:
               ?>
               <div class="col-span-full text-center py-8">
                  <p class="text-gray-500">No related products found.</p>
               </div>
               <?php endif; ?>
            </div>
         </div>
      </div>
      
      <?php else: ?>
      <!-- Product Not Found -->
      <div class="text-center py-16">
         <div class="bg-white rounded-3xl shadow-2xl p-12 max-w-md mx-auto">
            <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center">
               <i class="fas fa-exclamation-circle text-5xl text-white"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Product Not Found</h2>
            <p class="text-gray-600 mb-8">The product you're looking for doesn't exist or has been removed.</p>
            <a href="menu.php" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-orange-500 to-red-600 text-white font-semibold rounded-xl hover:from-orange-600 hover:to-red-700 transition-all">
               <i class="fas fa-arrow-left mr-2"></i>
               Back to Menu
            </a>
         </div>
      </div>
      <?php endif; ?>
      
   </div>
</section>

<?php include 'components/footer.php'; ?>

<!-- Custom JavaScript -->
<script src="js/script.js"></script>

<script>
// Quantity increment/decrement
document.querySelectorAll('.qty-decrease').forEach(button => {
   button.addEventListener('click', function() {
      const input = this.parentElement.querySelector('.qty');
      let value = parseInt(input.value);
      if(value > 1) {
         input.value = value - 1;
      }
   });
});

document.querySelectorAll('.qty-increase').forEach(button => {
   button.addEventListener('click', function() {
      const input = this.parentElement.querySelector('.qty');
      let value = parseInt(input.value);
      if(value < 99) {
         input.value = value + 1;
      }
   });
});

// Star rating initialization
document.querySelectorAll('.star-rating input').forEach(radio => {
   radio.addEventListener('change', function() {
      const stars = this.parentElement.querySelectorAll('label i');
      const value = this.value;
      
      stars.forEach((star, index) => {
         if(5 - index <= value) {
            star.classList.add('fas');
            star.classList.remove('far');
         } else {
            star.classList.remove('fas');
            star.classList.add('far');
         }
      });
   });
});

// Review dropdown toggle
function toggleDropdown(id) {
   const dropdown = document.getElementById(id);
   const isHidden = dropdown.classList.contains('hidden');
   
   // Hide all other dropdowns
   document.querySelectorAll('.review-dropdown').forEach(d => {
      d.classList.add('hidden');
   });
   
   if(isHidden) {
      dropdown.classList.remove('hidden');
   }
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
   if(!e.target.closest('.review-box')) {
      document.querySelectorAll('.review-dropdown').forEach(d => {
         d.classList.add('hidden');
      });
   }
});

// Add to cart animation
document.querySelectorAll('button[name="add_to_cart"]').forEach(button => {
   button.addEventListener('click', function(e) {
      e.preventDefault();
      const form = this.closest('form');
      
      // Show success message
      const toast = document.createElement('div');
      toast.className = 'fixed bottom-4 right-4 bg-gradient-to-r from-green-500 to-emerald-500 text-white px-6 py-3 rounded-xl shadow-lg z-50 animate-slideIn';
      toast.innerHTML = '<i class="fas fa-check-circle mr-2"></i> Item added to cart!';
      document.body.appendChild(toast);
      
      setTimeout(() => {
         toast.remove();
      }, 3000);
   });
});

// Add slideIn animation
const style = document.createElement('style');
style.textContent = `
   @keyframes slideIn {
      from {
         transform: translateX(100%);
         opacity: 0;
      }
      to {
         transform: translateX(0);
         opacity: 1;
      }
   }
   
   .animate-slideIn {
      animation: slideIn 0.3s ease-out;
   }
`;
document.head.appendChild(style);
</script>

</body>
</html>