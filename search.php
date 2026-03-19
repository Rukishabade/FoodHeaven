<?php
include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

include 'components/add_cart.php';

if (isset($_GET['ajax_autocomplete'])) {
    header('Content-Type: application/json');
    $q = isset($_GET['q']) ? $_GET['q'] : '';
    $q = trim($q);
    $results = [];
    if ($q !== '') {
        // Product name suggestions
        $stmt = $conn->prepare("SELECT name FROM products WHERE name LIKE ? LIMIT 5");
        $stmt->execute(['%' . $q . '%']);
        foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $name) {
            $results[] = ['type' => 'product', 'value' => $name];
        }
        // Category suggestions
        $cat_stmt = $conn->prepare("SELECT DISTINCT category FROM products WHERE category LIKE ? LIMIT 3");
        $cat_stmt->execute(['%' . $q . '%']);
        foreach ($cat_stmt->fetchAll(PDO::FETCH_COLUMN) as $cat) {
            $results[] = ['type' => 'category', 'value' => $cat];
        }
    }
    echo json_encode($results);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Search | Home Plate</title>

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
      
      /* Search animations */
      @keyframes slideDown {
         from {
            transform: translateY(-20px);
            opacity: 0;
         }
         to {
            transform: translateY(0);
            opacity: 1;
         }
      }
      
      .search-result {
         animation: slideDown 0.3s ease forwards;
      }
      
      /* Suggestion highlight */
      .suggestion-item {
         transition: all 0.2s ease;
      }
      
      .suggestion-item:hover {
         background: linear-gradient(135deg, #f97316, #ef4444);
         color: white;
         transform: translateX(5px);
      }
      
      /* Pulse animation for search icon */
      @keyframes pulse {
         0% { transform: scale(1); }
         50% { transform: scale(1.1); }
         100% { transform: scale(1); }
      }
      
      .search-pulse {
         animation: pulse 2s infinite;
      }
      
      /* Category tag hover */
      .category-tag {
         transition: all 0.3s ease;
      }
      
      .category-tag:hover {
         transform: translateY(-2px);
         box-shadow: 0 10px 20px -5px rgba(249, 115, 22, 0.3);
      }
   </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
   
<!-- header section starts  -->
<?php include 'components/user_header.php'; ?>
<!-- header section ends -->

<!-- Page Header -->
<section class="relative bg-gradient-to-r from-orange-500 to-red-600 py-16 overflow-hidden">
   <!-- Animated Background -->
   <div class="absolute inset-0 opacity-10">
      <div class="absolute top-0 left-0 w-64 h-64 bg-white rounded-full -translate-x-1/2 -translate-y-1/2 animate-pulse"></div>
      <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full translate-x-1/3 translate-y-1/3 animate-pulse delay-1000"></div>
   </div>
   
   <!-- Floating Icons -->
   <div class="absolute inset-0 overflow-hidden">
      <i class="fas fa-search absolute top-20 left-1/4 text-6xl text-white opacity-10 transform rotate-12 animate-bounce"></i>
      <i class="fas fa-utensils absolute bottom-20 right-1/4 text-7xl text-white opacity-10 transform -rotate-12 animate-pulse" style="animation-delay: 1s;"></i>
      <i class="fas fa-tag absolute top-40 right-1/3 text-5xl text-white opacity-10 animate-spin"></i>
   </div>
   
   <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <!-- Breadcrumb -->
      <div class="flex items-center justify-center space-x-2 text-sm mb-4 text-white/90">
         <a href="home.php" class="hover:text-white transition-colors">
            <i class="fas fa-home mr-1"></i>Home
         </a>
         <i class="fas fa-chevron-right text-xs"></i>
         <span class="text-white font-semibold">Search</span>
      </div>
      
      <!-- Title -->
      <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-4 animate__animated animate__fadeInDown">
         Search <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-white">Dishes</span>
      </h1>
      
      <p class="text-xl text-white/90 max-w-2xl mx-auto">
         Find your favorite dishes from our extensive menu
      </p>
   </div>
   
   <!-- Wave Separator -->
   <div class="absolute bottom-0 left-0 right-0">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 100" class="w-full h-auto">
         <path fill="#f9fafb" fill-opacity="1" d="M0,32L48,37.3C96,43,192,53,288,58.7C384,64,480,64,576,58.7C672,53,768,43,864,42.7C960,43,1056,53,1152,58.7C1248,64,1344,64,1392,64L1440,64L1440,100L1392,100C1344,100,1248,100,1152,100C1056,100,960,100,864,100C768,100,672,100,576,100C480,100,384,100,288,100C192,100,96,100,48,100L0,100Z"></path>
      </svg>
   </div>
</section>

<!-- Search Form Section -->
<section class="py-12 px-4 -mt-12 relative z-10">
   <div class="max-w-4xl mx-auto">
      
      <!-- Main Search Card -->
      <div class="bg-white rounded-3xl shadow-2xl overflow-hidden animate__animated animate__fadeInUp">
         <div class="p-6 md:p-8">
            
            <!-- Search Form -->
            <form method="post" action="" id="searchForm" class="space-y-6">
               <!-- Search Input with Autocomplete -->
               <div class="relative" id="searchContainer">
                  <div class="relative">
                     <input type="text" 
                            name="search_box" 
                            id="searchInput"
                            placeholder="Search for dishes, categories..." 
                            value="<?= isset($_POST['search_box']) ? htmlspecialchars($_POST['search_box']) : '' ?>"
                            class="w-full px-6 py-5 pl-14 text-lg border-2 border-gray-200 rounded-2xl focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all outline-none"
                            autocomplete="off"
                            required>
                     <i class="fas fa-search absolute left-5 top-1/2 transform -translate-y-1/2 text-gray-400 text-xl"></i>
                     
                     <!-- Clear button -->
                     <button type="button" 
                             id="clearSearch"
                             class="absolute right-5 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors hidden">
                        <i class="fas fa-times-circle text-xl"></i>
                     </button>
                  </div>
                  
                  <!-- Autocomplete Suggestions -->
                  <div id="suggestions" class="absolute z-20 w-full mt-2 bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden hidden">
                     <!-- Suggestions will be populated here -->
                  </div>
               </div>
               
               <!-- Search Button -->
               <div class="flex gap-4">
                  <button type="submit" 
                          name="search_btn"
                          class="flex-1 px-8 py-5 bg-gradient-to-r from-orange-500 to-red-600 text-white font-bold text-lg rounded-2xl hover:from-orange-600 hover:to-red-700 transition-all transform hover:scale-105 shadow-lg flex items-center justify-center group">
                     <i class="fas fa-search mr-3 group-hover:scale-110 transition-transform"></i>
                     Search Now
                  </button>
                  
                  <a href="menu.php" 
                     class="px-8 py-5 bg-gray-200 text-gray-700 font-bold text-lg rounded-2xl hover:bg-gray-300 transition-all flex items-center justify-center">
                     <i class="fas fa-utensils"></i>
                  </a>
               </div>
            </form>
            
            <!-- Popular Searches -->
            <div class="mt-6 pt-6 border-t border-gray-200">
               <p class="text-sm text-gray-500 mb-3 flex items-center">
                  <i class="fas fa-fire text-orange-500 mr-2"></i>
                  Popular Searches:
               </p>
               <div class="flex flex-wrap gap-2">
                  <a href="#" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-orange-500 hover:text-white transition-all category-tag">Pizza</a>
                  <a href="#" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-orange-500 hover:text-white transition-all category-tag">Burger</a>
                  <a href="#" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-orange-500 hover:text-white transition-all category-tag">Momos</a>
                  <a href="#" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-orange-500 hover:text-white transition-all category-tag">Noodles</a>
                  <a href="#" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-orange-500 hover:text-white transition-all category-tag">Fried Rice</a>
                  <a href="#" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-orange-500 hover:text-white transition-all category-tag">Drinks</a>
               </div>
            </div>
         </div>
      </div>
      
   </div>
</section>

<!-- Search Results Section -->
<section class="py-12 px-4">
   <div class="max-w-7xl mx-auto">
      
      <?php if(isset($_POST['search_box']) || isset($_POST['search_btn'])): ?>
      <!-- Results Header -->
      <div class="flex items-center justify-between mb-8">
         <div>
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Search Results</h2>
            <p class="text-gray-600">
               <?php
               $search_box = $_POST['search_box'];
               $select_products = $conn->prepare("SELECT * FROM `products` WHERE name LIKE '%{$search_box}%'");
               $select_products->execute();
               $result_count = $select_products->rowCount();
               ?>
               Found <span class="font-semibold text-orange-600"><?= $result_count; ?></span> <?= $result_count === 1 ? 'item' : 'items' ?> matching "<?= htmlspecialchars($search_box); ?>"
            </p>
         </div>
         
         <!-- Sort Dropdown -->
         <select class="px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500">
            <option>Sort by: Relevance</option>
            <option>Price: Low to High</option>
            <option>Price: High to Low</option>
            <option>Name: A to Z</option>
         </select>
      </div>
      <?php endif; ?>
      
      <!-- Products Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8" id="productsGrid">
         
         <?php
         if(isset($_POST['search_box']) OR isset($_POST['search_btn'])){
            $search_box = $_POST['search_box'];
            $select_products = $conn->prepare("SELECT * FROM `products` WHERE name LIKE '%{$search_box}%' OR category LIKE '%{$search_box}%'");
            $select_products->execute();
            
            if($select_products->rowCount() > 0){
               while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){
         ?>
         <form action="" method="post" class="search-result bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group">
            <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
            <input type="hidden" name="name" value="<?= $fetch_products['name']; ?>">
            <input type="hidden" name="price" value="<?= $fetch_products['price']; ?>">
            <input type="hidden" name="image" value="<?= $fetch_products['image']; ?>">
            
            <!-- Product Image -->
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
                  <i class="fas fa-tag mr-1"></i><?= $fetch_products['category']; ?>
               </span>
               
               <!-- Search Match Highlight -->
               <?php if(stripos($fetch_products['name'], $search_box) !== false): ?>
               <span class="absolute top-3 left-3 px-3 py-1 bg-green-500 text-white text-xs font-semibold rounded-full">
                  <i class="fas fa-check mr-1"></i>Match
               </span>
               <?php endif; ?>
            </div>
            
            <!-- Product Details -->
            <div class="p-5">
               <h3 class="text-lg font-bold text-gray-900 mb-2"><?= $fetch_products['name']; ?></h3>
               
               <!-- Rating -->
               <div class="flex items-center mb-3">
                  <div class="flex text-yellow-400 text-sm">
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star-half-alt"></i>
                  </div>
                  <span class="text-xs text-gray-500 ml-2">(24)</span>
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
                  <div class="bg-white rounded-3xl shadow-2xl p-12 max-w-md mx-auto">
                     <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-search text-5xl text-white"></i>
                     </div>
                     <h2 class="text-3xl font-bold text-gray-900 mb-4">No Results Found</h2>
                     <p class="text-gray-600 mb-6">We couldn\'t find any items matching "'.htmlspecialchars($search_box).'".</p>
                     <div class="space-y-3">
                        <p class="text-sm text-gray-500">Suggestions:</p>
                        <ul class="text-sm text-gray-600 space-y-2">
                           <li><i class="fas fa-check-circle text-green-500 mr-2"></i>Check your spelling</li>
                           <li><i class="fas fa-check-circle text-green-500 mr-2"></i>Try more general keywords</li>
                           <li><i class="fas fa-check-circle text-green-500 mr-2"></i>Try different keywords</li>
                        </ul>
                        <a href="menu.php" class="inline-block mt-4 px-6 py-3 bg-gradient-to-r from-orange-500 to-red-600 text-white font-semibold rounded-xl hover:from-orange-600 hover:to-red-700 transition-all">
                           <i class="fas fa-utensils mr-2"></i>Browse All Menu
                        </a>
                     </div>
                  </div>
               </div>';
            }
         } else {
            // Initial state - no search performed
            echo '
            <div class="col-span-full text-center py-16">
               <div class="bg-white rounded-3xl shadow-2xl p-12 max-w-md mx-auto">
                  <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center search-pulse">
                     <i class="fas fa-search text-5xl text-white"></i>
                  </div>
                  <h2 class="text-3xl font-bold text-gray-900 mb-4">Ready to Search?</h2>
                  <p class="text-gray-600 mb-8">Enter a keyword above to find your favorite dishes.</p>
                  <div class="grid grid-cols-2 gap-3 max-w-xs mx-auto">
                     <div class="text-center p-3 bg-gray-50 rounded-xl">
                        <i class="fas fa-hamburger text-2xl text-orange-500 mb-1"></i>
                        <p class="text-xs text-gray-600">Burgers</p>
                     </div>
                     <div class="text-center p-3 bg-gray-50 rounded-xl">
                        <i class="fas fa-pizza-slice text-2xl text-orange-500 mb-1"></i>
                        <p class="text-xs text-gray-600">Pizza</p>
                     </div>
                     <div class="text-center p-3 bg-gray-50 rounded-xl">
                        <i class="fas fa-coffee text-2xl text-orange-500 mb-1"></i>
                        <p class="text-xs text-gray-600">Drinks</p>
                     </div>
                     <div class="text-center p-3 bg-gray-50 rounded-xl">
                        <i class="fas fa-ice-cream text-2xl text-orange-500 mb-1"></i>
                        <p class="text-xs text-gray-600">Desserts</p>
                     </div>
                  </div>
               </div>
            </div>';
         }
         ?>
         
      </div>
      
      <?php if(isset($_POST['search_box']) && $select_products->rowCount() > 0): ?>
      <!-- Pagination -->
      <div class="flex justify-center mt-12">
         <nav class="flex items-center space-x-2">
            <a href="#" class="w-10 h-10 flex items-center justify-center rounded-xl bg-gray-200 text-gray-600 hover:bg-orange-500 hover:text-white transition-all">
               <i class="fas fa-chevron-left"></i>
            </a>
            <a href="#" class="w-10 h-10 flex items-center justify-center rounded-xl bg-orange-500 text-white">1</a>
            <a href="#" class="w-10 h-10 flex items-center justify-center rounded-xl bg-gray-200 text-gray-600 hover:bg-orange-500 hover:text-white transition-all">2</a>
            <a href="#" class="w-10 h-10 flex items-center justify-center rounded-xl bg-gray-200 text-gray-600 hover:bg-orange-500 hover:text-white transition-all">3</a>
            <span class="text-gray-500">...</span>
            <a href="#" class="w-10 h-10 flex items-center justify-center rounded-xl bg-gray-200 text-gray-600 hover:bg-orange-500 hover:text-white transition-all">8</a>
            <a href="#" class="w-10 h-10 flex items-center justify-center rounded-xl bg-gray-200 text-gray-600 hover:bg-orange-500 hover:text-white transition-all">
               <i class="fas fa-chevron-right"></i>
            </a>
         </nav>
      </div>
      <?php endif; ?>
      
   </div>
</section>

<!-- Footer -->
<?php include 'components/footer.php'; ?>

<!-- Custom JavaScript -->
<script src="js/script.js"></script>

<script>
// Autocomplete functionality
const searchInput = document.getElementById('searchInput');
const suggestionsContainer = document.getElementById('suggestions');
const clearButton = document.getElementById('clearSearch');
let debounceTimer;

// Show/hide clear button
searchInput.addEventListener('input', function() {
   if(this.value.length > 0) {
      clearButton.classList.remove('hidden');
   } else {
      clearButton.classList.add('hidden');
      suggestionsContainer.classList.add('hidden');
   }
   
   // Debounce autocomplete
   clearTimeout(debounceTimer);
   debounceTimer = setTimeout(() => {
      if(this.value.length >= 2) {
         fetchSuggestions(this.value);
      } else {
         suggestionsContainer.classList.add('hidden');
      }
   }, 300);
});

// Clear search
clearButton.addEventListener('click', function() {
   searchInput.value = '';
   searchInput.focus();
   this.classList.add('hidden');
   suggestionsContainer.classList.add('hidden');
});

// Fetch suggestions
function fetchSuggestions(query) {
   fetch(`search.php?ajax_autocomplete=1&q=${encodeURIComponent(query)}`)
      .then(response => response.json())
      .then(data => {
         displaySuggestions(data);
      });
}

// Display suggestions
function displaySuggestions(suggestions) {
   suggestionsContainer.innerHTML = '';
   
   if(suggestions.length === 0) {
      suggestionsContainer.classList.add('hidden');
      return;
   }
   
   suggestions.forEach(suggestion => {
      const div = document.createElement('div');
      div.className = 'suggestion-item px-4 py-3 cursor-pointer flex items-center hover:bg-orange-50 transition-colors';
      
      const icon = suggestion.type === 'product' ? 'fa-utensils' : 'fa-tag';
      const iconColor = suggestion.type === 'product' ? 'text-orange-500' : 'text-blue-500';
      
      div.innerHTML = `
         <i class="fas ${icon} ${iconColor} mr-3"></i>
         <div class="flex-1">
            <span class="font-medium">${suggestion.value}</span>
            <span class="text-xs text-gray-500 ml-2">${suggestion.type}</span>
         </div>
      `;
      
      div.addEventListener('click', function() {
         searchInput.value = suggestion.value;
         suggestionsContainer.classList.add('hidden');
         document.getElementById('searchForm').submit();
      });
      
      suggestionsContainer.appendChild(div);
   });
   
   suggestionsContainer.classList.remove('hidden');
}

// Close suggestions when clicking outside
document.addEventListener('click', function(e) {
   if(!searchInput.contains(e.target) && !suggestionsContainer.contains(e.target)) {
      suggestionsContainer.classList.add('hidden');
   }
});

// Popular search tags
document.querySelectorAll('.category-tag').forEach(tag => {
   tag.addEventListener('click', function(e) {
      e.preventDefault();
      searchInput.value = this.textContent;
      document.getElementById('searchForm').submit();
   });
});

// Add to cart animation
document.querySelectorAll('button[name="add_to_cart"]').forEach(button => {
   button.addEventListener('click', function(e) {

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