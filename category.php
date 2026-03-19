<?php
include 'components/connect.php';
session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

include 'components/add_cart.php';

// Get category from URL
$category = isset($_GET['category']) ? $_GET['category'] : '';
$category_display = ucwords(str_replace('-', ' ', $category));

// Fetch category details from database
$category_details = $conn->prepare("SELECT * FROM `categories` WHERE LOWER(name) = LOWER(?) AND status = 1");
$category_details->execute([$category]);
$cat_info = $category_details->fetch(PDO::FETCH_ASSOC);

// If category found in database, use its icon
$category_icon = 'fa-tag'; // default icon
if($cat_info && !empty($cat_info['icon'])) {
   $category_icon = $cat_info['icon'];
} else {
   // Fallback to old mapping
   $category_icons = [
      'fast food' => 'fa-hamburger',
      'main dish' => 'fa-utensils',
      'drinks' => 'fa-coffee',
      'desserts' => 'fa-ice-cream',
      'default' => 'fa-tag'
   ];
   $category_icon = isset($category_icons[$category]) ? $category_icons[$category] : $category_icons['default'];
}

// Get all categories for the "browse other categories" section
$all_categories = $conn->prepare("SELECT * FROM `categories` WHERE status = 1 ORDER BY name");
$all_categories->execute();
$browse_categories = $all_categories->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title><?= $category_display; ?> | Home Plate</title>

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
      @keyframes float {
         0% { transform: translateY(0px); }
         50% { transform: translateY(-10px); }
         100% { transform: translateY(0px); }
      }
      
      .float-animation {
         animation: float 3s ease-in-out infinite;
      }
      
      @keyframes pulseGlow {
         0% { box-shadow: 0 0 0 0 rgba(249, 115, 22, 0.4); }
         70% { box-shadow: 0 0 0 10px rgba(249, 115, 22, 0); }
         100% { box-shadow: 0 0 0 0 rgba(249, 115, 22, 0); }
      }
      
      .product-card {
         transition: all 0.3s ease;
      }
      
      .product-card:hover {
         transform: translateY(-10px);
         box-shadow: 0 25px 40px -12px rgba(249, 115, 22, 0.25);
      }
      
      /* Skeleton loading animation */
      .skeleton {
         background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
         background-size: 200% 100%;
         animation: loading 1.5s infinite;
      }
      
      @keyframes loading {
         0% { background-position: 200% 0; }
         100% { background-position: -200% 0; }
      }
   </style>
</head>
<body class="bg-gray-50">
   
<?php include 'components/user_header.php'; ?>

<!-- Category Hero Section -->
<section class="relative bg-gradient-to-r from-orange-500 to-red-600 py-24 overflow-hidden">
   <!-- Animated Background Pattern -->
   <div class="absolute inset-0 opacity-10">
      <div class="absolute top-0 left-0 w-64 h-64 bg-white rounded-full -translate-x-1/2 -translate-y-1/2"></div>
      <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full translate-x-1/3 translate-y-1/3"></div>
   </div>
   
   <!-- Floating Icons -->
   <div class="absolute inset-0 overflow-hidden">
      <i class="fas <?= $category_icon; ?> absolute top-10 left-1/4 text-6xl text-white opacity-10 transform rotate-12 float-animation"></i>
      <i class="fas <?= $category_icon; ?> absolute bottom-10 right-1/4 text-8xl text-white opacity-10 transform -rotate-12 float-animation" style="animation-delay: 1s;"></i>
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
         <span class="text-white font-semibold"><?= $category_display; ?></span>
      </div>
      
      <!-- Category Icon and Title -->
      <div class="inline-block p-4 bg-white/20 backdrop-blur-sm rounded-3xl mb-6 animate__animated animate__bounceIn">
         <i class="fas <?= $category_icon; ?> text-5xl text-white"></i>
      </div>
      
      <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-4 animate__animated animate__fadeInDown">
         <?= $category_display; ?>
      </h1>
      
      <?php if($cat_info && !empty($cat_info['description'])): ?>
      <p class="text-xl text-white/90 max-w-2xl mx-auto animate__animated animate__fadeInUp">
         <?= htmlspecialchars($cat_info['description']); ?>
      </p>
      <?php else: ?>
      <p class="text-xl text-white/90 max-w-2xl mx-auto animate__animated animate__fadeInUp">
         Explore our delicious selection of <?= strtolower($category_display); ?> crafted with love
      </p>
      <?php endif; ?>
   </div>
   
   <!-- Wave Separator -->
   <div class="absolute bottom-0 left-0 right-0">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 100" class="w-full h-auto">
         <path fill="#f9fafb" fill-opacity="1" d="M0,32L48,37.3C96,43,192,53,288,58.7C384,64,480,64,576,58.7C672,53,768,43,864,42.7C960,43,1056,53,1152,58.7C1248,64,1344,64,1392,64L1440,64L1440,100L1392,100C1344,100,1248,100,1152,100C1056,100,960,100,864,100C768,100,672,100,576,100C480,100,384,100,288,100C192,100,96,100,48,100L0,100Z"></path>
      </svg>
   </div>
