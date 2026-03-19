<?php
include 'components/connect.php';
session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

include 'components/add_cart.php';

// Fetch all active categories from database
$categories = $conn->prepare("SELECT * FROM `categories` WHERE status = 1 ORDER BY name");
$categories->execute();
$all_categories = $categories->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Foodie's Paradise</title>
   
   <!-- Tailwind CSS -->
   <script src="https://cdn.tailwindcss.com"></script>
   
   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   
   <!-- Google Fonts -->
   <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
   
   <!-- Swiper CSS -->
   <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />
   
   <!-- Custom CSS for animations -->
   <style>
      * {
         font-family: 'Poppins', sans-serif;
      }
      h1, h2, h3, h4 {
         font-family: 'Montserrat', sans-serif;
      }
      
      /* Custom animations */
      @keyframes float {
         0% { transform: translateY(0px); }
         50% { transform: translateY(-10px); }
         100% { transform: translateY(0px); }
      }
      
      .float-animation {
         animation: float 3s ease-in-out infinite;
      }
      
      .hover-scale {
         transition: transform 0.3s ease;
      }
      .hover-scale:hover {
         transform: scale(1.05);
      }
      
      .gradient-bg {
         background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      }
      
      .text-shadow {
         text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
      }
      
      .card-hover {
         transition: all 0.3s ease;
      }
      .card-hover:hover {
         transform: translateY(-10px);
         box-shadow: 0 20px 30px -10px rgba(0,0,0,0.2);
      }
   </style>
</head>
<body class="bg-gray-50">

<?php include 'components/user_header.php'; ?>

<!-- Hero Section with Video Background -->
<section class="relative h-screen overflow-hidden">
   <!-- Video Background -->
   <div class="absolute inset-0 w-full h-full">
      <video autoplay loop muted playsinline class="w-full h-full object-cover">
         <source src="images/food-video2.mp4" type="video/mp4">
      </video>
      <!-- Overlay -->
      <div class="absolute inset-0 bg-black bg-opacity-50"></div>
   </div>
   
   <!-- Hero Content -->
   <div class="relative h-full flex items-center justify-center text-center">
      <div class="max-w-4xl px-4 animate__animated animate__fadeInUp">
         <span class="inline-block px-4 py-1 mb-6 text-sm font-semibold text-yellow-300 bg-yellow-900 bg-opacity-30 rounded-full backdrop-blur-sm border border-yellow-400">
            Welcome to Foodie's Paradise
         </span>
         <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-6 leading-tight text-shadow">
            Nothing Brings People<br>Together Like
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-500">Good Food</span>
         </h1>
         <p class="text-xl text-gray-200 mb-10 max-w-2xl mx-auto">
            Discover amazing dishes crafted with love and passion. Your culinary journey starts here.
         </p>
         <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="menu.php" class="group inline-flex items-center px-8 py-4 bg-gradient-to-r from-yellow-400 to-orange-500 text-white font-bold rounded-full hover:from-yellow-500 hover:to-orange-600 transition-all transform hover:scale-105 shadow-lg">
               Explore Our Menu
               <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
            </a>
            <a href="#categories" class="inline-flex items-center px-8 py-4 bg-white bg-opacity-20 backdrop-blur-sm text-white font-bold rounded-full hover:bg-opacity-30 transition-all border border-white">
               <i class="fas fa-play mr-2"></i> Watch Story
            </a>
         </div>
      </div>
   </div>
   
   <!-- Scroll Indicator -->
   <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
      <a href="#categories" class="text-white text-2xl">
         <i class="fas fa-chevron-down"></i>
      </a>
   </div>
</section>

