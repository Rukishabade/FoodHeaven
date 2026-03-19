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
   <title>Our Menu | Home Plate</title>

   <!-- Tailwind CSS -->
   <script src="https://cdn.tailwindcss.com"></script>
   
   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   
   <!-- Google Fonts -->
   <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
   
   <!-- Custom CSS -->
   <style>
      * {
         font-family: 'Poppins', sans-serif;
      }
      h1, h2, h3, h4 {
         font-family: 'Montserrat', sans-serif;
      }
      
      /* Menu card hover effects */
      .menu-card {
         transition: all 0.3s ease;
      }
      .menu-card:hover {
         transform: translateY(-10px);
         box-shadow: 0 25px 40px -12px rgba(0, 0, 0, 0.25);
      }
      
      /* Category filter active state */
      .filter-btn.active {
         background: linear-gradient(135deg, #f97316, #ef4444);
         color: white;
         border-color: transparent;
      }
      
      /* Page transition */
      .page-enter {
         opacity: 0;
         transform: translateY(20px);
      }
      .page-enter-active {
         opacity: 1;
         transform: translateY(0);
         transition: all 0.5s ease;
      }

      /* Category badge colors */
      .category-badge {
         padding: 0.25rem 0.75rem;
         border-radius: 9999px;
         font-size: 0.75rem;
         font-weight: 600;
      }
   </style>
</head>
<body class="bg-gray-50">
   
<?php include 'components/user_header.php'; ?>

<!-- Page Header with Parallax Effect -->
<section class="relative h-[300px] md:h-[400px] overflow-hidden">
   <!-- Background Image with Overlay -->
   <div class="absolute inset-0">
      <img src="images/menu-header-bg.jpg" alt="Menu" class="w-full h-full object-cover">
      <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/60"></div>
   </div>
   
   <!-- Animated Shapes -->
   <div class="absolute inset-0 overflow-hidden">
      <div class="absolute -top-24 -right-24 w-96 h-96 bg-orange-500 rounded-full opacity-10 animate-pulse"></div>
      <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-red-500 rounded-full opacity-10 animate-pulse delay-1000"></div>
   </div>
   
   <!-- Header Content -->
   <div class="relative h-full flex items-center justify-center text-center">
      <div class="max-w-4xl px-4 animate__animated animate__fadeInUp">
         <!-- Breadcrumb -->
         <div class="flex items-center justify-center space-x-2 text-sm mb-6">
            <a href="home.php" class="text-gray-300 hover:text-orange-400 transition-colors">
               <i class="fas fa-home mr-1"></i>Home
            </a>
            <i class="fas fa-chevron-right text-gray-500 text-xs"></i>
            <span class="text-orange-400 font-semibold">Menu</span>
         </div>
         
         <!-- Title -->
         <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-4 text-shadow">
            Our <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-red-500">Menu</span>
         </h1>
         
         <!-- Description -->
         <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto">
            Explore our delicious selection of hand-crafted dishes made with love and the freshest ingredients
         </p>
      </div>
   </div>
   
   <!-- Wave Separator -->
   <div class="absolute bottom-0 left-0 right-0">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 100" class="w-full h-auto">
         <path fill="#f9fafb" fill-opacity="1" d="M0,32L48,37.3C96,43,192,53,288,58.7C384,64,480,64,576,58.7C672,53,768,43,864,42.7C960,43,1056,53,1152,58.7C1248,64,1344,64,1392,64L1440,64L1440,100L1392,100C1344,100,1248,100,1152,100C1056,100,960,100,864,100C768,100,672,100,576,100C480,100,384,100,288,100C192,100,96,100,48,100L0,100Z"></path>
      </svg>
   </div>
</section>

<!-- Category Filter Section -->
<section class="py-12 px-4 bg-gray-50">
   <div class="max-w-7xl mx-auto">
      <!-- Filter Tabs - Now Dynamic -->
      <div class="flex flex-wrap justify-center gap-3 mb-12">
         <button class="filter-btn active px-6 py-3 bg-gradient-to-r from-orange-400 to-red-500 text-white font-semibold rounded-full hover:shadow-lg transition-all transform hover:scale-105" data-category="all">
            <i class="fas fa-utensils mr-2"></i>All Dishes
         </button>
         
         <?php if(count($all_categories) > 0): ?>
            <?php foreach($all_categories as $category): ?>
               <?php 
               // Map category names to icons
               $icon = 'fa-tag';
               switch(strtolower($category['name'])) {
                  case 'fast food':
                     $icon = 'fa-hamburger';
                     break;
                  case 'main dish':
                     $icon = 'fa-utensils';
                     break;
                  case 'drinks':
                     $icon = 'fa-coffee';
                     break;
                  case 'desserts':
                     $icon = 'fa-ice-cream';
                     break;
                  default:
                     $icon = $category['icon'] ?? 'fa-tag';
               }
               ?>
               <button class="filter-btn px-6 py-3 bg-white text-gray-700 font-semibold rounded-full hover:bg-gray-100 transition-all border border-gray-200" data-category="<?= strtolower($category['name']); ?>">
                  <i class="fas <?= $icon; ?> mr-2"></i><?= htmlspecialchars($category['name']); ?>
               </button>
            <?php endforeach; ?>
         <?php else: ?>
            <!-- Default categories if none in database -->
            <button class="filter-btn px-6 py-3 bg-white text-gray-700 font-semibold rounded-full hover:bg-gray-100 transition-all border border-gray-200" data-category="fast food">
               <i class="fas fa-hamburger mr-2"></i>Fast Food
            </button>
            <button class="filter-btn px-6 py-3 bg-white text-gray-700 font-semibold rounded-full hover:bg-gray-100 transition-all border border-gray-200" data-category="main dish">
               <i class="fas fa-utensils mr-2"></i>Main Dishes
            </button>
            <button class="filter-btn px-6 py-3 bg-white text-gray-700 font-semibold rounded-full hover:bg-gray-100 transition-all border border-gray-200" data-category="drinks">
               <i class="fas fa-coffee mr-2"></i>Drinks
            </button>
            <button class="filter-btn px-6 py-3 bg-white text-gray-700 font-semibold rounded-full hover:bg-gray-100 transition-all border border-gray-200" data-category="desserts">
               <i class="fas fa-ice-cream mr-2"></i>Desserts
            </button>
         <?php endif; ?>
      </div>
      
      <!-- Search Bar -->
      <div class="max-w-md mx-auto mb-8">
         <div class="relative">
            <input type="text" id="searchInput" placeholder="Search for dishes..." class="w-full px-6 py-4 bg-white border border-gray-200 rounded-full focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent shadow-sm">
            <i class="fas fa-search absolute right-5 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
         </div>
      </div>
      
      <!-- Results Count -->
      <div class="text-center text-gray-600 mb-6" id="resultsCount">
         Showing all dishes
      </div>
   </div>
</section>

<!-- Menu Section -->
<section class="py-12 px-4 bg-gray-50">
   <div class="max-w-7xl mx-auto">
      
      <!-- Section Title with Animation -->
      <div class="text-center mb-12 reveal">
         <span class="inline-block px-4 py-1 mb-4 text-sm font-semibold text-orange-600 bg-orange-100 rounded-full">Our Specialties</span>
         <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Discover Our Dishes</h2>
         <p class="text-lg text-gray-600 max-w-2xl mx-auto">Each dish is crafted with passion and the finest ingredients</p>
      </div>
      
      <!-- Products Grid - Updated with category join -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8" id="productsGrid">
         
         <?php
         // Updated query to join with categories table
         $select_products = $conn->prepare("
            SELECT p.*, c.name as category_name, c.icon as category_icon 
            FROM `products` p 
            LEFT JOIN `categories` c ON p.category_id = c.id 
            ORDER BY p.category_id, p.name
         ");
         $select_products->execute();
         if($select_products->rowCount() > 0){
            while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){
               // Use category_name from join or fallback to old category field
               $category_display = $fetch_products['category_name'] ?? $fetch_products['category'] ?? 'Uncategorized';
               $category_icon = $fetch_products['category_icon'] ?? 'fa-tag';
         ?>
         <form action="" method="post" class="menu-card bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300" data-category="<?= strtolower($category_display); ?>">
            <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
            <input type="hidden" name="name" value="<?= $fetch_products['name']; ?>">
            <input type="hidden" name="price" value="<?= $fetch_products['price']; ?>">
            <input type="hidden" name="image" value="<?= $fetch_products['image']; ?>">
            
            <!-- Product Image with Overlay -->
            <div class="relative overflow-hidden group h-56">
               <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="<?= $fetch_products['name']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
               
               <!-- Overlay -->
               <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
               
               <!-- Quick Action Buttons -->
               <div class="absolute top-3 right-3 flex flex-col gap-2 transform translate-x-full group-hover:translate-x-0 transition-transform duration-300">
                  <a href="quick_view.php?pid=<?= $fetch_products['id']; ?>" class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-gray-700 hover:bg-orange-500 hover:text-white transition-colors shadow-lg">
                     <i class="fas fa-eye"></i>
                  </a>
                  <button type="submit" name="add_to_cart" class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-gray-700 hover:bg-orange-500 hover:text-white transition-colors shadow-lg">
                     <i class="fas fa-shopping-cart"></i>
                  </button>
               </div>
               
               <!-- Category Badge - Now using dynamic category -->
               <span class="absolute bottom-3 left-3 px-3 py-1 bg-white/90 backdrop-blur-sm text-xs font-semibold text-orange-600 rounded-full">
                  <i class="fas <?= $category_icon; ?> mr-1"></i><?= htmlspecialchars($category_display); ?>
               </span>
            </div>
            
            <!-- Product Details -->
            <div class="p-5">
               <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 min-h-[56px]"><?= $fetch_products['name']; ?></h3>
               
               <!-- Rating - Now using actual average rating -->
               <div class="flex items-center mb-3">
                  <div class="flex text-yellow-400 text-sm">
                     <?php 
                     $rating = round($fetch_products['average_rating'] ?? 0);
                     for($i=1; $i<=5; $i++): 
                     ?>
                        <i class="fa <?= ($i <= $rating) ? 'fa-star' : 'fa-star-o' ?>"></i>
                     <?php endfor; ?>
                  </div>
                  <span class="text-xs text-gray-500 ml-2">(<?= $fetch_products['average_rating'] ?? 0 ?>)</span>
               </div>
               
               <!-- Price and Add to Cart -->
               <div class="flex items-center justify-between">
                  <div class="text-2xl font-bold text-gray-900">
                     <span class="text-sm text-gray-500">Rs.</span> <?= $fetch_products['price']; ?>
                  </div>
                  <div class="flex items-center">
                     <input type="number" name="qty" value="1" min="1" max="99" class="w-16 px-2 py-2 text-sm border border-gray-300 rounded-l-xl text-center focus:outline-none focus:ring-1 focus:ring-orange-500" required>
                     <button type="submit" name="add_to_cart" class="px-4 py-2 bg-gradient-to-r from-orange-400 to-red-500 text-white font-semibold rounded-r-xl hover:from-orange-500 hover:to-red-600 transition-all">
                        <i class="fas fa-cart-plus"></i>
                     </button>
                  </div>
               </div>
            </div>
         </form>
         <?php
            }
         } else {
            echo '<p class="col-span-full text-center text-gray-600 py-12 bg-white rounded-2xl shadow">No products available yet!</p>';
         }
         ?>
      </div>
      
      <!-- No Results Message (Hidden by default) -->
      <div id="noResults" class="hidden text-center py-16">
         <div class="bg-white rounded-2xl shadow-lg p-12 max-w-md mx-auto">
            <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">No dishes found</h3>
            <p class="text-gray-600 mb-6">Try adjusting your search or filter to find what you're looking for.</p>
            <button onclick="resetFilters()" class="px-6 py-3 bg-gradient-to-r from-orange-400 to-red-500 text-white font-semibold rounded-xl hover:from-orange-500 hover:to-red-600 transition-all">
               <i class="fas fa-redo-alt mr-2"></i>Reset Filters
            </button>
         </div>
      </div>
      
      <!-- Load More Button -->
      <?php if($select_products->rowCount() > 8): ?>
      <div class="text-center mt-12">
         <button id="loadMore" class="inline-flex items-center px-8 py-4 bg-white text-gray-700 font-semibold rounded-xl hover:bg-gray-100 transition-all border-2 border-gray-200 hover:border-orange-500 group">
            <span>Load More Dishes</span>
            <i class="fas fa-chevron-down ml-2 group-hover:translate-y-1 transition-transform"></i>
         </button>
      </div>
      <?php endif; ?>
      
   </div>
</section>

<!-- Featured Banner -->
<section class="py-16 px-4 bg-gradient-to-r from-orange-500 to-red-600 text-white">
   <div class="max-w-6xl mx-auto text-center">
      <div class="grid md:grid-cols-3 gap-8">
         <div class="flex flex-col items-center">
            <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center mb-4">
               <i class="fas fa-truck text-3xl"></i>
            </div>
            <h3 class="text-xl font-bold mb-2">Free Delivery</h3>
            <p class="text-orange-100">On orders above Rs. 500</p>
         </div>
         <div class="flex flex-col items-center">
            <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center mb-4">
               <i class="fas fa-clock text-3xl"></i>
            </div>
            <h3 class="text-xl font-bold mb-2">30 Minutes</h3>
            <p class="text-orange-100">Fast delivery guaranteed</p>
         </div>
         <div class="flex flex-col items-center">
            <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center mb-4">
               <i class="fas fa-certificate text-3xl"></i>
            </div>
            <h3 class="text-xl font-bold mb-2">Fresh Food</h3>
            <p class="text-orange-100">Prepared with love</p>
         </div>
      </div>
   </div>
</section>

<?php include 'components/footer.php'; ?>

<!-- Custom JavaScript -->
<script src="js/script.js"></script>

<!-- Filter and Search Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
   const filterButtons = document.querySelectorAll('.filter-btn');
   const productCards = document.querySelectorAll('.menu-card');
   const searchInput = document.getElementById('searchInput');
   const resultsCount = document.getElementById('resultsCount');
   const noResults = document.getElementById('noResults');
   const productsGrid = document.getElementById('productsGrid');
   
   let activeCategory = 'all';
   let searchTerm = '';
   
   // Filter function
   function filterProducts() {
      let visibleCount = 0;
      
      productCards.forEach(card => {
         const category = card.dataset.category;
         const title = card.querySelector('h3').textContent.toLowerCase();
         const matchesCategory = activeCategory === 'all' || category === activeCategory;
         const matchesSearch = title.includes(searchTerm.toLowerCase());
         
         if (matchesCategory && matchesSearch) {
            card.style.display = 'block';
            visibleCount++;
            
            // Add animation
            card.style.animation = 'none';
            card.offsetHeight;
            card.style.animation = 'fadeInUp 0.5s ease';
         } else {
            card.style.display = 'none';
         }
      });
      
      // Update results count
      if (visibleCount === 0) {
         noResults.classList.remove('hidden');
         productsGrid.classList.add('hidden');
      } else {
         noResults.classList.add('hidden');
         productsGrid.classList.remove('hidden');
         resultsCount.textContent = `Showing ${visibleCount} ${visibleCount === 1 ? 'dish' : 'dishes'}`;
      }
   }
   
   // Category filter click handlers
   filterButtons.forEach(button => {
      button.addEventListener('click', function() {
         // Update active button
         filterButtons.forEach(btn => btn.classList.remove('active'));
         this.classList.add('active');
         
         // Update active category
         activeCategory = this.dataset.category;
         
         // Apply filters
         filterProducts();
      });
   });
   
   // Search input handler
   searchInput.addEventListener('input', function(e) {
      searchTerm = e.target.value;
      filterProducts();
   });
   
   // Add to cart animation
   document.querySelectorAll('button[name="add_to_cart"]').forEach(button => {
      button.addEventListener('click', function(e) {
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
   
   // Quick view hover effect
   productCards.forEach(card => {
      card.addEventListener('mouseenter', function() {
         const eyeIcon = this.querySelector('.fa-eye');
         if(eyeIcon) {
            eyeIcon.style.transform = 'scale(1.1)';
         }
      });
      
      card.addEventListener('mouseleave', function() {
         const eyeIcon = this.querySelector('.fa-eye');
         if(eyeIcon) {
            eyeIcon.style.transform = 'scale(1)';
         }
      });
   });
   
   // Load more functionality
   const loadMoreBtn = document.getElementById('loadMore');
   if(loadMoreBtn) {
      let itemsToShow = 8;
      const allItems = document.querySelectorAll('.menu-card');
      
      // Initially hide items beyond 8
      allItems.forEach((item, index) => {
         if(index >= itemsToShow) {
            item.style.display = 'none';
         }
      });
      
      loadMoreBtn.addEventListener('click', function() {
         itemsToShow += 4;
         
         allItems.forEach((item, index) => {
            if(index < itemsToShow) {
               item.style.display = 'block';
               
               // Add animation
               item.style.animation = 'none';
               item.offsetHeight;
               item.style.animation = 'fadeInUp 0.5s ease';
            }
         });
         
         if(itemsToShow >= allItems.length) {
            loadMoreBtn.style.display = 'none';
         }
      });
   }
});

// Reset filters function
function resetFilters() {
   document.querySelectorAll('.filter-btn')[0].click();
   document.getElementById('searchInput').value = '';
}

// Add animation keyframes
const style = document.createElement('style');
style.textContent = `
   @keyframes fadeInUp {
      from {
         opacity: 0;
         transform: translateY(20px);
      }
      to {
         opacity: 1;
         transform: translateY(0);
      }
   }
   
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
   
   .reveal {
      opacity: 0;
      transform: translateY(30px);
      animation: fadeInUp 0.8s ease forwards;
   }
`;
document.head.appendChild(style);

// Page enter animation
document.body.classList.add('page-enter');
setTimeout(() => {
   document.body.classList.add('page-enter-active');
}, 100);
</script>

<style>
   /* Line clamp for product titles */
   .line-clamp-2 {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
   }
   
   /* Text shadow for header */
   .text-shadow {
      text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
   }
</style>

</body>
</html>