</section>

<!-- Category Stats Bar -->
<section class="bg-white border-b border-gray-200">
   <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-wrap items-center justify-between py-4">
         <div class="flex items-center space-x-4">
            <span class="text-sm text-gray-500">
               <i class="fas fa-box mr-1"></i>
               Available Items:
            </span>
            <?php
            // Updated query to use category_id if available, otherwise fallback to category name
            if($cat_info) {
               $count_products = $conn->prepare("SELECT COUNT(*) as total FROM `products` WHERE category_id = ?");
               $count_products->execute([$cat_info['id']]);
            } else {
               $count_products = $conn->prepare("SELECT COUNT(*) as total FROM `products` WHERE category = ?");
               $count_products->execute([$category]);
            }
            $count = $count_products->fetch(PDO::FETCH_ASSOC);
            ?>
            <span class="px-3 py-1 bg-orange-100 text-orange-600 font-semibold rounded-full text-sm">
               <?= $count['total']; ?> items
            </span>
         </div>
         
         <!-- Sort Options -->
         <div class="flex items-center space-x-3">
            <span class="text-sm text-gray-500">Sort by:</span>
            <select class="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500" id="sortSelect">
               <option value="default">Default</option>
               <option value="price-low">Price: Low to High</option>
               <option value="price-high">Price: High to Low</option>
               <option value="name">Name</option>
            </select>
         </div>
      </div>
   </div>
</section>