<!-- Categories Section - Now Dynamic -->
<section id="categories" class="py-20 px-4 bg-white">
   <div class="max-w-7xl mx-auto">
      <div class="text-center mb-16">
         <span class="inline-block px-4 py-1 mb-4 text-sm font-semibold text-orange-600 bg-orange-100 rounded-full">Categories</span>
         <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Choose Your Craving</h2>
         <p class="text-lg text-gray-600 max-w-2xl mx-auto">Explore our diverse range of culinary delights prepared by expert chefs</p>
      </div>
      
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
         <?php
         if(count($all_categories) > 0){
            foreach($all_categories as $category):
               // Get category image (you can map category names to images)
               $category_image = 'cat-1.png'; // default
               switch(strtolower($category['name'])) {
                  case 'fast food':
                     $category_image = 'cat-1.png';
                     break;
                  case 'main dish':
                     $category_image = 'cat-2.png';
                     break;
                  case 'drinks':
                     $category_image = 'cat-3.png';
                     break;
                  case 'desserts':
                     $category_image = 'cat-4.png';
                     break;
                  default:
                     $category_image = 'cat-1.png';
               }
         ?>
         <a href="category.php?category=<?= urlencode($category['name']) ?>" class="group relative bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-8 text-center hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 overflow-hidden card-hover">
            <div class="absolute inset-0 bg-gradient-to-br from-orange-400 to-red-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="relative z-10">
               <div class="w-32 h-32 mx-auto mb-6 bg-white rounded-full shadow-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                  <img src="images/<?= $category_image ?>" alt="<?= htmlspecialchars($category['name']) ?>" class="w-20 h-20 object-contain">
               </div>
               <h3 class="text-2xl font-bold text-gray-900 group-hover:text-white transition-colors mb-2"><?= htmlspecialchars($category['name']) ?></h3>
               <p class="text-gray-600 group-hover:text-white transition-colors"><?= htmlspecialchars($category['description'] ?? 'Delicious ' . $category['name']) ?></p>
            </div>
         </a>
         <?php 
            endforeach;
         } else {
            // Default categories if none in database
            $default_categories = [
               ['Fast Food', 'cat-1.png', 'Quick bites & favorites'],
               ['Main Dish', 'cat-2.png', 'Hearty & satisfying'],
               ['Drinks', 'cat-3.png', 'Refreshing beverages'],
               ['Desserts', 'cat-4.png', 'Sweet indulgence']
            ];
            foreach($default_categories as $cat):
         ?>
         <a href="category.php?category=<?= urlencode($cat[0]) ?>" class="group relative bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-8 text-center hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 overflow-hidden card-hover">
            <div class="absolute inset-0 bg-gradient-to-br from-orange-400 to-red-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="relative z-10">
               <div class="w-32 h-32 mx-auto mb-6 bg-white rounded-full shadow-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                  <img src="images/<?= $cat[1] ?>" alt="<?= $cat[0] ?>" class="w-20 h-20 object-contain">
               </div>
               <h3 class="text-2xl font-bold text-gray-900 group-hover:text-white transition-colors mb-2"><?= $cat[0] ?></h3>
               <p class="text-gray-600 group-hover:text-white transition-colors"><?= $cat[2] ?></p>
            </div>
         </a>
         <?php 
            endforeach;
         } 
         ?>
      </div>
   </div>
</section>

