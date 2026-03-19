<?php
include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'] ?? '';

if(!isset($admin_id)){
   header('location:admin_login.php');
   exit();
};

if(isset($_POST['add_product'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $price = $_POST['price'];
   $price = filter_var($price, FILTER_SANITIZE_STRING);
   $category_id = $_POST['category_id']; // Changed from category to category_id
   $category_id = filter_var($category_id, FILTER_SANITIZE_NUMBER_INT);

   $image = $_FILES['image']['name'];
   $image = filter_var($image, FILTER_SANITIZE_STRING);
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = '../uploaded_img/'.$image;

   $select_products = $conn->prepare("SELECT * FROM `products` WHERE name = ?");
   $select_products->execute([$name]);

   if($select_products->rowCount() > 0){
      $message[] = 'product name already exists!';
   }else{
      if($image_size > 2000000){
         $message[] = 'image size is too large';
      }else{
         move_uploaded_file($image_tmp_name, $image_folder);

         // Updated to use category_id
         $insert_product = $conn->prepare("INSERT INTO `products`(name, category_id, price, image) VALUES(?,?,?,?)");
         $insert_product->execute([$name, $category_id, $price, $image]);

         $message[] = 'new product added!';
      }
   }
}

if(isset($_GET['delete'])){

   $delete_id = $_GET['delete'];
   $delete_product_image = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
   $delete_product_image->execute([$delete_id]);
   $fetch_delete_image = $delete_product_image->fetch(PDO::FETCH_ASSOC);
   unlink('../uploaded_img/'.$fetch_delete_image['image']);
   $delete_product = $conn->prepare("DELETE FROM `products` WHERE id = ?");
   $delete_product->execute([$delete_id]);
   $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE pid = ?");
   $delete_cart->execute([$delete_id]);
   header('location:products.php');
   exit();
}

// Get product statistics
$total_products = $conn->query("SELECT COUNT(*) as count FROM `products`")->fetch(PDO::FETCH_ASSOC);
$total_categories = $conn->query("SELECT COUNT(*) as count FROM `categories` WHERE status = 1")->fetch(PDO::FETCH_ASSOC);

// Get category counts from categories table
$category_counts = [];
$cat_stmt = $conn->prepare("SELECT c.name, c.icon, COUNT(p.id) as count 
                            FROM categories c 
                            LEFT JOIN products p ON c.id = p.category_id 
                            WHERE c.status = 1 
                            GROUP BY c.id");
$cat_stmt->execute();
$category_counts = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all active categories for dropdown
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
   <title>Manage Products | Admin</title>

   <!-- Tailwind CSS -->
   <script src="https://cdn.tailwindcss.com"></script>
   
   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   
   <!-- Google Fonts -->
   <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
   
   <!-- Animate.css -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
   
   <style>
      * {
         font-family: 'Inter', sans-serif;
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
      
      .product-card {
         animation: slideIn 0.5s ease forwards;
         transition: all 0.3s ease;
      }
      
      .product-card:hover {
         transform: translateY(-5px);
         box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
      }
      
      /* Category badges - dynamic colors */
      .category-badge {
         padding: 0.25rem 0.75rem;
         border-radius: 9999px;
         font-size: 0.75rem;
         font-weight: 600;
      }
      
      /* Image preview */
      .image-preview {
         transition: all 0.3s ease;
      }
      
      .image-preview:hover {
         transform: scale(1.05);
      }

      /* Category management link */
      .manage-categories {
         position: fixed;
         bottom: 2rem;
         right: 2rem;
         z-index: 50;
      }
   </style>
</head>
<body class="bg-gray-50">

<?php include '../components/admin_header.php' ?>

<!-- Page Header -->
<div class="bg-gradient-to-r from-indigo-600 to-purple-600 py-8 px-4">
   <div class="max-w-7xl mx-auto">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between">
         <div>
            <h1 class="text-3xl font-bold text-white mb-2">Manage Products</h1>
            <p class="text-indigo-100">Add, edit, and remove menu items</p>
         </div>
         <div class="mt-4 md:mt-0 flex gap-3">
            <span class="px-4 py-2 bg-white/20 backdrop-blur-sm text-white rounded-xl text-sm flex items-center">
               <i class="fas fa-box mr-2"></i>
               Total: <?= $total_products['count']; ?> Products
            </span>
            <span class="px-4 py-2 bg-white/20 backdrop-blur-sm text-white rounded-xl text-sm flex items-center">
               <i class="fas fa-tags mr-2"></i>
               <?= $total_categories['count']; ?> Categories
            </span>
         </div>
      </div>
   </div>
</div>

<!-- Category Stats - Now Dynamic -->
<div class="max-w-7xl mx-auto px-4 -mt-6">
   <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
      <?php foreach($category_counts as $cat): ?>
      <div class="bg-white rounded-xl shadow-lg p-4 animate__animated animate__fadeInUp">
         <div class="flex items-center justify-between">
            <div>
               <p class="text-sm text-gray-500 capitalize"><?= htmlspecialchars($cat['name']); ?></p>
               <h3 class="text-2xl font-bold text-gray-900"><?= $cat['count']; ?></h3>
            </div>
            <div class="p-3 rounded-xl bg-indigo-100">
               <i class="fas <?= htmlspecialchars($cat['icon'] ?? 'fa-tag'); ?> text-xl text-indigo-600"></i>
            </div>
         </div>
      </div>
      <?php endforeach; ?>
   </div>
</div>

<!-- Add Product Form -->
<section class="px-4 mb-8">
   <div class="max-w-3xl mx-auto">
      <div class="bg-white rounded-2xl shadow-xl overflow-hidden animate__animated animate__fadeInUp">
         <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white flex items-center">
               <i class="fas fa-plus-circle mr-3"></i>
               Add New Product
            </h2>
         </div>
         
         <form action="" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            <!-- Product Name -->
            <div class="space-y-2">
               <label class="block text-sm font-semibold text-gray-700">
                  <i class="fas fa-tag text-indigo-500 mr-2"></i>
                  Product Name
               </label>
               <input type="text" 
                      name="name" 
                      required 
                      placeholder="e.g., Chicken Burger"
                      maxlength="100" 
                      class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none">
            </div>
            
            <!-- Price and Category Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
               <!-- Price -->
               <div class="space-y-2">
                  <label class="block text-sm font-semibold text-gray-700">
                     <i class="fas fa-rupee-sign text-indigo-500 mr-2"></i>
                     Price (Rs.)
                  </label>
                  <input type="number" 
                         name="price" 
                         required 
                         placeholder="0.00"
                         min="0" 
                         max="9999999999" 
                         onkeypress="if(this.value.length == 10) return false;" 
                         class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none">
               </div>
               
               <!-- Category - Now Dynamic from Database -->
               <div class="space-y-2">
                  <label class="block text-sm font-semibold text-gray-700">
                     <i class="fas fa-list text-indigo-500 mr-2"></i>
                     Category
                  </label>
                  <select name="category_id" class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none" required>
                     <option value="" disabled selected>-- Select Category --</option>
                     <?php foreach($all_categories as $category): ?>
                        <option value="<?= $category['id']; ?>">
                           <i class="fas <?= $category['icon']; ?>"></i>
                           <?= htmlspecialchars($category['name']); ?>
                        </option>
                     <?php endforeach; ?>
                  </select>
               </div>
            </div>
            
            <!-- Image Upload -->
            <div class="space-y-2">
               <label class="block text-sm font-semibold text-gray-700">
                  <i class="fas fa-image text-indigo-500 mr-2"></i>
                  Product Image
               </label>
               <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-indigo-500 transition-all cursor-pointer" id="dropzone">
                  <input type="file" 
                         name="image" 
                         id="imageInput"
                         class="hidden" 
                         accept="image/jpg, image/jpeg, image/png, image/webp" 
                         required>
                  <div id="uploadPrompt">
                     <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                     <p class="text-gray-600">Drag & drop or <span class="text-indigo-500 font-semibold">click</span> to upload</p>
                     <p class="text-xs text-gray-500 mt-2">PNG, JPG, JPEG, WEBP (Max 2MB)</p>
                  </div>
                  <div id="imagePreview" class="hidden">
                     <img src="#" alt="Preview" class="max-h-48 mx-auto rounded-lg">
                     <p class="text-sm text-green-600 mt-2"><i class="fas fa-check-circle"></i> Image selected</p>
                  </div>
               </div>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" 
                    name="add_product" 
                    class="w-full px-6 py-4 bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-bold text-lg rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all transform hover:scale-105 shadow-lg flex items-center justify-center group">
               <i class="fas fa-plus-circle mr-2 group-hover:rotate-90 transition-transform"></i>
               Add Product
            </button>
         </form>
      </div>
   </div>
</section>

<!-- Products Grid -->
<section class="px-4 pb-8">
   <div class="max-w-7xl mx-auto">
      
      <!-- Section Header -->
      <div class="flex items-center justify-between mb-6">
         <h2 class="text-2xl font-bold text-gray-900 flex items-center">
            <i class="fas fa-boxes text-indigo-600 mr-3"></i>
            All Products (<?= $total_products['count']; ?>)
         </h2>
         
         <!-- Search -->
         <div class="relative">
            <input type="text" 
                   id="searchInput"
                   placeholder="Search products..." 
                   class="pl-10 pr-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
         </div>
      </div>
      
      <!-- Products Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="productsGrid">
         
         <?php
         // Updated query to join with categories table
         $show_products = $conn->prepare("
            SELECT p.*, c.name as category_name, c.icon as category_icon 
            FROM `products` p 
            LEFT JOIN `categories` c ON p.category_id = c.id 
            ORDER BY p.id DESC
         ");
         $show_products->execute();
         if($show_products->rowCount() > 0){
            while($fetch_products = $show_products->fetch(PDO::FETCH_ASSOC)){  
               
               // Dynamic color based on category ID (you can customize these)
               $colors = ['bg-red-100 text-red-600', 'bg-orange-100 text-orange-600', 'bg-blue-100 text-blue-600', 'bg-green-100 text-green-600', 'bg-purple-100 text-purple-600', 'bg-pink-100 text-pink-600'];
               $color_index = ($fetch_products['category_id'] % count($colors));
               $color_class = $colors[$color_index];
         ?>
         <div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all">
            <!-- Product Image -->
            <div class="relative h-48 overflow-hidden group">
               <img src="../uploaded_img/<?= $fetch_products['image']; ?>" 
                    alt="<?= $fetch_products['name']; ?>" 
                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
               <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
               
               <!-- Category Badge -->
               <span class="absolute top-3 left-3 category-badge <?= $color_class; ?>">
                  <i class="fas <?= htmlspecialchars($fetch_products['category_icon'] ?? 'fa-tag'); ?> mr-1"></i>
                  <?= htmlspecialchars($fetch_products['category_name'] ?? 'Uncategorized'); ?>
               </span>
               
               <!-- Price Badge -->
               <span class="absolute top-3 right-3 bg-indigo-600 text-white px-3 py-1 rounded-full text-sm font-bold">
                  Rs. <?= number_format($fetch_products['price']); ?>
               </span>
            </div>
            
            <!-- Product Info -->
            <div class="p-5">
               <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 min-h-[56px]">
                  <?= htmlspecialchars($fetch_products['name']); ?>
               </h3>
               
               <!-- Rating (Placeholder) -->
               <div class="flex items-center mb-4">
                  <div class="flex text-yellow-400 text-sm">
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star-half-alt"></i>
                  </div>
                  <span class="text-xs text-gray-500 ml-2">(<?= $fetch_products['average_rating'] ?? '0'; ?>)</span>
               </div>
               
               <!-- Action Buttons -->
               <div class="flex gap-2">
                  <a href="update_product.php?update=<?= $fetch_products['id']; ?>" 
                     class="flex-1 px-4 py-3 bg-indigo-500 text-white font-semibold rounded-xl hover:bg-indigo-600 transition-all text-center">
                     <i class="fas fa-edit mr-2"></i>Edit
                  </a>
                  <a href="products.php?delete=<?= $fetch_products['id']; ?>" 
                     onclick="return confirm('Delete this product? This action cannot be undone.');" 
                     class="px-4 py-3 bg-red-500 text-white font-semibold rounded-xl hover:bg-red-600 transition-all">
                     <i class="fas fa-trash-alt"></i>
                  </a>
               </div>
            </div>
            
            <!-- Product ID Footer -->
            <div class="px-5 py-2 bg-gray-50 border-t border-gray-200">
               <p class="text-xs text-gray-500">
                  <i class="fas fa-hashtag mr-1"></i> ID: <?= $fetch_products['id']; ?>
               </p>
            </div>
         </div>
         <?php
            }
         } else {
            echo '
            <div class="col-span-full text-center py-16">
               <div class="bg-white rounded-3xl shadow-2xl p-12 max-w-md mx-auto">
                  <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-full flex items-center justify-center">
                     <i class="fas fa-box-open text-5xl text-white"></i>
                  </div>
                  <h2 class="text-3xl font-bold text-gray-900 mb-4">No Products Yet</h2>
                  <p class="text-gray-600 mb-8">Start adding products to your menu using the form above.</p>
                  <button onclick="document.getElementById(\'dropzone\').scrollIntoView({behavior: \'smooth\'})" 
                          class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-semibold rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all">
                     <i class="fas fa-plus-circle mr-2"></i>
                     Add First Product
                  </button>
               </div>
            </div>';
         }
         ?>
         
      </div>
      
      <!-- Load More Button (if needed) -->
      <?php if($show_products->rowCount() > 8): ?>
      <div class="text-center mt-8">
         <button id="loadMore" class="px-6 py-3 bg-white text-indigo-600 font-semibold rounded-xl hover:bg-indigo-50 transition-all border-2 border-indigo-200">
            <i class="fas fa-chevron-down mr-2"></i>
            Load More Products
         </button>
      </div>
      <?php endif; ?>
      
   </div>
</section>

<!-- Quick link to manage categories -->
<a href="categories.php" class="manage-categories bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-full shadow-lg hover:shadow-xl transition-all flex items-center gap-2">
   <i class="fas fa-tags"></i>
   Manage Categories
   <i class="fas fa-arrow-right ml-1"></i>
</a>

<!-- custom js file link  -->
<script src="../js/admin_script.js"></script>

<script>
// Image upload preview
const dropzone = document.getElementById('dropzone');
const imageInput = document.getElementById('imageInput');
const uploadPrompt = document.getElementById('uploadPrompt');
const imagePreview = document.getElementById('imagePreview');
const previewImg = imagePreview.querySelector('img');

dropzone.addEventListener('click', () => imageInput.click());

dropzone.addEventListener('dragover', (e) => {
   e.preventDefault();
   dropzone.classList.add('border-indigo-500', 'bg-indigo-50');
});

dropzone.addEventListener('dragleave', () => {
   dropzone.classList.remove('border-indigo-500', 'bg-indigo-50');
});

dropzone.addEventListener('drop', (e) => {
   e.preventDefault();
   dropzone.classList.remove('border-indigo-500', 'bg-indigo-50');
   
   const file = e.dataTransfer.files[0];
   if(file && file.type.startsWith('image/')) {
      imageInput.files = e.dataTransfer.files;
      showPreview(file);
   }
});

imageInput.addEventListener('change', function() {
   if(this.files[0]) {
      showPreview(this.files[0]);
   }
});

function showPreview(file) {
   const reader = new FileReader();
   reader.onload = function(e) {
      previewImg.src = e.target.result;
      uploadPrompt.classList.add('hidden');
      imagePreview.classList.remove('hidden');
   }
   reader.readAsDataURL(file);
}

// Search functionality
const searchInput = document.getElementById('searchInput');
const productCards = document.querySelectorAll('.product-card');

searchInput.addEventListener('input', function() {
   const searchTerm = this.value.toLowerCase();
   
   productCards.forEach(card => {
      const title = card.querySelector('h3').textContent.toLowerCase();
      const category = card.querySelector('.category-badge').textContent.toLowerCase();
      
      if(title.includes(searchTerm) || category.includes(searchTerm)) {
         card.style.display = 'block';
      } else {
         card.style.display = 'none';
      }
   });
});

// Load more functionality
const loadMoreBtn = document.getElementById('loadMore');
if(loadMoreBtn) {
   let itemsToShow = 8;
   const allItems = document.querySelectorAll('.product-card');
   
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
            item.style.animation = 'slideIn 0.5s ease';
         }
      });
      
      if(itemsToShow >= allItems.length) {
         loadMoreBtn.style.display = 'none';
      }
   });
}

// Line clamp for product titles
const style = document.createElement('style');
style.textContent = `
   .line-clamp-2 {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
   }
`;
document.head.appendChild(style);
</script>

</body>
</html>