<!-- Products Section -->
<section class="py-16 px-4">
   <div class="max-w-7xl mx-auto">
      
      <!-- Products Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8" id="productsGrid">
         
         <?php
         // Updated query to use category_id if available, otherwise fallback to category name
         if($cat_info) {
            $select_products = $conn->prepare("
               SELECT p.*, c.name as category_name, c.icon as category_icon 
               FROM `products` p 
               LEFT JOIN `categories` c ON p.category_id = c.id 
               WHERE p.category_id = ?
            ");
            $select_products->execute([$cat_info['id']]);
         } else {
            $select_products = $conn->prepare("SELECT * FROM `products` WHERE category = ?");
            $select_products->execute([$category]);
         }
         
         if($select_products->rowCount() > 0){
            while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){
               // Get category display info
               $cat_display = $fetch_products['category_name'] ?? $fetch_products['category'] ?? $category_display;
               $cat_icon = $fetch_products['category_icon'] ?? $category_icon;
         ?>
         <form action="" method="post" class="product-card bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group">
            <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
            <input type="hidden" name="name" value="<?= $fetch_products['name']; ?>">
            <input type="hidden" name="price" value="<?= $fetch_products['price']; ?>">
            <input type="hidden" name="image" value="<?= $fetch_products['image']; ?>">
            
            <!-- Product Image with Overlay -->
            <div class="relative overflow-hidden h-56">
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
               
               <!-- Category Badge -->
               <span class="absolute bottom-3 left-3 px-3 py-1 bg-white/90 backdrop-blur-sm text-xs font-semibold text-orange-600 rounded-full">
                  <i class="fas <?= $cat_icon; ?> mr-1"></i><?= htmlspecialchars($cat_display); ?>
               </span>
            </div>
            
            <!-- Product Details -->
            <div class="p-5">
               <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 min-h-[56px]"><?= $fetch_products['name']; ?></h3>
               
               <!-- Rating - Using actual average rating if available -->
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
            echo '
            <div class="col-span-full text-center py-16">
               <div class="bg-white rounded-2xl shadow-xl p-12 max-w-md mx-auto">
                  <div class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center">
                     <i class="fas fa-exclamation-circle text-5xl text-white"></i>
                  </div>
                  <h3 class="text-2xl font-bold text-gray-900 mb-4">No Products Found</h3>
                  <p class="text-gray-600 mb-8">There are no products available in this category at the moment.</p>
                  <div class="space-y-3">
                     <a href="menu.php" class="inline-block px-6 py-3 bg-gradient-to-r from-orange-400 to-red-500 text-white font-semibold rounded-xl hover:from-orange-500 hover:to-red-600 transition-all transform hover:scale-105">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Menu
                     </a>
                     <p class="text-sm text-gray-500">Or browse other categories:</p>
                     <div class="flex flex-wrap justify-center gap-2">';
                     
                     if(count($browse_categories) > 0) {
                        foreach($browse_categories as $browse_cat) {
                           $cat_name_lower = strtolower($browse_cat['name']);
                           echo '<a href="category.php?category='.urlencode($cat_name_lower).'" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-orange-500 hover:text-white transition-colors">
                              <i class="fas '.htmlspecialchars($browse_cat['icon'] ?? 'fa-tag').' mr-1"></i>'.htmlspecialchars($browse_cat['name']).'
                           </a>';
                        }
                     } else {
                        // Default categories if none in database
                        echo '
                        <a href="category.php?category=fast food" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-orange-500 hover:text-white transition-colors">
                           <i class="fas fa-hamburger mr-1"></i>Fast Food
                        </a>
                        <a href="category.php?category=main dish" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-orange-500 hover:text-white transition-colors">
                           <i class="fas fa-utensils mr-1"></i>Main Dishes
                        </a>
                        <a href="category.php?category=drinks" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-orange-500 hover:text-white transition-colors">
                           <i class="fas fa-coffee mr-1"></i>Drinks
                        </a>
                        <a href="category.php?category=desserts" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-orange-500 hover:text-white transition-colors">
                           <i class="fas fa-ice-cream mr-1"></i>Desserts
                        </a>';
                     }
                     
            echo '      </div>
                  </div>
               </div>
            </div>';
         }
         ?>
      </div>
      
      <!-- Load More Button (if needed) -->
      <?php if($select_products->rowCount() > 8): ?>
      <div class="text-center mt-12">
         <button id="loadMore" class="inline-flex items-center px-8 py-4 bg-white text-gray-700 font-semibold rounded-xl hover:bg-gray-100 transition-all border-2 border-gray-200 hover:border-orange-500 group">
            <span>Load More Items</span>
            <i class="fas fa-chevron-down ml-2 group-hover:translate-y-1 transition-transform"></i>
         </button>
      </div>
      <?php endif; ?>
      
   </div>
</section>

<!-- Category Features -->
<section class="py-16 px-4 bg-white">
   <div class="max-w-7xl mx-auto">
      <div class="text-center mb-12">
         <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Why Choose Our <?= $category_display; ?>?</h2>
         <p class="text-lg text-gray-600 max-w-2xl mx-auto">We take pride in serving you the best quality food</p>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
         <div class="text-center">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-orange-400 to-red-500 rounded-2xl flex items-center justify-center">
               <i class="fas fa-leaf text-2xl text-white"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Fresh Ingredients</h3>
            <p class="text-gray-600">We use only the freshest ingredients prepared daily</p>
         </div>
         
         <div class="text-center">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-orange-400 to-red-500 rounded-2xl flex items-center justify-center">
               <i class="fas fa-truck text-2xl text-white"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Fast Delivery</h3>
            <p class="text-gray-600">Quick delivery right to your doorstep</p>
         </div>
         
         <div class="text-center">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-orange-400 to-red-500 rounded-2xl flex items-center justify-center">
               <i class="fas fa-smile text-2xl text-white"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Satisfaction Guaranteed</h3>
            <p class="text-gray-600">Your happiness is our top priority</p>
         </div>
      </div>
   </div>
</section>

<?php include 'components/footer.php'; ?>

<!-- Custom JavaScript -->
<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
<script src="js/script.js"></script>

<script>
// Product sorting functionality
const sortSelect = document.getElementById('sortSelect');
const productsGrid = document.getElementById('productsGrid');
const productCards = Array.from(document.querySelectorAll('.product-card'));

if(sortSelect) {
   sortSelect.addEventListener('change', function() {
      const sortBy = this.value;
      const sortedCards = [...productCards];
      
      switch(sortBy) {
         case 'price-low':
            sortedCards.sort((a, b) => {
               const priceA = parseInt(a.querySelector('.text-2xl.font-bold').textContent.replace('Rs.', '').trim());
               const priceB = parseInt(b.querySelector('.text-2xl.font-bold').textContent.replace('Rs.', '').trim());
               return priceA - priceB;
            });
            break;
         case 'price-high':
            sortedCards.sort((a, b) => {
               const priceA = parseInt(a.querySelector('.text-2xl.font-bold').textContent.replace('Rs.', '').trim());
               const priceB = parseInt(b.querySelector('.text-2xl.font-bold').textContent.replace('Rs.', '').trim());
               return priceB - priceA;
            });
            break;
         case 'name':
            sortedCards.sort((a, b) => {
               const nameA = a.querySelector('h3').textContent;
               const nameB = b.querySelector('h3').textContent;
               return nameA.localeCompare(nameB);
            });
            break;
         default:
            // Default order - do nothing
            return;
      }
      
      // Reorder grid
      productsGrid.innerHTML = '';
      sortedCards.forEach(card => productsGrid.appendChild(card));
   });
}

// Add to cart animation
document.querySelectorAll('button[name="add_to_cart"]').forEach(button => {
   button.addEventListener('click', function(e) {
      e.preventDefault();
      const form = this.closest('form');
      
      // Get product details for confirmation
      const productName = form.querySelector('h3').textContent;
      
      // Show success message
      const toast = document.createElement('div');
      toast.className = 'fixed bottom-4 right-4 bg-gradient-to-r from-green-500 to-emerald-500 text-white px-6 py-3 rounded-xl shadow-lg z-50 animate-slideIn flex items-center';
      toast.innerHTML = `
         <i class="fas fa-check-circle mr-2"></i>
         <span><strong>${productName}</strong> added to cart!</span>
      `;
      document.body.appendChild(toast);
      
      // Update cart count in header (you'll need to implement this)
      const cartCount = document.querySelector('a[href="cart.php"] span');
      if(cartCount) {
         let count = parseInt(cartCount.textContent) || 0;
         cartCount.textContent = `(${count + 1})`;
      }
      
      setTimeout(() => {
         toast.style.opacity = '0';
         setTimeout(() => toast.remove(), 300);
      }, 3000);
   });
});

// Load more functionality (pagination simulation)
const loadMoreBtn = document.getElementById('loadMore');
if(loadMoreBtn) {
   let itemsToShow = 8;
   const allItems = document.querySelectorAll('.product-card');
   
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

// Add fadeInUp animation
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
   
   .line-clamp-2 {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
   }
`;
document.head.appendChild(style);

// Page enter animation
document.body.classList.add('page-enter');
setTimeout(() => {
   document.body.classList.add('page-enter-active');
}, 100);
</script>

</body>
</html>