<!-- Featured Dishes Section -->
<section class="py-20 px-4 bg-gradient-to-b from-gray-50 to-white">
   <div class="max-w-7xl mx-auto">
      <div class="text-center mb-16">
         <span class="inline-block px-4 py-1 mb-4 text-sm font-semibold text-orange-600 bg-orange-100 rounded-full">Featured Dishes</span>
         <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Our Signature Creations</h2>
         <p class="text-lg text-gray-600 max-w-2xl mx-auto">Hand-picked dishes that our customers love the most</p>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
         <?php
         // Updated query to join with categories table
         $select_products = $conn->prepare("
            SELECT p.*, c.name as category_name, c.icon as category_icon 
            FROM `products` p 
            LEFT JOIN `categories` c ON p.category_id = c.id 
            ORDER BY RAND() 
            LIMIT 6
         ");
         $select_products->execute();
         if($select_products->rowCount() > 0){
            while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){
         ?>
         <form action="" method="post" class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
            <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
            <input type="hidden" name="name" value="<?= $fetch_products['name']; ?>">
            <input type="hidden" name="price" value="<?= $fetch_products['price']; ?>">
            <input type="hidden" name="image" value="<?= $fetch_products['image']; ?>">
            
            <div class="relative overflow-hidden group">
               <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="<?= $fetch_products['name']; ?>" class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
               <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
               
               <!-- Quick Action Buttons -->
               <div class="absolute top-4 right-4 flex flex-col gap-2 transform translate-x-full group-hover:translate-x-0 transition-transform duration-300">
                  <a href="quick_view.php?pid=<?= $fetch_products['id']; ?>" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-gray-700 hover:bg-orange-500 hover:text-white transition-colors shadow-lg">
                     <i class="fas fa-eye"></i>
                  </a>
                  <button type="submit" name="add_to_cart" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-gray-700 hover:bg-orange-500 hover:text-white transition-colors shadow-lg">
                     <i class="fas fa-shopping-cart"></i>
                  </button>
               </div>
               
               <!-- Category Badge - Now using category_name from database -->
               <span class="absolute bottom-4 left-4 px-4 py-1 bg-white bg-opacity-90 backdrop-blur-sm text-sm font-semibold text-orange-600 rounded-full">
                  <i class="fas <?= htmlspecialchars($fetch_products['category_icon'] ?? 'fa-tag'); ?> mr-1"></i>
                  <?= htmlspecialchars($fetch_products['category_name'] ?? 'Uncategorized'); ?>
               </span>
            </div>
            
            <div class="p-6">
               <h3 class="text-xl font-bold text-gray-900 mb-2"><?= $fetch_products['name']; ?></h3>
               
               <!-- Rating - Now using actual average rating -->
               <div class="flex items-center mb-4">
                  <div class="flex text-yellow-400">
                     <?php 
                     $rating = round($fetch_products['average_rating'] ?? 0);
                     for($i=1; $i<=5; $i++): 
                     ?>
                        <i class="fa <?= ($i <= $rating) ? 'fa-star' : 'fa-star-o' ?>"></i>
                     <?php endfor; ?>
                  </div>
                  <span class="text-sm text-gray-600 ml-2">(<?= $fetch_products['average_rating'] ?? 0 ?> reviews)</span>
               </div>
               
               <div class="flex items-center justify-between">
                  <div class="text-2xl font-bold text-gray-900">
                     Rs. <span><?= $fetch_products['price']; ?></span>
                  </div>
                  <div class="flex items-center">
                     <input type="number" name="qty" value="1" min="1" max="99" class="w-16 px-2 py-1 border border-gray-300 rounded-l-lg text-center" required>
                     <button type="submit" name="add_to_cart" class="px-4 py-2 bg-gradient-to-r from-orange-400 to-red-500 text-white font-semibold rounded-r-lg hover:from-orange-500 hover:to-red-600 transition-all">
                        <i class="fas fa-cart-plus"></i>
                     </button>
                  </div>
               </div>
            </div>
         </form>
         <?php
            }
         } else {
            echo '<p class="col-span-full text-center text-gray-600 py-12">No products available yet!</p>';
         }
         ?>
      </div>
      
      <div class="text-center mt-12">
         <a href="menu.php" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-orange-400 to-red-500 text-white font-bold rounded-full hover:from-orange-500 hover:to-red-600 transition-all transform hover:scale-105 shadow-lg">
            View Full Menu
            <i class="fas fa-arrow-right ml-2"></i>
         </a>
      </div>
   </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-gradient-to-r from-orange-500 to-red-600 text-white">
   <div class="max-w-7xl mx-auto px-4">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
         <div>
            <div class="text-4xl font-bold mb-2">50+</div>
            <div class="text-orange-100">Dish Varieties</div>
         </div>
         <div>
            <div class="text-4xl font-bold mb-2">1000+</div>
            <div class="text-orange-100">Happy Customers</div>
         </div>
         <div>
            <div class="text-4xl font-bold mb-2">15+</div>
            <div class="text-orange-100">Expert Chefs</div>
         </div>
         <div>
            <div class="text-4xl font-bold mb-2">4.8</div>
            <div class="text-orange-100">Customer Rating</div>
         </div>
      </div>
   </div>
</section>

<!-- Top Rated Section -->
<section class="py-20 px-4 bg-white">
   <div class="max-w-7xl mx-auto">
      <div class="text-center mb-16">
         <span class="inline-block px-4 py-1 mb-4 text-sm font-semibold text-orange-600 bg-orange-100 rounded-full">Customer Favorites</span>
         <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Top Rated Dishes</h2>
         <p class="text-lg text-gray-600 max-w-2xl mx-auto">Most loved dishes by our food enthusiasts</p>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
         <?php
         $top_products = $conn->prepare("
            SELECT 
               p.id, p.name, p.price, p.image, 
               c.name as category_name,
               COALESCE(AVG(r.rating), 0) as average_rating,
               COUNT(r.id) as review_count
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN reviews r ON p.id = r.product_id
            GROUP BY p.id
            HAVING COUNT(r.id) > 0
            ORDER BY average_rating DESC, review_count DESC
            LIMIT 6
         ");
         $top_products->execute();
         if($top_products->rowCount() > 0){
            foreach($top_products as $product){
         ?>
         <div class="bg-gradient-to-br from-gray-50 to-white rounded-2xl shadow-lg overflow-hidden border-2 border-transparent hover:border-orange-500 transition-all duration-300 transform hover:-translate-y-2">
            <div class="relative">
               <img src="uploaded_img/<?= $product['image']; ?>" alt="<?= $product['name']; ?>" class="w-full h-48 object-cover">
               <div class="absolute top-4 right-4 bg-yellow-400 text-gray-900 px-3 py-1 rounded-full font-bold text-sm">
                  <i class="fas fa-star mr-1"></i> <?= number_format($product['average_rating'], 1) ?>
               </div>
            </div>
            <div class="p-6">
               <span class="inline-block px-3 py-1 mb-3 text-xs font-semibold text-orange-600 bg-orange-100 rounded-full">
                  <?= htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?>
               </span>
               <h3 class="text-xl font-bold text-gray-900 mb-2"><?= $product['name']; ?></h3>
               <div class="flex items-center mb-4">
                  <div class="flex text-yellow-400">
                     <?php 
                     $stars = round($product['average_rating']);
                     for($i=1; $i<=5; $i++): 
                     ?>
                        <i class="fa <?= ($i <= $stars) ? 'fa-star' : 'fa-star-o' ?>"></i>
                     <?php endfor; ?>
                  </div>
                  <span class="text-sm text-gray-600 ml-2">(<?= $product['review_count'] ?> reviews)</span>
               </div>
               <div class="flex items-center justify-between">
                  <span class="text-2xl font-bold text-gray-900">Rs. <?= $product['price']; ?></span>
                  <a href="quick_view.php?pid=<?= $product['id']; ?>" class="px-4 py-2 bg-gradient-to-r from-orange-400 to-red-500 text-white font-semibold rounded-lg hover:from-orange-500 hover:to-red-600 transition-all">
                     View Details
                  </a>
               </div>
            </div>
         </div>
         <?php
            }
         } else {
            echo '<p class="col-span-full text-center text-gray-600 py-12">No reviewed products yet.</p>';
         }
         ?>
      </div>
   </div>
</section>

<!-- Newsletter Section -->
<section class="py-20 px-4 bg-gradient-to-r from-gray-900 to-gray-800 text-white">
   <div class="max-w-4xl mx-auto text-center">
      <h2 class="text-4xl md:text-5xl font-bold mb-6">Hungry for More?</h2>
      <p class="text-xl text-gray-300 mb-10">Subscribe to our newsletter and get exclusive offers and updates</p>
      <form class="flex flex-col sm:flex-row gap-4 max-w-2xl mx-auto">
         <input type="email" placeholder="Enter your email" class="flex-1 px-6 py-4 bg-gray-700 text-white rounded-full focus:outline-none focus:ring-2 focus:ring-orange-500 border border-gray-600">
         <button type="submit" class="px-8 py-4 bg-gradient-to-r from-orange-500 to-red-600 text-white font-bold rounded-full hover:from-orange-600 hover:to-red-700 transition-all transform hover:scale-105">
            Subscribe Now
         </button>
      </form>
   </div>
</section>

<?php include 'components/footer.php'; ?>

<!-- Scripts -->
<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
<script src="js/script.js"></script>

<!-- Custom JavaScript -->
<script>
// Initialize Swiper
const swiper = new Swiper(".hero-slider", {
   loop: true,
   grabCursor: true,
   pagination: {
      el: ".swiper-pagination",
      clickable: true,
   },
   autoplay: {
      delay: 5000,
      disableOnInteraction: false,
   },
});

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
   anchor.addEventListener('click', function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if(target) {
         target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
         });
      }
   });
});

// Add to cart animation
document.querySelectorAll('button[name="add_to_cart"]').forEach(button => {
   button.addEventListener('click', function(e) {
      // Get the form
      const form = this.closest('form');
      
      // You can add AJAX call here to add to cart
      // For now, we'll just show a success message
      
      // Show success message
      const toast = document.createElement('div');
      toast.className = 'fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate__animated animate__fadeInUp';
      toast.innerHTML = '<i class="fas fa-check-circle mr-2"></i> Item added to cart!';
      document.body.appendChild(toast);
      
      setTimeout(() => {
         toast.remove();
      }, 3000);
   });
});
</script>

</body>
</html>